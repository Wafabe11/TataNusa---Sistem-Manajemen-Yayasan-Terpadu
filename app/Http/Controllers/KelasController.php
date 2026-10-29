<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\KelasRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    use ScopedToAdminUnit;

    public function index(Request $request): View
    {
        $unitId = $this->unitId();
        $tahunAjarans = $this->tahunAjarans();

        // Bawaan: tahun ajaran aktif, atau yang terbaru jika tidak ada yang aktif
        $dipilih = $tahunAjarans->firstWhere('id', (int) $request->query('ta')) ?? $tahunAjarans->first();

        $items = $dipilih
            ? Kelas::where('unit_id', $unitId)
                ->where('tahun_ajaran_id', $dipilih->id)
                ->with('waliKelas')
                // Hanya anggota saat ini (tanggal berakhir kosong)
                ->withCount(['siswa' => fn ($q) => $q->whereNull('kelas_siswa.tanggal_berakhir')])
                ->orderByDesc('is_active')
                ->orderBy('nama')
                ->get()
            : collect();

        // Jumlah kelas aktif per tahun ajaran, untuk panel "Salin kelas"
        $jumlahKelas = Kelas::where('unit_id', $unitId)
            ->where('is_active', true)
            ->selectRaw('tahun_ajaran_id, COUNT(*) as total')
            ->groupBy('tahun_ajaran_id')
            ->pluck('total', 'tahun_ajaran_id');

        return view('kelas.index', [
            'items' => $items,
            'tahunAjarans' => $tahunAjarans,
            'dipilih' => $dipilih,
            'jumlahKelas' => $jumlahKelas,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(Request $request): View
    {
        $tahunAjarans = $this->tahunAjarans();
        $ta = (int) $request->query('ta') ?: $tahunAjarans->firstWhere('is_active', true)?->id;

        return view('kelas.form', [
            'tahunAjarans' => $tahunAjarans,
            'taDipilih' => $ta,
            'guruList' => $this->guruOptions(),
        ]);
    }

    public function store(KelasRequest $request): RedirectResponse
    {
        $kelas = new Kelas($request->safe()->only(['nama', 'tingkat']));
        $kelas->unit_id = $this->unitId();
        $kelas->tahun_ajaran_id = $request->validated('tahun_ajaran_id');
        $kelas->wali_kelas_id = $request->validated('wali_kelas_id') ?: null;
        $kelas->is_active = true;
        $kelas->save();

        return redirect()->route('kelas.index', ['ta' => $kelas->tahun_ajaran_id])
            ->with('status', "Kelas {$kelas->nama} berhasil ditambahkan. Klik jumlah siswa untuk menambah anggota.");
    }

    public function edit(Kelas $kelas): View
    {
        $this->milikUnit($kelas);

        return view('kelas.form', [
            'kelas' => $kelas->load('tahunAjaran'),
            'guruList' => $this->guruOptions($kelas),
        ]);
    }

    public function update(KelasRequest $request, Kelas $kelas): RedirectResponse
    {
        $kelas->fill($request->safe()->only(['nama', 'tingkat']));
        $kelas->wali_kelas_id = $request->validated('wali_kelas_id') ?: null;
        $kelas->save();

        return redirect()->route('kelas.index', ['ta' => $kelas->tahun_ajaran_id])
            ->with('status', "Kelas {$kelas->nama} berhasil diperbarui.");
    }

    public function status(Kelas $kelas): RedirectResponse
    {
        $this->milikUnit($kelas);

        $kelas->is_active = ! $kelas->is_active;
        $kelas->save();

        $aksi = $kelas->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('kelas.index', ['ta' => $kelas->tahun_ajaran_id])
            ->with('status', "Kelas {$kelas->nama} {$aksi}.");
    }

    public function destroy(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->milikUnit($kelas);

        $kembali = route('kelas.index', ['ta' => $kelas->tahun_ajaran_id]);

        if ($request->input('konfirmasi') !== $kelas->nama) {
            return redirect($kembali)->with('error', 'Konfirmasi nama kelas tidak cocok. Kelas tidak dihapus.');
        }

        try {
            $kelas->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: kelas pernah punya anggota (termasuk riwayat) atau dipakai data lain
            if ((string) $e->getCode() === '23000') {
                return redirect($kembali)->with('error',
                    "Kelas {$kelas->nama} pernah memiliki anggota atau sudah dipakai data lain (misalnya penugasan), jadi riwayatnya dipertahankan dan kelas tidak bisa dihapus. Nonaktifkan saja.");
            }

            throw $e;
        }

        return redirect($kembali)->with('status', "Kelas {$kelas->nama} dihapus permanen.");
    }

    /** Menyalin kelas aktif dan anggota saat ini dari satu tahun ajaran ke tahun ajaran lain. */
    public function salin(Request $request): RedirectResponse
    {
        $unitId = $this->unitId();

        $data = $request->validate([
            'sumber' => ['required', Rule::exists('tahun_ajaran', 'id')->where('unit_id', $unitId)],
            'target' => ['required', 'different:sumber', Rule::exists('tahun_ajaran', 'id')->where('unit_id', $unitId)],
        ], [
            'sumber.required' => 'Pilih tahun ajaran sumber.',
            'sumber.exists' => 'Tahun ajaran sumber tidak valid.',
            'target.required' => 'Tahun ajaran tujuan tidak ditemukan.',
            'target.exists' => 'Tahun ajaran tujuan tidak valid.',
            'target.different' => 'Tahun ajaran sumber dan tujuan tidak boleh sama.',
        ]);

        $sumber = TahunAjaran::where('unit_id', $unitId)->findOrFail($data['sumber']);
        $target = TahunAjaran::where('unit_id', $unitId)->findOrFail($data['target']);

        $mulai = $target->tanggal_mulai->toDateString();
        $now = now();

        $kelasDisalin = 0;
        $kelasDilewati = 0;
        $anggotaDisalin = 0;
        $anggotaDilewati = 0;

        DB::transaction(function () use (
            $unitId, $sumber, $target, $mulai, $now,
            &$kelasDisalin, &$kelasDilewati, &$anggotaDisalin, &$anggotaDilewati
        ) {
            // Kunci tahun ajaran tujuan supaya dua permintaan bersamaan tidak membuat kelas ganda
            TahunAjaran::whereKey($target->id)->lockForUpdate()->first();

            $guruAktif = GuruUnit::where('unit_id', $unitId)->where('is_active', true)->pluck('guru_id')->all();

            // Siswa yang sudah punya keanggotaan di tahun ajaran tujuan tidak disalin lagi
            $terhalang = array_flip(
                $this->keanggotaanTerhalang($target->id, $mulai)->pluck('siswa_id')->all()
            );

            $daftar = Kelas::where('unit_id', $unitId)
                ->where('tahun_ajaran_id', $sumber->id)
                ->where('is_active', true)
                ->orderBy('nama')
                ->get();

            foreach ($daftar as $lama) {
                $sudahAda = Kelas::where('tahun_ajaran_id', $target->id)->where('nama', $lama->nama)->exists();

                if ($sudahAda) {
                    $kelasDilewati++;
                    continue;
                }

                $baru = new Kelas(['nama' => $lama->nama, 'tingkat' => $lama->tingkat]);
                $baru->unit_id = $unitId;
                $baru->tahun_ajaran_id = $target->id;
                $baru->wali_kelas_id = in_array($lama->wali_kelas_id, $guruAktif, true) ? $lama->wali_kelas_id : null;
                $baru->is_active = true;
                $baru->save();
                $kelasDisalin++;

                $anggotaLama = DB::table('kelas_siswa')
                    ->join('siswa', 'siswa.id', '=', 'kelas_siswa.siswa_id')
                    ->where('kelas_siswa.kelas_id', $lama->id)
                    ->whereNull('kelas_siswa.tanggal_berakhir')
                    ->select('siswa.id', 'siswa.is_active')
                    ->get();

                $baris = [];

                foreach ($anggotaLama as $s) {
                    if (! $s->is_active || isset($terhalang[$s->id])) {
                        $anggotaDilewati++;
                        continue;
                    }

                    $baris[] = [
                        'kelas_id' => $baru->id,
                        'siswa_id' => $s->id,
                        'tanggal_mulai' => $mulai,
                        'tanggal_berakhir' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $terhalang[$s->id] = true;
                }

                if ($baris) {
                    DB::table('kelas_siswa')->insert($baris);
                }

                $anggotaDisalin += count($baris);
            }
        });

        $kembali = route('kelas.index', ['ta' => $target->id]);

        if ($kelasDisalin === 0 && $kelasDilewati === 0) {
            return redirect($kembali)->with('error', "Tidak ada kelas aktif di {$sumber->nama} untuk disalin.");
        }

        $pesan = "{$kelasDisalin} kelas dan {$anggotaDisalin} anggota disalin dari {$sumber->nama} ke {$target->nama}.";

        if ($kelasDilewati > 0) {
            $pesan .= " {$kelasDilewati} kelas dilewati karena namanya sudah ada di tahun ajaran tujuan.";
        }

        if ($anggotaDilewati > 0) {
            $pesan .= " {$anggotaDilewati} siswa dilewati karena nonaktif atau sudah punya kelas di tahun ajaran tujuan.";
        }

        if ($kelasDisalin > 0) {
            $pesan .= ' Sesuaikan nama dan tingkat kelas jika ada kenaikan kelas.';
        }

        return redirect($kembali)->with('status', $pesan);
    }

    public function anggota(Kelas $kelas): View
    {
        $this->milikUnit($kelas);

        $kelas->load('tahunAjaran', 'waliKelas');
        $ta = $kelas->tahunAjaran;

        $semua = $kelas->siswa()
            ->withPivot('id', 'tanggal_mulai', 'tanggal_berakhir')
            ->orderBy('siswa.nama_lengkap')
            ->get();

        $anggota = $semua->filter(fn ($s) => $s->pivot->tanggal_berakhir === null)->values();
        $riwayat = $semua->filter(fn ($s) => $s->pivot->tanggal_berakhir !== null)
            ->sortByDesc(fn ($s) => $s->pivot->tanggal_berakhir)->values();

        // Siswa aktif unit ini yang belum punya keanggotaan berjalan di tahun ajaran yang sama
        $kandidat = Siswa::where('unit_id', $kelas->unit_id)
            ->where('is_active', true)
            ->whereNotIn('id', $this->keanggotaanTerhalang($ta->id))
            ->orderBy('nama_lengkap')
            ->get();

        // Tanggal bawaan: hari ini, dijepit ke dalam rentang tahun ajaran
        $defaultMulai = Carbon::today()
            ->max($ta->tanggal_mulai->copy())
            ->min($ta->tanggal_selesai->copy())
            ->toDateString();

        return view('kelas.anggota', [
            'kelas' => $kelas,
            'anggota' => $anggota,
            'riwayat' => $riwayat,
            'kandidat' => $kandidat,
            'defaultMulai' => $defaultMulai,
        ]);
    }

    public function tambahAnggota(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->milikUnit($kelas);

        if (! $kelas->is_active) {
            return back()->with('error', 'Kelas nonaktif tidak bisa menerima anggota baru.');
        }

        $ta = $kelas->tahunAjaran;

        $request->validate([
            'tanggal_mulai' => [
                'required', 'date',
                'after_or_equal:' . $ta->tanggal_mulai->toDateString(),
                'before_or_equal:' . $ta->tanggal_selesai->toDateString(),
            ],
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum awal tahun ajaran (:date).',
            'tanggal_mulai.before_or_equal' => 'Tanggal mulai tidak boleh setelah akhir tahun ajaran (:date).',
        ]);

        $ids = collect($request->input('siswa_id', []))
            ->map(fn ($v) => (int) $v)->filter()->unique()->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Pilih minimal satu siswa.');
        }

        $mulai = Carbon::parse($request->input('tanggal_mulai'))->toDateString();
        $jumlah = 0;

        DB::transaction(function () use ($kelas, $ids, $mulai, &$jumlah) {
            // Kunci tahun ajaran supaya dua permintaan bersamaan tidak memasukkan siswa yang sama ke dua kelas
            TahunAjaran::whereKey($kelas->tahun_ajaran_id)->lockForUpdate()->first();

            $valid = Siswa::where('unit_id', $kelas->unit_id)
                ->where('is_active', true)
                ->whereIn('id', $ids)
                ->whereNotIn('id', $this->keanggotaanTerhalang($kelas->tahun_ajaran_id, $mulai))
                ->pluck('id');

            $now = now();

            DB::table('kelas_siswa')->insert($valid->map(fn ($id) => [
                'kelas_id' => $kelas->id,
                'siswa_id' => $id,
                'tanggal_mulai' => $mulai,
                'tanggal_berakhir' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all());

            $jumlah = $valid->count();
        });

        $dilewati = $ids->count() - $jumlah;
        $pesan = "{$jumlah} siswa ditambahkan ke kelas {$kelas->nama}.";

        if ($dilewati > 0) {
            $pesan .= " {$dilewati} dilewati karena nonaktif, masih menjadi anggota kelas lain, atau keanggotaan sebelumnya belum berakhir sebelum tanggal mulai.";
        }

        return back()->with('status', $pesan);
    }

    /** Mengakhiri keanggotaan: siswa keluar, riwayat tetap tersimpan. */
    public function akhiriAnggota(Request $request, Kelas $kelas, int $keanggotaan): RedirectResponse
    {
        $this->milikUnit($kelas);

        $baris = $this->barisKeanggotaan($kelas, $keanggotaan);

        if ($baris->tanggal_berakhir !== null) {
            return back()->with('error', 'Keanggotaan ini sudah berakhir.');
        }

        $mulai = Carbon::parse($baris->tanggal_mulai)->toDateString();
        $akhirTa = $kelas->tahunAjaran->tanggal_selesai->toDateString();

        $request->validate([
            'tanggal_berakhir' => ['required', 'date', 'after_or_equal:' . $mulai, 'before_or_equal:' . $akhirTa],
        ], [
            'tanggal_berakhir.required' => 'Tanggal berakhir wajib diisi.',
            'tanggal_berakhir.date' => 'Tanggal berakhir tidak valid.',
            'tanggal_berakhir.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai (:date).',
            'tanggal_berakhir.before_or_equal' => 'Tanggal berakhir tidak boleh setelah akhir tahun ajaran (:date).',
        ]);

        $berakhir = Carbon::parse($request->input('tanggal_berakhir'));

        DB::table('kelas_siswa')->where('id', $baris->id)->update([
            'tanggal_berakhir' => $berakhir->toDateString(),
            'updated_at' => now(),
        ]);

        $siswa = Siswa::find($baris->siswa_id);

        return back()->with('status',
            "{$siswa?->nama_lengkap} dikeluarkan dari kelas {$kelas->nama} (hari terakhir {$berakhir->translatedFormat('d M Y')}).");
    }

    /** Membatalkan entri salah input. Hanya pada hari yang sama dengan saat entri dibuat. */
    public function batalkanAnggota(Kelas $kelas, int $keanggotaan): RedirectResponse
    {
        $this->milikUnit($kelas);

        $baris = $this->barisKeanggotaan($kelas, $keanggotaan);

        if (! Carbon::parse($baris->created_at)->isToday()) {
            return back()->with('error',
                'Entri hanya bisa dibatalkan pada hari yang sama dengan saat dibuat. Gunakan "Keluarkan" untuk mengakhiri keanggotaan.');
        }

        DB::table('kelas_siswa')->where('id', $baris->id)->delete();

        $siswa = Siswa::find($baris->siswa_id);

        return back()->with('status', "Entri {$siswa?->nama_lengkap} di kelas {$kelas->nama} dibatalkan.");
    }

    private function tahunAjarans()
    {
        return TahunAjaran::where('unit_id', $this->unitId())
            ->orderByDesc('is_active')
            ->orderByDesc('tanggal_mulai')
            ->get();
    }

    /** Guru aktif di unit ini, ditambah wali yang sudah terpasang (walau sudah nonaktif). */
    private function guruOptions(?Kelas $kelas = null)
    {
        $unitId = $this->unitId();

        return Guru::where(function ($q) use ($unitId, $kelas) {
            $q->whereIn('id', GuruUnit::where('unit_id', $unitId)->where('is_active', true)->select('guru_id'))
                ->orWhere('id', $kelas?->wali_kelas_id);
        })->orderBy('nama_lengkap')->get();
    }

    /**
     * Subquery: id siswa yang belum boleh dimasukkan ke kelas baru di tahun ajaran ini.
     * Tanpa $mulai: yang masih punya keanggotaan berjalan.
     * Dengan $mulai: juga yang keanggotaan sebelumnya berakhir pada atau setelah tanggal itu (tumpang tindih).
     */
    private function keanggotaanTerhalang(int $tahunAjaranId, ?string $mulai = null)
    {
        return DB::table('kelas_siswa')
            ->join('kelas', 'kelas.id', '=', 'kelas_siswa.kelas_id')
            ->where('kelas.tahun_ajaran_id', $tahunAjaranId)
            ->where(function ($q) use ($mulai) {
                $q->whereNull('kelas_siswa.tanggal_berakhir');

                if ($mulai !== null) {
                    $q->orWhere('kelas_siswa.tanggal_berakhir', '>=', $mulai);
                }
            })
            ->select('kelas_siswa.siswa_id');
    }

    /** Baris keanggotaan yang benar-benar milik kelas ini. Selain itu: 404. */
    private function barisKeanggotaan(Kelas $kelas, int $id): object
    {
        return DB::table('kelas_siswa')
            ->where('id', $id)
            ->where('kelas_id', $kelas->id)
            ->first() ?? abort(404);
    }

    /** Data milik unit lain: 403 (E14). */
    private function milikUnit(Kelas $kelas): void
    {
        abort_if($kelas->unit_id !== $this->unitId(), 403);
    }
}