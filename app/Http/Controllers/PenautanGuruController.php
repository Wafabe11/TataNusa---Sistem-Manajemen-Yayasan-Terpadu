<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\PermintaanPenautanRequest;
use App\Models\PermintaanPenautan;
use App\Models\UnitPendidikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenautanGuruController extends Controller
{
    use ScopedToAdminUnit;

    /** Riwayat permintaan milik unit ini. Admin Unit tidak bisa melihat guru atau permintaan unit lain. */
    public function index(): View
    {
        $items = PermintaanPenautan::with('unitAsal')
            ->where('unit_id', $this->unitId())
            ->orderByRaw("status = 'MENUNGGU' DESC")
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('penautan-guru.index', [
            'items' => $items,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(): View
    {
        $unitLain = UnitPendidikan::where('id', '!=', $this->unitId())
            ->orderBy('jenjang')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('penautan-guru.create', ['unitLain' => $unitLain]);
    }

    public function store(PermintaanPenautanRequest $request): RedirectResponse
    {
        $unitId = $this->unitId();
        $d = $request->validated();
        $nama = trim($d['nama_guru']);

        $ganda = DB::transaction(function () use ($unitId, $d, $nama) {
            // Kunci baris unit supaya dua pengajuan bersamaan tidak sama-sama lolos
            UnitPendidikan::whereKey($unitId)->lockForUpdate()->first();

            $sudahAda = PermintaanPenautan::where('unit_id', $unitId)
                ->where('status', PermintaanPenautan::MENUNGGU)
                ->whereRaw('LOWER(nama_guru) = ?', [mb_strtolower($nama)])
                ->exists();

            if ($sudahAda) {
                return true;
            }

            $p = new PermintaanPenautan();
            $p->unit_id = $unitId;
            $p->unit_asal_id = $d['unit_asal_id'] ?? null;
            $p->nama_guru = $nama;
            $p->email = $d['email'] ?? null;
            $p->nip_nidn = $d['nip_nidn'] ?? null;
            $p->catatan = $d['catatan'] ?? null;
            $p->status = PermintaanPenautan::MENUNGGU;
            $p->diajukan_oleh = auth()->id();
            $p->save();

            return false;
        });

        if ($ganda) {
            return back()->withInput()->withErrors([
                'nama_guru' => 'Sudah ada permintaan yang masih menunggu untuk guru dengan nama ini.',
            ]);
        }

        return redirect()->route('penautan-guru.index')
            ->with('status', "Permintaan penautan untuk {$nama} dikirim ke administrator yayasan.");
    }

    public function batalkan(PermintaanPenautan $permintaan): RedirectResponse
    {
        abort_if((int) $permintaan->unit_id !== $this->unitId(), 403);   // E14

        if ($permintaan->status !== PermintaanPenautan::MENUNGGU) {
            return redirect()->route('penautan-guru.index')
                ->with('error', 'Permintaan ini sudah diputuskan atau dibatalkan.');
        }

        $permintaan->status = PermintaanPenautan::DIBATALKAN;
        $permintaan->dibatalkan_pada = now();
        $permintaan->save();

        return redirect()->route('penautan-guru.index')
            ->with('status', "Permintaan untuk {$permintaan->nama_guru} dibatalkan.");
    }
}