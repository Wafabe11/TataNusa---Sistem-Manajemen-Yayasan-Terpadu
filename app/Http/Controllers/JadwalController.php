<?php

namespace App\Http\Controllers;

use App\Enums\Hari;
use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\JadwalRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\PenugasanMengajar;
use App\Models\Ruang;
use App\Models\TahunAjaran;
use App\Support\JadwalGrid;
use App\Support\JadwalKonflik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JadwalController extends Controller
{
    use ScopedToAdminUnit;

    public function index(Request $request): View
    {
        $unitId = $this->unitId();

        $tahunAjarans = $this->tahunAjarans();

        // Bawaan: tahun ajaran aktif, atau yang terbaru jika tidak ada yang aktif
        $dipilih = $tahunAjarans->firstWhere('id', (int) $request->query('ta')) ?? $tahunAjarans->first();

        $hari = Hari::tryFrom((string) $request->query('hari'));
        $kelasId = (int) $request->query('kelas');
        $guruId = (int) $request->query('guru');

        $items = null;
        $kelasList = collect();
        $guruList = collect();

        if ($dipilih) {
            $kelasList = Kelas::where('unit_id', $unitId)
                ->where('tahun_ajaran_id', $dipilih->id)
                ->orderBy('nama')
                ->get(['id', 'nama']);

            $guruList = Guru::whereIn('id',
                PenugasanMengajar::query()
                    ->join('kelas', 'kelas.id', '=', 'penugasan_mengajar.kelas_id')
                    ->where('kelas.unit_id', $unitId)
                    ->where('penugasan_mengajar.tahun_ajaran_id', $dipilih->id)
                    ->select('penugasan_mengajar.guru_id')
            )->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);

            $items = Jadwal::query()
                ->join('penugasan_mengajar as p', 'p.id', '=', 'jadwal.penugasan_id')
                ->join('guru as g', 'g.id', '=', 'p.guru_id')
                ->join('mata_pelajaran as m', 'm.id', '=', 'p.mata_pelajaran_id')
                ->join('kelas as k', 'k.id', '=', 'p.kelas_id')
                ->join('ruang as r', 'r.id', '=', 'jadwal.ruang_id')
                ->where('k.unit_id', $unitId)
                ->where('p.tahun_ajaran_id', $dipilih->id)
                ->when($hari, fn ($q) => $q->where('jadwal.hari', $hari->value))
                ->when($kelasId, fn ($q) => $q->where('p.kelas_id', $kelasId))
                ->when($guruId, fn ($q) => $q->where('p.guru_id', $guruId))
                ->select(
                    'jadwal.*',
                    'g.nama_lengkap as guru_nama',
                    'm.nama as mapel_nama',
                    'm.kode as mapel_kode',
                    'k.nama as kelas_nama',
                    'r.nama_kode as ruang_nama',
                )
                ->orderByRaw("FIELD(jadwal.hari, 'SENIN','SELASA','RABU','KAMIS','JUMAT','SABTU')")
                ->orderBy('jadwal.jam_mulai')
                ->orderBy('k.nama')
                ->paginate(50)
                ->withQueryString();
        }

        return view('jadwal.index', [
            'items' => $items,
            'tahunAjarans' => $tahunAjarans,
            'dipilih' => $dipilih,
            'kelasList' => $kelasList,
            'guruList' => $guruList,
            'hariList' => Hari::cases(),
            'unit' => auth()->user()->unit,
        ]);
    }

    /** Tabel mingguan: per kelas (tahun ajaran terpilih) atau per guru (tahun ajaran aktif di semua unit). */
    public function tabel(Request $request): View
    {
        $unitId = $this->unitId();

        $tahunAjarans = $this->tahunAjarans();
        $dipilih = $tahunAjarans->firstWhere('id', (int) $request->query('ta')) ?? $tahunAjarans->first();
        $mode = $request->query('mode') === 'guru' ? 'guru' : 'kelas';

        $kelasList = $dipilih
            ? Kelas::where('unit_id', $unitId)
                ->where('tahun_ajaran_id', $dipilih->id)
                ->orderBy('nama')
                ->get(['id', 'nama', 'tingkat', 'is_active'])
            : collect();

        // Hanya guru yang tertaut ke unit ini. Id guru lain jatuh ke guru pertama, tidak bocor.
        $guruList = Guru::whereIn('id', GuruUnit::where('unit_id', $unitId)->select('guru_id'))
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'is_active']);

        $kelas = $kelasList->firstWhere('id', (int) $request->query('kelas')) ?? $kelasList->first();
        $guru = $guruList->firstWhere('id', (int) $request->query('guru')) ?? $guruList->first();

        $events = collect();

        if ($mode === 'kelas' && $dipilih && $kelas) {
            $events = $this->ambilJadwal(fn ($q) => $q
                ->where('p.kelas_id', $kelas->id)
                ->where('p.tahun_ajaran_id', $dipilih->id));
        } elseif ($mode === 'guru' && $guru) {
            $events = $this->ambilJadwal(fn ($q) => $q
                ->where('p.guru_id', $guru->id)
                ->where('ta.is_active', true));
        }

        return view('jadwal.tabel', [
            'mode' => $mode,
            'tahunAjarans' => $tahunAjarans,
            'dipilih' => $dipilih,
            'kelasList' => $kelasList,
            'kelas' => $kelas,
            'guruList' => $guruList,
            'guru' => $guru,
            'grid' => JadwalGrid::susun($events),
            'hariList' => Hari::cases(),
            'unitId' => $unitId,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(Request $request): View
    {
        $unitId = $this->unitId();

        $ta = TahunAjaran::where('unit_id', $unitId)->where('is_active', true)->first();

        $penugasan = collect();
        $kelasList = collect();

        if ($ta) {
            $penugasan = PenugasanMengajar::query()
                ->join('kelas', 'kelas.id', '=', 'penugasan_mengajar.kelas_id')
                ->join('guru', 'guru.id', '=', 'penugasan_mengajar.guru_id')
                ->join('mata_pelajaran as m', 'm.id', '=', 'penugasan_mengajar.mata_pelajaran_id')
                ->where('kelas.unit_id', $unitId)
                ->where('kelas.is_active', true)
                ->where('penugasan_mengajar.tahun_ajaran_id', $ta->id)
                ->where('penugasan_mengajar.is_active', true)
                ->where('guru.is_active', true)
                ->where('m.is_active', true)
                ->whereIn('penugasan_mengajar.guru_id',
                    GuruUnit::where('unit_id', $unitId)->where('is_active', true)->select('guru_id'))
                ->orderBy('kelas.nama')
                ->orderBy('m.nama')
                ->orderBy('guru.nama_lengkap')
                ->get([
                    'penugasan_mengajar.id as id',
                    'penugasan_mengajar.kelas_id as kelas_id',
                    'guru.nama_lengkap as guru',
                    'm.nama as mapel',
                    'm.kode as kode',
                    'm.sks as sks',
                    'm.jam_per_minggu as jam',
                ])
                ->map(function ($p) {
                    $beban = $p->sks ? "{$p->sks} SKS" : ($p->jam ? "{$p->jam} jam/minggu" : null);

                    return [
                        'id' => $p->id,
                        'kelas_id' => $p->kelas_id,
                        'label' => "{$p->mapel} ({$p->kode}) - {$p->guru}" . ($beban ? " - {$beban}" : ''),
                    ];
                })
                ->values();

            $kelasList = Kelas::whereIn('id', $penugasan->pluck('kelas_id')->unique())
                ->orderBy('nama')
                ->get(['id', 'nama', 'tingkat']);
        }

        return view('jadwal.form', [
            'ta' => $ta,
            'penugasan' => $penugasan,
            'kelasList' => $kelasList,
            'ruangList' => $this->ruangOptions(),
            'kelasDipilih' => (int) $request->query('kelas') ?: null,
        ]);
    }

    public function store(JadwalRequest $request): RedirectResponse
    {
        $d = $request->validated();
        $p = PenugasanMengajar::with('kelas')->findOrFail($d['penugasan_id']);

        $hasil = $this->simpan(null, $p, $d);

        if (isset($hasil['konflik'])) {
            return back()->withInput()->with('konflik', $hasil['konflik']);
        }

        $j = $hasil['jadwal'];
        $pesan = "Jadwal {$j->hari->label()} " . substr($j->jam_mulai, 0, 5) . '-' . substr($j->jam_selesai, 0, 5)
            . " untuk kelas {$p->kelas->nama} disimpan.";

        if ($request->boolean('lagi')) {
            return redirect()->route('jadwal.create', ['kelas' => $p->kelas_id])->with('status', $pesan);
        }

        return redirect()->route('jadwal.index', ['ta' => $p->tahun_ajaran_id])->with('status', $pesan);
    }

    public function edit(Jadwal $jadwal): View|RedirectResponse
    {
        $this->milikUnit($jadwal);

        if ($tolak = $this->tolakJikaArsip($jadwal)) {
            return $tolak;
        }

        $jadwal->load('penugasan.guru', 'penugasan.mataPelajaran', 'penugasan.kelas', 'penugasan.tahunAjaran');

        return view('jadwal.form', [
            'jadwal' => $jadwal,
            'ta' => $jadwal->penugasan->tahunAjaran,
            'ruangList' => $this->ruangOptions($jadwal->ruang_id),
        ]);
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        if ($tolak = $this->tolakJikaArsip($jadwal)) {
            return $tolak;
        }

        $hasil = $this->simpan($jadwal, $jadwal->penugasan, $request->validated());

        if (isset($hasil['konflik'])) {
            return back()->withInput()->with('konflik', $hasil['konflik']);
        }

        return redirect()->route('jadwal.index', ['ta' => $jadwal->penugasan->tahun_ajaran_id])
            ->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $this->milikUnit($jadwal);

        if ($tolak = $this->tolakJikaArsip($jadwal)) {
            return $tolak;
        }

        $taId = $jadwal->penugasan->tahun_ajaran_id;

        $jadwal->delete();   // soft delete (E3): riwayat tetap tersimpan

        return redirect()->route('jadwal.index', ['ta' => $taId])
            ->with('status', 'Jadwal dihapus.');
    }

    /**
     * Memeriksa bentrokan lalu menyimpan, dalam satu transaksi (E4).
     * Baris guru, ruang, dan kelas dikunci dengan urutan tetap supaya dua admin yang menyimpan
     * bersamaan (termasuk untuk guru lintas unit) diproses bergantian dan tidak saling berpapasan.
     */
    private function simpan(?Jadwal $jadwal, PenugasanMengajar $p, array $d): array
    {
        $ruangId = (int) $d['ruang_id'];
        $mulai = $d['jam_mulai'] . ':00';
        $selesai = $d['jam_selesai'] . ':00';

        return DB::transaction(function () use ($jadwal, $p, $d, $ruangId, $mulai, $selesai) {
            Guru::whereKey($p->guru_id)->lockForUpdate()->first();
            Ruang::whereKey($ruangId)->lockForUpdate()->first();
            Kelas::whereKey($p->kelas_id)->lockForUpdate()->first();

            $konflik = JadwalKonflik::cari(
                (int) $p->guru_id, $ruangId, (int) $p->kelas_id,
                $d['hari'], $mulai, $selesai, $jadwal?->id,
            );

            if ($konflik !== []) {
                return ['konflik' => $konflik];
            }

            $j = $jadwal ?? new Jadwal();

            if (! $jadwal) {
                $j->penugasan_id = $p->id;
            }

            $j->ruang_id = $ruangId;
            $j->hari = $d['hari'];
            $j->jam_mulai = $mulai;
            $j->jam_selesai = $selesai;
            $j->save();

            return ['jadwal' => $j];
        }, 3);
    }

    /** Slot jadwal (belum dihapus) beserta data pendukung untuk tabel mingguan. */
    private function ambilJadwal(\Closure $saring): Collection
    {
        $q = DB::table('jadwal')
            ->join('penugasan_mengajar as p', 'p.id', '=', 'jadwal.penugasan_id')
            ->join('tahun_ajaran as ta', 'ta.id', '=', 'p.tahun_ajaran_id')
            ->join('guru as g', 'g.id', '=', 'p.guru_id')
            ->join('mata_pelajaran as m', 'm.id', '=', 'p.mata_pelajaran_id')
            ->join('kelas as k', 'k.id', '=', 'p.kelas_id')
            ->join('unit_pendidikan as u', 'u.id', '=', 'k.unit_id')
            ->join('ruang as r', 'r.id', '=', 'jadwal.ruang_id')
            ->whereNull('jadwal.deleted_at');

        $saring($q);

        return $q->select([
            'jadwal.id', 'jadwal.hari', 'jadwal.jam_mulai', 'jadwal.jam_selesai',
            'g.nama_lengkap as guru',
            'm.id as mapel_id', 'm.nama as mapel', 'm.kode as kode',
            'k.nama as kelas', 'k.unit_id as unit_id', 'u.nama as unit',
            'r.nama_kode as ruang',
            'ta.is_active as ta_aktif',
        ])->get();
    }

    private function tahunAjarans()
    {
        return TahunAjaran::where('unit_id', $this->unitId())
            ->orderByDesc('is_active')
            ->orderByDesc('tanggal_mulai')
            ->get();
    }

    private function ruangOptions(?int $kecuali = null)
    {
        return Ruang::where('unit_id', $this->unitId())
            ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $kecuali))
            ->orderBy('nama_kode')
            ->get();
    }

    /** Jadwal tahun ajaran arsip hanya bisa dilihat. */
    private function tolakJikaArsip(Jadwal $jadwal): ?RedirectResponse
    {
        $ta = $jadwal->penugasan->tahunAjaran;

        if ($ta->is_active) {
            return null;
        }

        return redirect()->route('jadwal.index', ['ta' => $ta->id])
            ->with('error', "Jadwal tahun ajaran {$ta->nama} sudah diarsipkan dan tidak bisa diubah atau dihapus.");
    }

    /** Slot milik unit lain: 403 (E14). */
    private function milikUnit(Jadwal $jadwal): void
    {
        abort_if((int) $jadwal->penugasan->kelas->unit_id !== $this->unitId(), 403);
    }
}