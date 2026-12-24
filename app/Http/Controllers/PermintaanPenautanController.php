<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\PermintaanPenautan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PermintaanPenautanController extends Controller
{
    private const STATUS = [
        PermintaanPenautan::MENUNGGU,
        PermintaanPenautan::DISETUJUI,
        PermintaanPenautan::DITOLAK,
        PermintaanPenautan::DIBATALKAN,
    ];

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', PermintaanPenautan::MENUNGGU);

        if ($status !== 'SEMUA' && ! in_array($status, self::STATUS, true)) {
            $status = PermintaanPenautan::MENUNGGU;
        }

        $items = PermintaanPenautan::with(['unit', 'unitAsal', 'guru'])
            ->when($status !== 'SEMUA', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(30)
            ->withQueryString();

        $jumlah = PermintaanPenautan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('permintaan-penautan.index', [
            'items' => $items,
            'status' => $status,
            'jumlah' => $jumlah,
        ]);
    }

    public function show(Request $request, PermintaanPenautan $permintaan): View
    {
        $permintaan->load(['unit', 'unitAsal', 'pengaju', 'pemutus', 'guru']);

        $q = trim((string) $request->query('q', $permintaan->nama_guru));

        $kandidat = $q === '' ? collect() : Guru::with('assignments.unit')
            ->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%{$q}%")
                ->orWhere('nip_nidn', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%"))
            ->orderBy('nama_lengkap')
            ->limit(20)
            ->get();

        return view('permintaan-penautan.show', [
            'permintaan' => $permintaan,
            'kandidat' => $kandidat,
            'q' => $q,
        ]);
    }

    public function setujui(Request $request, PermintaanPenautan $permintaan): RedirectResponse
    {
        $d = $request->validate(
            ['guru_id' => ['required', 'exists:guru,id']],
            ['guru_id.required' => 'Pilih guru yang cocok terlebih dahulu.', 'guru_id.exists' => 'Guru tidak valid.'],
        );

        $guru = Guru::findOrFail($d['guru_id']);

        $galat = DB::transaction(function () use ($permintaan, $guru) {
            $p = PermintaanPenautan::whereKey($permintaan->id)->lockForUpdate()->first();

            if ($p->status !== PermintaanPenautan::MENUNGGU) {
                return 'Permintaan ini sudah diputuskan atau dibatalkan.';
            }

            if (GuruUnit::where('guru_id', $guru->id)->where('unit_id', $p->unit_id)->exists()) {
                return "{$guru->nama_lengkap} sudah tertaut ke unit pemohon. Tolak permintaan ini bila sudah tidak diperlukan.";
            }

            GuruUnit::create(['guru_id' => $guru->id, 'unit_id' => $p->unit_id]);

            $p->status = PermintaanPenautan::DISETUJUI;
            $p->guru_id = $guru->id;
            $p->diputuskan_oleh = auth()->id();
            $p->diputuskan_pada = now();
            $p->save();

            return null;
        });

        if ($galat) {
            return redirect()->route('permintaan-penautan.show', $permintaan)->with('error', $galat);
        }

        $guru->refreshActiveState();

        return redirect()->route('permintaan-penautan.index')
            ->with('status', "{$guru->nama_lengkap} ditautkan ke unit pemohon. Tidak ada akun baru yang dibuat.");
    }

    public function tolak(Request $request, PermintaanPenautan $permintaan): RedirectResponse
    {
        $d = $request->validate(
            ['alasan' => ['required', 'string', 'max:255']],
            ['alasan.required' => 'Alasan penolakan wajib diisi.', 'alasan.max' => 'Alasan maksimal 255 karakter.'],
        );

        $galat = DB::transaction(function () use ($permintaan, $d) {
            $p = PermintaanPenautan::whereKey($permintaan->id)->lockForUpdate()->first();

            if ($p->status !== PermintaanPenautan::MENUNGGU) {
                return 'Permintaan ini sudah diputuskan atau dibatalkan.';
            }

            $p->status = PermintaanPenautan::DITOLAK;
            $p->alasan_tolak = $d['alasan'];
            $p->diputuskan_oleh = auth()->id();
            $p->diputuskan_pada = now();
            $p->save();

            return null;
        });

        if ($galat) {
            return redirect()->route('permintaan-penautan.show', $permintaan)->with('error', $galat);
        }

        return redirect()->route('permintaan-penautan.index')
            ->with('status', "Permintaan untuk {$permintaan->nama_guru} ditolak.");
    }
}