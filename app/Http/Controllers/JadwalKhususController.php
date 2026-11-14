<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\JadwalKhususRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\Jadwal;
use App\Models\JadwalKhusus;
use App\Models\Kelas;
use App\Models\PenugasanMengajar;
use App\Models\Ruang;
use App\Models\TahunAjaran;
use App\Support\JadwalKonflik;
use App\Support\PenugasanPilihan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JadwalKhususController extends Controller
{
    use ScopedToAdminUnit;

    public function index(Request $request): View
    {
        $unitId = $this->unitId();
        $ta = $this->taAktif();

        $dari = $this->tanggalAtau($request->query('dari'), Carbon::today());
        $sampai = $this->tanggalAtau($request->query('sampai'), Carbon::today()->addDays(30));

        if ($sampai->lt($dari)) {
            $sampai = $dari->copy();
        }

        $kelasId = (int) $request->query('kelas');
        $guruId = (int) $request->query('guru');

        $kelasList = $ta
            ? Kelas::where('unit_id', $unitId)->where('tahun_ajaran_id', $ta->id)->orderBy('nama')->get(['id', 'nama'])
            : collect();

        $guruList = Guru::whereIn('id', GuruUnit::where('unit_id', $unitId)->select('guru_id'))
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap']);

        $items = JadwalKhusus::query()
            ->join('penugasan_mengajar as p', 'p.id', '=', 'jadwal_khusus.penugasan_id')
            ->join('guru as g', 'g.id', '=', 'p.guru_id')
            ->join('mata_pelajaran as m', 'm.id', '=', 'p.mata_pelajaran_id')
            ->join('kelas as k', 'k.id', '=', 'p.kelas_id')
            ->join('ruang as r', 'r.id', '=', 'jadwal_khusus.ruang_id')
            ->join('tahun_ajaran as ta', 'ta.id', '=', 'p.tahun_ajaran_id')
            ->leftJoin('jadwal as jr', 'jr.id', '=', 'jadwal_khusus.jadwal_reguler_id')
            ->leftJoin('penugasan_mengajar as jp', 'jp.id', '=', 'jr.penugasan_id')
            ->leftJoin('mata_pelajaran as jm', 'jm.id', '=', 'jp.mata_pelajaran_id')
            ->leftJoin('guru as jg', 'jg.id', '=', 'jp.guru_id')
            ->where('k.unit_id', $unitId)
            ->whereBetween('jadwal_khusus.tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->when($kelasId, fn ($q) => $q->where('p.kelas_id', $kelasId))
            ->when($guruId, fn ($q) => $q->where('p.guru_id', $guruId))
            ->select(
                'jadwal_khusus.*',
                'g.nama_lengkap as guru_nama',
                'm.nama as mapel_nama',
                'k.nama as kelas_nama',
                'r.nama_kode as ruang_nama',
                'ta.is_active as ta_aktif',
                'jr.hari as asli_hari',
                'jr.jam_mulai as asli_mulai',
                'jr.jam_selesai as asli_selesai',
                'jm.nama as asli_mapel',
                'jg.nama_lengkap as asli_guru',
            )
            ->orderBy('jadwal_khusus.tanggal')
            ->orderBy('jadwal_khusus.jam_mulai')
            ->orderBy('k.nama')
            ->paginate(50)
            ->withQueryString();

        return view('jadwal-khusus.index', [
            'items' => $items,
            'ta' => $ta,
            'dari' => $dari,
            'sampai' => $sampai,
            'kelasList' => $kelasList,
            'guruList' => $guruList,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(Request $request): View
    {
        $unitId = $this->unitId();
        $ta = $this->taAktif();

        $penugasan = collect();
        $kelasList = collect();
        $reguler = collect();

        if ($ta) {
            $penugasan = PenugasanPilihan::untukUnit($unitId, $ta->id);

            $kelasList = Kelas::whereIn('id', $penugasan->pluck('kelas_id')->unique())
                ->orderBy('nama')
                ->get(['id', 'nama', 'tingkat']);

            $reguler = Jadwal::query()
                ->join('penugasan_mengajar as p', 'p.id', '=', 'jadwal.penugasan_id')
                ->join('guru as g', 'g.id', '=', 'p.guru_id')
                ->join('mata_pelajaran as m', 'm.id', '=', 'p.mata_pelajaran_id')
                ->join('kelas as k', 'k.id', '=', 'p.kelas_id')
                ->join('ruang as r', 'r.id', '=', 'jadwal.ruang_id')
                ->where('k.unit_id', $unitId)
                ->where('p.tahun_ajaran_id', $ta->id)
                ->orderByRaw("FIELD(jadwal.hari, 'SENIN','SELASA','RABU','KAMIS','JUMAT','SABTU')")
                ->orderBy('jadwal.jam_mulai')
                ->get([
                    'jadwal.id', 'jadwal.hari', 'jadwal.jam_mulai', 'jadwal.jam_selesai', 'jadwal.ruang_id',
                    'p.kelas_id', 'g.nama_lengkap as guru', 'm.nama as mapel', 'r.nama_kode as ruang',
                ])
                ->map(fn ($r) => [
                    'id' => $r->id,
                    'kelas_id' => $r->kelas_id,
                    'hari' => $r->hari->value,
                    'mulai' => substr($r->jam_mulai, 0, 5),
                    'selesai' => substr($r->jam_selesai, 0, 5),
                    'ruang_id' => $r->ruang_id,
                    'label' => substr($r->jam_mulai, 0, 5) . '-' . substr($r->jam_selesai, 0, 5)
                        . ', ' . $r->mapel . ', ' . $r->guru . ', ' . $r->ruang,
                ])
                ->values();
        }

        return view('jadwal-khusus.form', [
            'ta' => $ta,
            'penugasan' => $penugasan,
            'kelasList' => $kelasList,
            'reguler' => $reguler,
            'ruangList' => $this->ruangOptions(),
            'kelasDipilih' => (int) $request->query('kelas') ?: null,
        ]);
    }

    public function store(JadwalKhususRequest $request): RedirectResponse
    {
        $d = $request->validated();
        $p = PenugasanMengajar::with('kelas')->findOrFail($d['penugasan_id']);
        $gantiId = ! empty($d['jadwal_reguler_id']) ? (int) $d['jadwal_reguler_id'] : null;
        $ruangId = (int) $d['ruang_id'];
        $mulai = $d['jam_mulai'] . ':00';
        $selesai = $d['jam_selesai'] . ':00';

        $hasil = DB::transaction(function () use ($d, $p, $gantiId, $ruangId, $mulai, $selesai) {
            // Urutan kunci tetap, supaya dua admin yang menyimpan bersamaan diproses bergantian (E4)
            Guru::whereKey($p->guru_id)->lockForUpdate()->first();
            Ruang::whereKey($ruangId)->lockForUpdate()->first();
            Kelas::whereKey($p->kelas_id)->lockForUpdate()->first();

            if ($gantiId) {
                Jadwal::whereKey($gantiId)->lockForUpdate()->first();

                if (JadwalKhusus::where('jadwal_reguler_id', $gantiId)->where('tanggal', $d['tanggal'])->exists()) {
                    return ['galat' => 'Sesi reguler itu baru saja digantikan jadwal khusus lain pada tanggal ini.'];
                }
            }

            $konflik = JadwalKonflik::cariPadaTanggal(
                (int) $p->guru_id, $ruangId, (int) $p->kelas_id,
                $d['tanggal'], $mulai, $selesai, null, $gantiId,
            );

            if ($konflik !== []) {
                return ['konflik' => $konflik];
            }

            $k = new JadwalKhusus();
            $k->penugasan_id = $p->id;
            $k->ruang_id = $ruangId;
            $k->jadwal_reguler_id = $gantiId;
            $k->tanggal = $d['tanggal'];
            $k->jam_mulai = $mulai;
            $k->jam_selesai = $selesai;
            $k->keterangan = $d['keterangan'];
            $k->save();

            return ['khusus' => $k];
        }, 3);

        if (isset($hasil['galat'])) {
            return back()->withInput()->with('error', $hasil['galat']);
        }

        if (isset($hasil['konflik'])) {
            return back()->withInput()->with('konflik', $hasil['konflik']);
        }

        $tgl = Carbon::parse($d['tanggal'])->translatedFormat('l, d M Y');
        $pesan = "Jadwal khusus {$tgl} untuk kelas {$p->kelas->nama} disimpan.";

        if ($request->boolean('lagi')) {
            return redirect()->route('jadwal-khusus.create', ['kelas' => $p->kelas_id])->with('status', $pesan);
        }

        return redirect()->route('jadwal-khusus.index', ['dari' => $d['tanggal'], 'sampai' => $d['tanggal']])
            ->with('status', $pesan);
    }

    public function edit(JadwalKhusus $khusus): View|RedirectResponse
    {
        $this->milikUnit($khusus);

        if ($tolak = $this->tolakJikaTidakBisaUbah($khusus)) {
            return $tolak;
        }

        $khusus->load('penugasan.guru', 'penugasan.mataPelajaran', 'penugasan.kelas', 'penugasan.tahunAjaran');

        return view('jadwal-khusus.form', [
            'khusus' => $khusus,
            'ta' => $khusus->penugasan->tahunAjaran,
            'ruangList' => $this->ruangOptions($khusus->ruang_id),
        ]);
    }

    public function update(JadwalKhususRequest $request, JadwalKhusus $khusus): RedirectResponse
    {
        if ($tolak = $this->tolakJikaTidakBisaUbah($khusus)) {
            return $tolak;
        }

        $d = $request->validated();
        $p = $khusus->penugasan;
        $ruangId = (int) $d['ruang_id'];
        $mulai = $d['jam_mulai'] . ':00';
        $selesai = $d['jam_selesai'] . ':00';

        $hasil = DB::transaction(function () use ($khusus, $d, $p, $ruangId, $mulai, $selesai) {
            Guru::whereKey($p->guru_id)->lockForUpdate()->first();
            Ruang::whereKey($ruangId)->lockForUpdate()->first();
            Kelas::whereKey($p->kelas_id)->lockForUpdate()->first();

            $konflik = JadwalKonflik::cariPadaTanggal(
                (int) $p->guru_id, $ruangId, (int) $p->kelas_id,
                $khusus->tanggal->toDateString(), $mulai, $selesai, $khusus->id, null,
            );

            if ($konflik !== []) {
                return ['konflik' => $konflik];
            }

            $khusus->ruang_id = $ruangId;
            $khusus->jam_mulai = $mulai;
            $khusus->jam_selesai = $selesai;
            $khusus->keterangan = $d['keterangan'];
            $khusus->save();

            return ['ok' => true];
        }, 3);

        if (isset($hasil['konflik'])) {
            return back()->withInput()->with('konflik', $hasil['konflik']);
        }

        return redirect()->route('jadwal-khusus.index', [
            'dari' => $khusus->tanggal->toDateString(),
            'sampai' => $khusus->tanggal->toDateString(),
        ])->with('status', 'Jadwal khusus berhasil diperbarui.');
    }

    public function destroy(JadwalKhusus $khusus): RedirectResponse
    {
        $this->milikUnit($khusus);

        if ($tolak = $this->tolakJikaTidakBisaUbah($khusus)) {
            return $tolak;
        }

        $tanggal = $khusus->tanggal->toDateString();
        $khusus->delete();   // soft delete: sesi reguler yang digantikan tampil kembali

        return redirect()->route('jadwal-khusus.index', ['dari' => $tanggal, 'sampai' => $tanggal])
            ->with('status', 'Jadwal khusus dihapus.');
    }

    private function taAktif(): ?TahunAjaran
    {
        return TahunAjaran::where('unit_id', $this->unitId())->where('is_active', true)->first();
    }

    private function ruangOptions(?int $kecuali = null)
    {
        return Ruang::where('unit_id', $this->unitId())
            ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $kecuali))
            ->orderBy('nama_kode')
            ->get();
    }

    private function tanggalAtau(?string $nilai, Carbon $bawaan): Carbon
    {
        if ($nilai) {
            try {
                $d = Carbon::createFromFormat('Y-m-d', $nilai);

                if ($d) {
                    return $d->startOfDay();
                }
            } catch (\Throwable) {
                // jatuh ke nilai bawaan
            }
        }

        return $bawaan->copy()->startOfDay();
    }

    /** Tahun ajaran arsip dan tanggal yang sudah lewat hanya bisa dilihat. */
    private function tolakJikaTidakBisaUbah(JadwalKhusus $khusus): ?RedirectResponse
    {
        $ta = $khusus->penugasan->tahunAjaran;

        if (! $ta->is_active) {
            return redirect()->route('jadwal-khusus.index')
                ->with('error', "Tahun ajaran {$ta->nama} sudah diarsipkan, jadi jadwal khusus ini hanya bisa dilihat.");
        }

        if ($khusus->tanggal->lt(Carbon::today())) {
            return redirect()->route('jadwal-khusus.index', [
                'dari' => $khusus->tanggal->toDateString(),
                'sampai' => $khusus->tanggal->toDateString(),
            ])->with('error', 'Jadwal khusus yang tanggalnya sudah lewat tidak bisa diubah atau dihapus.');
        }

        return null;
    }

    /** Jadwal khusus milik unit lain: 403 (E14). */
    private function milikUnit(JadwalKhusus $khusus): void
    {
        abort_if((int) $khusus->penugasan->kelas->unit_id !== $this->unitId(), 403);
    }
}