<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class JadwalKonflik
{
    /**
     * Mencari slot lain yang bentrok. Dua slot bentrok jika harinya sama dan jamnya beririsan
     * (jam selesai yang sama dengan jam mulai slot lain tidak dihitung bentrok).
     * Hanya jadwal tahun ajaran AKTIF di tiap unit yang dibandingkan, termasuk unit lain untuk guru yang sama.
     *
     * @return array<int, array<string, string>>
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
        $dasar = fn () => DB::table('jadwal')
            ->join('penugasan_mengajar as p', 'p.id', '=', 'jadwal.penugasan_id')
            ->join('tahun_ajaran as ta', 'ta.id', '=', 'p.tahun_ajaran_id')
            ->join('guru as g', 'g.id', '=', 'p.guru_id')
            ->join('mata_pelajaran as m', 'm.id', '=', 'p.mata_pelajaran_id')
            ->join('kelas as k', 'k.id', '=', 'p.kelas_id')
            ->join('unit_pendidikan as u', 'u.id', '=', 'k.unit_id')
            ->join('ruang as r', 'r.id', '=', 'jadwal.ruang_id')
            ->whereNull('jadwal.deleted_at')
            ->where('ta.is_active', true)
            ->where('jadwal.hari', $hari)
            ->where('jadwal.jam_mulai', '<', $selesai)
            ->where('jadwal.jam_selesai', '>', $mulai)
            ->when($abaikanId, fn ($q) => $q->where('jadwal.id', '!=', $abaikanId))
            ->orderBy('jadwal.jam_mulai')
            ->select([
                'jadwal.hari', 'jadwal.jam_mulai', 'jadwal.jam_selesai',
                'g.nama_lengkap as guru', 'm.nama as mapel', 'k.nama as kelas',
                'u.nama as unit', 'r.nama_kode as ruang',
            ]);

        $saringan = [
            'guru' => fn ($q) => $q->where('p.guru_id', $guruId),
            'ruang' => fn ($q) => $q->where('jadwal.ruang_id', $ruangId),
            'kelas' => fn ($q) => $q->where('p.kelas_id', $kelasId),
        ];

        $hasil = [];

        foreach ($saringan as $jenis => $saring) {
            foreach ($saring($dasar())->get() as $r) {
                $hasil[] = [
                    'jenis' => $jenis,
                    'hari' => $r->hari,
                    'jam_mulai' => $r->jam_mulai,
                    'jam_selesai' => $r->jam_selesai,
                    'guru' => $r->guru,
                    'mapel' => $r->mapel,
                    'kelas' => $r->kelas,
                    'unit' => $r->unit,
                    'ruang' => $r->ruang,
                ];
            }
        }

        return $hasil;
    }
}