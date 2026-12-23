<?php

namespace App\View\Composers;

use App\Enums\Hari;
use App\Support\JadwalGuru;
use Carbon\Carbon;
use Illuminate\View\View;

class GuruDashboardComposer
{
    public function compose(View $view): void
    {
        $guruId = auth()->user()?->guru_id;
        $hariIni = Carbon::today();
        $senin = $hariIni->copy()->startOfWeek(Carbon::MONDAY);

        $events = collect();
        $periode = collect();

        if ($guruId) {
            $hasil = JadwalGuru::pekan((int) $guruId, $senin);
            $events = $hasil['events'];
            $periode = $hasil['periode'];
        }

        $perTanggal = JadwalGuru::perTanggal($events);
        $hariIniStr = $hariIni->toDateString();

        $ringkasan = [];
        foreach (Hari::cases() as $i => $h) {
            $tgl = $senin->copy()->addDays($i)->toDateString();

            $ringkasan[] = [
                'label' => $h->label(),
                'tanggal' => $tgl,
                'jumlah' => $perTanggal->get($tgl, collect())->count(),
                'hariIni' => $tgl === $hariIniStr,
            ];
        }

        $view->with([
            'guruTertaut' => (bool) $guruId,
            'hariIniMinggu' => $hariIni->dayOfWeekIso === 7,
            'sesiHariIni' => $perTanggal->get($hariIniStr, collect())->values(),
            'periodeHariIni' => JadwalGuru::periodePada($periode, $hariIniStr)->unique('id')->values(),
            'ringkasanMinggu' => $ringkasan,
            'jumlahMinggu' => $events->count(),
            'menitMinggu' => $events->sum(fn ($e) => JadwalGuru::durasiMenit($e)),
        ]);
    }
}