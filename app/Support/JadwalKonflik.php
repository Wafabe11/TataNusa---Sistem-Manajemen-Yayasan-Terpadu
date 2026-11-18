<?php

namespace App\Support;

use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\DB;

class JadwalKonflik
{
    private const HARI = [1 => 'SENIN', 2 => 'SELASA', 3 => 'RABU', 4 => 'KAMIS', 5 => 'JUMAT', 6 => 'SABTU'];

    private const DAYOFWEEK = ['SENIN' => 2, 'SELASA' => 3, 'RABU' => 4, 'KAMIS' => 5, 'JUMAT' => 6, 'SABTU' => 7];

    /** Nama hari (SENIN sampai SABTU) dari tanggal 'Y-m-d'. Minggu atau tanggal tidak valid: null. */
    public static function hariDariTanggal(string $tanggal): ?string
    {
        try {
            return self::HARI[Carbon::parse($tanggal)->dayOfWeekIso] ?? null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Konflik untuk sesi REGULER (berlaku tiap minggu). Selain sesi reguler lain, diperiksa juga
     * jadwal khusus mendatang pada hari yang sama, kecuali yang menggantikan sesi ini sendiri dan
     * yang jatuh pada tanggal ketika sesi ini sendiri dihentikan oleh periode.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function cari(
        int $guruId,
        int $ruangId,
        int $kelasId,
        string $hari,
        string $mulai,
        string $selesai,
        ?int $abaikanId = null,
    ): array {
        $unitReguler = DB::table('kelas')->where('id', $kelasId)->value('unit_id');

        $reguler = fn () => JadwalQuery::reguler()
            ->where('jadwal.hari', $hari)
            ->where('jadwal.jam_mulai', '<', $selesai)
            ->where('jadwal.jam_selesai', '>', $mulai)
            ->when($abaikanId, fn ($q) => $q->where('jadwal.id', '!=', $abaikanId));

        $khusus = fn () => JadwalQuery::khusus()
            ->where('jadwal_khusus.tanggal', '>=', Carbon::today()->toDateString())
            ->whereRaw('DAYOFWEEK(jadwal_khusus.tanggal) = ?', [self::DAYOFWEEK[$hari] ?? 0])
            ->where('jadwal_khusus.jam_mulai', '<', $selesai)
            ->where('jadwal_khusus.jam_selesai', '>', $mulai)
            ->when($abaikanId, fn ($q) => $q->where(fn ($w) => $w
                ->whereNull('jadwal_khusus.jadwal_reguler_id')
                ->orWhere('jadwal_khusus.jadwal_reguler_id', '!=', $abaikanId)))
            ->whereNotExists(function ($sub) use ($unitReguler, $kelasId) {
                $sub->selectRaw('1')
                    ->from('periode as pr')
                    ->where('pr.unit_id', $unitReguler)
                    ->whereNull('pr.dibatalkan_pada')
                    ->whereColumn('pr.tanggal_mulai', '<=', 'jadwal_khusus.tanggal')
                    ->whereColumn('pr.tanggal_selesai', '>=', 'jadwal_khusus.tanggal')
                    ->where(function ($w) use ($kelasId) {
                        $w->where('pr.seluruh_unit', true)
                            ->orWhereExists(function ($x) use ($kelasId) {
                                $x->selectRaw('1')
                                    ->from('periode_kelas as pk')
                                    ->whereColumn('pk.periode_id', 'pr.id')
                                    ->where('pk.kelas_id', $kelasId);
                            });
                    });
            });

        return self::kumpulkan($guruId, $ruangId, $kelasId, $reguler, $khusus);
    }

    /**
     * Konflik untuk jadwal KHUSUS pada satu tanggal. Dibandingkan dengan sesi yang berlaku pada tanggal itu:
     * sesi reguler yang tidak digantikan dan tidak dihentikan periode di unit asalnya, serta jadwal khusus lain.
     *
     * @param  int|null  $abaikanKhususId  jadwal khusus yang sedang diubah
     * @param  int|null  $gantiJadwalId  sesi reguler yang akan digantikan (tidak dihitung)
     * @return array<int, array<string, mixed>>
     */
    public static function cariPadaTanggal(
        int $guruId,
        int $ruangId,
        int $kelasId,
        string $tanggal,
        string $mulai,
        string $selesai,
        ?int $abaikanKhususId = null,
        ?int $gantiJadwalId = null,
    ): array {
        $hari = self::hariDariTanggal($tanggal);

        if ($hari === null) {
            return [];
        }

        $reguler = function () use ($tanggal, $hari, $mulai, $selesai, $gantiJadwalId) {
            $q = JadwalQuery::reguler()
                ->where('ta.tanggal_mulai', '<=', $tanggal)
                ->where('ta.tanggal_selesai', '>=', $tanggal)
                ->where('jadwal.hari', $hari)
                ->where('jadwal.jam_mulai', '<', $selesai)
                ->where('jadwal.jam_selesai', '>', $mulai)
                ->when($gantiJadwalId, fn ($w) => $w->where('jadwal.id', '!=', $gantiJadwalId))
                ->whereNotExists(function ($sub) use ($tanggal) {
                    $sub->selectRaw('1')
                        ->from('jadwal_khusus as jk')
                        ->whereColumn('jk.jadwal_reguler_id', 'jadwal.id')
                        ->where('jk.tanggal', $tanggal)
                        ->whereNull('jk.deleted_at');
                });

            return JadwalQuery::tanpaPeriode($q, $tanggal);
        };

        $khusus = fn () => JadwalQuery::khusus()
            ->where('jadwal_khusus.tanggal', $tanggal)
            ->where('jadwal_khusus.jam_mulai', '<', $selesai)
            ->where('jadwal_khusus.jam_selesai', '>', $mulai)
            ->when($abaikanKhususId, fn ($q) => $q->where('jadwal_khusus.id', '!=', $abaikanKhususId));

        return self::kumpulkan($guruId, $ruangId, $kelasId, $reguler, $khusus);
    }

    private static function kumpulkan(int $guruId, int $ruangId, int $kelasId, Closure $reguler, Closure $khusus): array
    {
        $saringan = [
            'guru' => fn ($q) => $q->where('p.guru_id', $guruId),
            'ruang' => fn ($q, $tabel) => $q->where("{$tabel}.ruang_id", $ruangId),
            'kelas' => fn ($q) => $q->where('p.kelas_id', $kelasId),
        ];

        $hasil = [];

        foreach ($saringan as $jenis => $saring) {
            $baris = $saring($reguler(), 'jadwal')
                ->orderBy('jadwal.jam_mulai')
                ->get([
                    'jadwal.hari', 'jadwal.jam_mulai', 'jadwal.jam_selesai',
                    'g.nama_lengkap as guru', 'm.nama as mapel', 'k.nama as kelas',
                    'u.nama as unit', 'r.nama_kode as ruang',
                ]);

            foreach ($baris as $r) {
                $hasil[] = [
                    'jenis' => $jenis, 'sumber' => 'reguler', 'tanggal' => null, 'keterangan' => null,
                    'hari' => $r->hari, 'jam_mulai' => $r->jam_mulai, 'jam_selesai' => $r->jam_selesai,
                    'guru' => $r->guru, 'mapel' => $r->mapel, 'kelas' => $r->kelas,
                    'unit' => $r->unit, 'ruang' => $r->ruang,
                ];
            }

            $baris = $saring($khusus(), 'jadwal_khusus')
                ->orderBy('jadwal_khusus.tanggal')
                ->orderBy('jadwal_khusus.jam_mulai')
                ->get([
                    'jadwal_khusus.tanggal', 'jadwal_khusus.jam_mulai', 'jadwal_khusus.jam_selesai', 'jadwal_khusus.keterangan',
                    'g.nama_lengkap as guru', 'm.nama as mapel', 'k.nama as kelas',
                    'u.nama as unit', 'r.nama_kode as ruang',
                ]);

            foreach ($baris as $r) {
                $hasil[] = [
                    'jenis' => $jenis, 'sumber' => 'khusus', 'tanggal' => $r->tanggal, 'keterangan' => $r->keterangan,
                    'hari' => self::hariDariTanggal($r->tanggal) ?? 'SENIN',
                    'jam_mulai' => $r->jam_mulai, 'jam_selesai' => $r->jam_selesai,
                    'guru' => $r->guru, 'mapel' => $r->mapel, 'kelas' => $r->kelas,
                    'unit' => $r->unit, 'ruang' => $r->ruang,
                ];
            }
        }

        return $hasil;
    }
}