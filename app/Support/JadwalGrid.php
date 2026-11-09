<?php

namespace App\Support;

use App\Enums\Hari;
use Illuminate\Support\Collection;

class JadwalGrid
{
    /** Skala tampilan: piksel per menit (1 jam = 72 px). */
    public const PX_PER_MENIT = 1.2;

    /**
     * Menyusun slot menjadi data siap tampil: rentang jam, garis jam, dan posisi lajur per hari.
     *
     * @param Collection<int, object> $events objek dengan hari, jam_mulai, dan jam_selesai ('HH:MM:SS')
     */
    public static function susun(Collection $events, int $jamMulaiBawaan = 7, int $jamSelesaiBawaan = 16): array
    {
        $keMenit = fn (string $t) => ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2);

        $items = $events->map(function ($e) use ($keMenit) {
            $e->mulai = $keMenit($e->jam_mulai);
            $e->selesai = $keMenit($e->jam_selesai);

            return $e;
        });

        $awal = $items->isEmpty()
            ? $jamMulaiBawaan * 60
            : min($jamMulaiBawaan * 60, intdiv((int) $items->min('mulai'), 60) * 60);

        $akhir = $items->isEmpty()
            ? $jamSelesaiBawaan * 60
            : max($jamSelesaiBawaan * 60, (int) (ceil($items->max('selesai') / 60) * 60));

        $jam = [];
        for ($m = $awal; $m <= $akhir; $m += 60) {
            $jam[] = [
                'label' => sprintf('%02d:00', intdiv($m, 60)),
                'y' => ($m - $awal) * self::PX_PER_MENIT,
            ];
        }

        $perHari = [];
        foreach (Hari::cases() as $h) {
            $perHari[$h->value] = self::lajur(
                $items->where('hari', $h->value)->sortBy([['mulai', 'asc'], ['selesai', 'asc']])->values()
            );
        }

        return [
            'px' => self::PX_PER_MENIT,
            'awal' => $awal,
            'akhir' => $akhir,
            'tinggi' => ($akhir - $awal) * self::PX_PER_MENIT,
            'jam' => $jam,
            'hari' => $perHari,
            'jumlah' => $items->count(),
            'total_menit' => (int) $items->sum(fn ($e) => $e->selesai - $e->mulai),
        ];
    }

    /** Membagi slot yang berhimpitan ke lajur berdampingan. Slot yang tidak berhimpitan memakai lebar penuh. */
    private static function lajur(Collection $harian): Collection
    {
        $hasil = collect();
        $klaster = [];
        $akhirKlaster = -1;
        $akhirLajur = [];

        $tutupKlaster = function () use (&$klaster, $hasil) {
            if ($klaster === []) {
                return;
            }

            $jumlah = max(array_map(fn ($e) => $e->lajur, $klaster)) + 1;

            foreach ($klaster as $e) {
                $e->jumlah_lajur = $jumlah;
                $hasil->push($e);
            }

            $klaster = [];
        };

        foreach ($harian as $e) {
            if ($klaster !== [] && $e->mulai >= $akhirKlaster) {
                $tutupKlaster();
                $akhirLajur = [];
            }

            $idx = null;
            foreach ($akhirLajur as $i => $akhir) {
                if ($akhir <= $e->mulai) {
                    $idx = $i;
                    break;
                }
            }

            if ($idx === null) {
                $idx = count($akhirLajur);
            }

            $akhirLajur[$idx] = $e->selesai;
            $e->lajur = $idx;
            $klaster[] = $e;
            $akhirKlaster = max($akhirKlaster, $e->selesai);
        }

        $tutupKlaster();

        return $hasil;
    }
}