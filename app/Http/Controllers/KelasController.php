<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\KelasRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
                ->withCount('siswa')
                ->orderByDesc('is_active')
                ->orderBy('nama')
                ->get()
            : collect();

        return view('kelas.index', [
            'items' => $items,
            'tahunAjarans' => $tahunAjarans,
            'dipilih' => $dipilih,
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
            // 23000 = pelanggaran foreign key: kelas masih punya anggota atau dipakai data lain
            if ((string) $e->getCode() === '23000') {
                return redirect($kembali)->with('error',
                    "Kelas {$kelas->nama} masih memiliki siswa atau sudah dipakai data lain (misalnya penugasan) dan tidak bisa dihapus. Kosongkan anggotanya atau nonaktifkan saja.");
            }

            throw $e;
        }

        return redirect($kembali)->with('status', "Kelas {$kelas->nama} dihapus permanen.");
    }

    public function anggota(Kelas $kelas): View
    {
        $this->milikUnit($kelas);

        $anggota = $kelas->siswa()->orderBy('nama_lengkap')->get();

        // Siswa aktif unit ini yang belum punya kelas di tahun ajaran yang sama
        $kandidat = Siswa::where('unit_id', $kelas->unit_id)
            ->where('is_active', true)
            ->whereNotIn('id', $this->siswaSudahBerkelas($kelas->tahun_ajaran_id))
            ->orderBy('nama_lengkap')
            ->get();

        return view('kelas.anggota', [
            'kelas' => $kelas->load('tahunAjaran', 'waliKelas'),
            'anggota' => $anggota,
            'kandidat' => $kandidat,
        ]);
    }

    public function tambahAnggota(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->milikUnit($kelas);

        if (! $kelas->is_active) {
            return back()->with('error', 'Kelas nonaktif tidak bisa menerima anggota baru.');
        }

        $ids = collect($request->input('siswa_id', []))
            ->map(fn ($v) => (int) $v)->filter()->unique()->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Pilih minimal satu siswa.');
        }

        $jumlah = 0;

        DB::transaction(function () use ($kelas, $ids, &$jumlah) {
            // Kunci tahun ajaran supaya dua permintaan bersamaan tidak memasukkan siswa yang sama ke dua kelas
            TahunAjaran::whereKey($kelas->tahun_ajaran_id)->lockForUpdate()->first();

            $valid = Siswa::where('unit_id', $kelas->unit_id)
                ->where('is_active', true)
                ->whereIn('id', $ids)
                ->whereNotIn('id', $this->siswaSudahBerkelas($kelas->tahun_ajaran_id))
                ->pluck('id');

            $kelas->siswa()->attach($valid->all());
            $jumlah = $valid->count();
        });

        $dilewati = $ids->count() - $jumlah;
        $pesan = "{$jumlah} siswa ditambahkan ke kelas {$kelas->nama}.";

        if ($dilewati > 0) {
            $pesan .= " {$dilewati} dilewati karena nonaktif atau sudah punya kelas di tahun ajaran ini.";
        }

        return back()->with('status', $pesan);
    }

    public function hapusAnggota(Kelas $kelas, Siswa $siswa): RedirectResponse
    {
        $this->milikUnit($kelas);
        abort_if($siswa->unit_id !== $this->unitId(), 403);

        $kelas->siswa()->detach($siswa->id);

        return back()->with('status', "{$siswa->nama_lengkap} dikeluarkan dari kelas {$kelas->nama}.");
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

    /** Subquery: id siswa yang sudah punya kelas di tahun ajaran ini. */
    private function siswaSudahBerkelas(int $tahunAjaranId)
    {
        return DB::table('kelas_siswa')
            ->join('kelas', 'kelas.id', '=', 'kelas_siswa.kelas_id')
            ->where('kelas.tahun_ajaran_id', $tahunAjaranId)
            ->select('kelas_siswa.siswa_id');
    }

    /** Data milik unit lain: 403 (E14). */
    private function milikUnit(Kelas $kelas): void
    {
        abort_if($kelas->unit_id !== $this->unitId(), 403);
    }
}