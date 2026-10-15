<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\RuangRequest;
use App\Models\Ruang;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RuangController extends Controller
{
    use ScopedToAdminUnit;

    public function index(): View
    {
        $items = Ruang::where('unit_id', $this->unitId())
            ->orderByDesc('is_active')
            ->orderBy('gedung')
            ->orderBy('nama_kode')
            ->get();

        return view('ruang.index', [
            'items' => $items,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(): View
    {
        $this->unitId();

        return view('ruang.form');
    }

    public function store(RuangRequest $request): RedirectResponse
    {
        $ruang = new Ruang($request->validated());
        $ruang->unit_id = $this->unitId();
        $ruang->is_active = true;
        $ruang->save();

        return redirect()->route('ruang.index')
            ->with('status', "Ruang {$ruang->nama_kode} berhasil ditambahkan.");
    }

    public function edit(Ruang $ruang): View
    {
        $this->milikUnit($ruang);

        return view('ruang.form', ['ruang' => $ruang]);
    }

    public function update(RuangRequest $request, Ruang $ruang): RedirectResponse
    {
        $ruang->update($request->validated());

        return redirect()->route('ruang.index')
            ->with('status', "Ruang {$ruang->nama_kode} berhasil diperbarui.");
    }

    public function status(Ruang $ruang): RedirectResponse
    {
        $this->milikUnit($ruang);

        $ruang->is_active = ! $ruang->is_active;
        $ruang->save();

        $aksi = $ruang->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('ruang.index')
            ->with('status', "Ruang {$ruang->nama_kode} {$aksi}.");
    }

    public function destroy(Request $request, Ruang $ruang): RedirectResponse
    {
        $this->milikUnit($ruang);

        if ($request->input('konfirmasi') !== $ruang->nama_kode) {
            return redirect()->route('ruang.index')
                ->with('error', 'Konfirmasi nama ruang tidak cocok. Ruang tidak dihapus.');
        }

        try {
            $ruang->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: ruang sudah dipakai data lain
            if ((string) $e->getCode() === '23000') {
                return redirect()->route('ruang.index')->with('error',
                    "Ruang {$ruang->nama_kode} sudah dipakai data lain (misalnya jadwal) dan tidak bisa dihapus. Nonaktifkan saja.");
            }

            throw $e;
        }

        return redirect()->route('ruang.index')
            ->with('status', "Ruang {$ruang->nama_kode} dihapus permanen.");
    }

    /** Data milik unit lain: 403 (E14). */
    private function milikUnit(Ruang $ruang): void
    {
        abort_if($ruang->unit_id !== $this->unitId(), 403);
    }
}