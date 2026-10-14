<?php

namespace App\Http\Controllers;

use App\Enums\Jenjang;
use App\Http\Requests\UnitPendidikanRequest;
use App\Models\UnitPendidikan;
use App\Models\Yayasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitPendidikanController extends Controller
{
    public function index(Request $request): View
    {
        $jenjang = Jenjang::tryFrom((string) $request->query('jenjang'));

        $units = UnitPendidikan::query()
            ->when($jenjang, fn ($query) => $query->where('jenjang', $jenjang->value))
            ->orderByDesc('is_active')
            ->orderBy('jenjang')
            ->orderBy('nama')
            ->get();

        return view('unit-pendidikan.index', [
            'units' => $units,
            'jenjangs' => Jenjang::cases(),
        ]);
    }

    public function create(): View
    {
        return view('unit-pendidikan.create');
    }

    public function store(UnitPendidikanRequest $request): RedirectResponse
    {
        $unit = new UnitPendidikan($request->validated());
        $unit->yayasan_id = Yayasan::firstOrFail()->id;
        $unit->save();

        return redirect()->route('unit-pendidikan.index')
            ->with('status', "Unit {$unit->nama} berhasil ditambahkan.");
    }

    public function edit(UnitPendidikan $unit): View
    {
        return view('unit-pendidikan.edit', ['unit' => $unit]);
    }

    public function update(UnitPendidikanRequest $request, UnitPendidikan $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return redirect()->route('unit-pendidikan.index')
            ->with('status', "Unit {$unit->nama} berhasil diperbarui.");
    }

    public function toggle(UnitPendidikan $unit): RedirectResponse
    {
        $unit->is_active = ! $unit->is_active;
        $unit->save();

        $aksi = $unit->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('unit-pendidikan.index')
            ->with('status', "Unit {$unit->nama} {$aksi}.");
    }
}