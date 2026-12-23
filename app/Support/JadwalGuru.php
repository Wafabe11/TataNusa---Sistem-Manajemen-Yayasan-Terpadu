<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class JadwalGuru
{
    /**
     * Sesi yang berlaku dalam satu minggu untuk seorang guru di semua unitnya,
     * beserta periode yang beririsan dan daftar unit tempat guru terdaftar.
     *
     * @return array{events: Collection, periode: Collection, unit: Collection}
     */
    public static function pekan(int $guruId, Carbon $senin): array
    {
        $hasil = JadwalPekan::untukGuru($guruId, $senin);

        $unit = DB::table('guru_unit as gu')
            ->join('unit_pendidikan as u', 'u.id', '=', 'gu.unit_id')
            ->where('gu.guru_id', $guruId)
            ->orderBy('u.nama')
            ->get(['u.id', 'u.nama', 'u.is_active as unit_aktif', 'gu.is_active as tautan_aktif']);

        return ['events' => $hasil['events'], 'periode' => $hasil['periode'], 'unit' => $unit];
    }

    /** Sesi dikelompokkan per tanggal 'Y-m-d', terurut menurut jam mulai. */
    public static function perTanggal(Collection $events): Collection
    {
        return $events->sortBy('jam_mulai')->groupBy('tanggal');
    }

    /** Periode yang menghentikan jadwal reguler pada tanggal itu (di unit mana pun milik guru). */
    public static function periodePada(Collection $periode, string $tanggal): Collection
    {
        return $periode
            ->filter(fn ($p) => $tanggal >= $p->tanggal_mulai && $tanggal <= $p->tanggal_selesai)
            ->values();
    }

    /** Id unit yang hanya bisa dilihat: unit nonaktif atau tautan guru ke unit itu nonaktif (OQ20). */
    public static function unitHanyaLihat(Collection $unit): array
    {
        return $unit
            ->filter(fn ($u) => ! $u->unit_aktif || ! $u->tautan_aktif)
            ->pluck('id')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    public static function durasiMenit(object $e): int
    {
        return self::menit($e->jam_selesai) - self::menit($e->jam_mulai);
    }

    private static function menit(string $t): int
    {
        return ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2);
    }
}