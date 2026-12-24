<?php

namespace App\Http\Controllers;

use App\Enums\Hari;
use App\Models\User;
use App\Support\JadwalGuru;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Halaman pertama setelah login. Tampilannya dipilih menurut role (F7.4). */
    public function __invoke(): View
    {
        $user = auth()->user();

        return match ($user->role) {
            User::ROLE_SUPER_ADMIN => view('dashboard.super-admin'),
            User::ROLE_ADMIN_UNIT => view('dashboard.admin-unit'),
            default => view('dashboard.guru', $this->dataGuru($user)),
        };
    }

    /** Data asli dashboard guru: sesi hari ini, ringkasan minggu ini, dan periode yang berjalan. */
    private function dataGuru(User $user): array
    {
        $guruId = $user->guru_id;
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

        return [
            'guruTertaut' => (bool) $guruId,
            'hariIniMinggu' => $hariIni->dayOfWeekIso === 7,
            'sesiHariIni' => $perTanggal->get($hariIniStr, collect())->values(),
            'periodeHariIni' => JadwalGuru::periodePada($periode, $hariIniStr)->unique('id')->values(),
            'ringkasanMinggu' => $ringkasan,
            'jumlahMinggu' => $events->count(),
            'menitMinggu' => $events->sum(fn ($e) => JadwalGuru::durasiMenit($e)),
        ];
    }
}
