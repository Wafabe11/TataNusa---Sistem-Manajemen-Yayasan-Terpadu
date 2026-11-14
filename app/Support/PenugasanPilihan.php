<?php

namespace App\Support;

use App\Models\GuruUnit;
use App\Models\PenugasanMengajar;
use Illuminate\Support\Collection;

class PenugasanPilihan
{
    /**
     * Penugasan yang boleh dijadwalkan di unit ini pada tahun ajaran tertentu.
     *
     * @return Collection<int, array{id: int, kelas_id: int, label: string}>
     */
    public static function untukUnit(int $unitId, int $tahunAjaranId): Collection
    {
        return PenugasanMengajar::query()
            ->join('kelas', 'kelas.id', '=', 'penugasan_mengajar.kelas_id')
            ->join('guru', 'guru.id', '=', 'penugasan_mengajar.guru_id')
            ->join('mata_pelajaran as m', 'm.id', '=', 'penugasan_mengajar.mata_pelajaran_id')
            ->where('kelas.unit_id', $unitId)
            ->where('kelas.is_active', true)
            ->where('penugasan_mengajar.tahun_ajaran_id', $tahunAjaranId)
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
    }
}