<?php

namespace App\Http\Controllers;

use App\Enums\Hari;
use App\Support\JadwalGrid;
use App\Support\JadwalGuru;
use App\Support\Pekan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalSayaController extends Controller
{
    /** Jadwal milik guru yang sedang login, di semua unit tempat ia terdaftar. Hanya lihat. */
    public function index(Request $request): View
    {
        $guruId = auth()->user()->guru_id;
        $senin = Pekan::seninDari($request->query('minggu'));
        $tampilan = $request->query('tampilan') === 'tabel' ? 'tabel' : 'agenda';

        $events = collect();
        $periode = collect();
        $unit = collect();

        if ($guruId) {
            $hasil = JadwalGuru::pekan((int) $guruId, $senin);
            $events = $hasil['events'];
            $periode = $hasil['periode'];
            $unit = $hasil['unit'];
        }

        $tanggalHari = [];
        foreach (Hari::cases() as $i => $h) {
            $tanggalHari[$h->value] = $senin->copy()->addDays($i);
        }

        return view('jadwal-saya.index', [
            'guruTertaut' => (bool) $guruId,
            'tampilan' => $tampilan,
            'senin' => $senin,
            'hariList' => Hari::cases(),
            'tanggalHari' => $tanggalHari,
            'events' => $events,
            'perTanggal' => JadwalGuru::perTanggal($events),
            'periode' => $periode,
            'banyakUnit' => $unit->count() > 1,
            'unitHanyaLihat' => JadwalGuru::unitHanyaLihat($unit),
            'totalMenit' => $events->sum(fn ($e) => JadwalGuru::durasiMenit($e)),
            'grid' => $tampilan === 'tabel' ? JadwalGrid::susun($events) : null,
        ]);
    }
}