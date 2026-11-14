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
}