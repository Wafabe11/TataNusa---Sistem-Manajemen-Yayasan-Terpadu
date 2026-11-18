<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class JadwalQuery
{
    /** Sesi reguler yang belum dihapus. Alias: p, ta, g, m, k, u, r. */
    public static function reguler(bool $aktifSaja = true): Builder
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

        return $aktifSaja ? $q->where('ta.is_active', true) : $q;
    }

    /** Jadwal khusus yang belum dihapus. Alias sama dengan reguler(). */
    public static function khusus(bool $aktifSaja = true): Builder
    {
        $q = DB::table('jadwal_khusus')
            ->join('penugasan_mengajar as p', 'p.id', '=', 'jadwal_khusus.penugasan_id')
            ->join('tahun_ajaran as ta', 'ta.id', '=', 'p.tahun_ajaran_id')
            ->join('guru as g', 'g.id', '=', 'p.guru_id')
            ->join('mata_pelajaran as m', 'm.id', '=', 'p.mata_pelajaran_id')
            ->join('kelas as k', 'k.id', '=', 'p.kelas_id')
            ->join('unit_pendidikan as u', 'u.id', '=', 'k.unit_id')
            ->join('ruang as r', 'r.id', '=', 'jadwal_khusus.ruang_id')
            ->whereNull('jadwal_khusus.deleted_at');

        return $aktifSaja ? $q->where('ta.is_active', true) : $q;
    }

    /**
     * Menyingkirkan sesi reguler yang tidak berlaku pada $tanggal karena unit dan kelasnya
     * sedang dalam periode penghentian jadwal reguler. Kebijakan dibaca dari unit asal sesi.
     * Butuh alias k dan p dari reguler().
     */
    public static function tanpaPeriode(Builder $q, string $tanggal): Builder
    {
        return $q->whereNotExists(function ($sub) use ($tanggal) {
            $sub->selectRaw('1')
                ->from('periode as pr')
                ->whereColumn('pr.unit_id', 'k.unit_id')
                ->whereNull('pr.dibatalkan_pada')
                ->where('pr.tanggal_mulai', '<=', $tanggal)
                ->where('pr.tanggal_selesai', '>=', $tanggal)
                ->where(function ($w) {
                    $w->where('pr.seluruh_unit', true)
                        ->orWhereExists(function ($x) {
                            $x->selectRaw('1')
                                ->from('periode_kelas as pk')
                                ->whereColumn('pk.periode_id', 'pr.id')
                                ->whereColumn('pk.kelas_id', 'p.kelas_id');
                        });
                });
        });
    }

    /** Periode (belum dibatalkan) yang menghentikan jadwal reguler kelas itu pada tanggal tertentu, atau null. */
    public static function periodeMenghentikan(int $unitId, int $kelasId, string $tanggal): ?object
    {
        return DB::table('periode as pr')
            ->where('pr.unit_id', $unitId)
            ->whereNull('pr.dibatalkan_pada')
            ->where('pr.tanggal_mulai', '<=', $tanggal)
            ->where('pr.tanggal_selesai', '>=', $tanggal)
            ->where(function ($w) use ($kelasId) {
                $w->where('pr.seluruh_unit', true)
                    ->orWhereExists(function ($x) use ($kelasId) {
                        $x->selectRaw('1')
                            ->from('periode_kelas as pk')
                            ->whereColumn('pk.periode_id', 'pr.id')
                            ->where('pk.kelas_id', $kelasId);
                    });
            })
            ->first(['pr.id', 'pr.nama']);
    }
}