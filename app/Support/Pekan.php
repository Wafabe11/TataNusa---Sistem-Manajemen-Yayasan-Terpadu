<?php

namespace App\Support;

use Carbon\Carbon;

class Pekan
{
    /** Senin pada minggu yang memuat tanggal 'Y-m-d' (bawaan: minggu ini). */
    public static function seninDari(?string $nilai): Carbon
    {
        $tanggal = Carbon::today();

        if ($nilai) {
            try {
                $d = Carbon::createFromFormat('Y-m-d', $nilai);

                if ($d) {
                    $tanggal = $d;
                }
            } catch (\Throwable) {
                // jatuh ke minggu ini
            }
        }

        return $tanggal->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
    }
}