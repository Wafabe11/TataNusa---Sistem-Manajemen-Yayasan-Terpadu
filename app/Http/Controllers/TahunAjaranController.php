<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\TahunAjaranRequest;
use App\Models\TahunAjaran;
use App\Models\UnitPendidikan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    use ScopedToAdminUnit;

    public function index(): View
    {
        $items = TahunAjaran::where('unit_id', $this->unitId())
            ->orderByDesc('is_active')
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('tahun-ajaran.index', [
            'items' => $items,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(): View
    {
        $this->unitId();

        return view('tahun-ajaran.create');
    }

    public function store(TahunAjaranRequest $request): RedirectResponse
    {
        $tahunAjaran = new TahunAjaran($request->validated());
        $tahunAjaran->unit_id = $this->unitId();
        $tahunAjaran->is_active = false;
        $tahunAjaran->save();

        return redirect()->route('tahun-ajaran.index')
            ->with('status', "Tahun ajaran {$tahunAjaran->nama} ditambahkan. Klik \"Aktifkan\" untuk menjadikannya tahun ajaran berjalan.");
    }

    public function edit(TahunAjaran $tahunAjaran): View
    {
        $this->milikUnit($tahunAjaran);

        return view('tahun-ajaran.edit', ['tahunAjaran' => $tahunAjaran]);
    }

    public function update(TahunAjaranRequest $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $tahunAjaran->update($request->validated());

        return redirect()->route('tahun-ajaran.index')
            ->with('status', "Tahun ajaran {$tahunAjaran->nama} berhasil diperbarui.");
    }

    /** Aktifkan (yang aktif lama diarsipkan) atau arsipkan yang sedang aktif. */
    public function status(TahunAjaran $tahunAjaran): RedirectResponse
    {
        $this->milikUnit($tahunAjaran);

        if ($tahunAjaran->is_active) {
            $tahunAjaran->is_active = false;
            $tahunAjaran->save();

            return redirect()->route('tahun-ajaran.index')
                ->with('status', "Tahun ajaran {$tahunAjaran->nama} diarsipkan. Unit belum punya tahun ajaran aktif.");
        }

        DB::transaction(function () use ($tahunAjaran) {
            // Kunci baris unit supaya dua permintaan bersamaan tidak menghasilkan dua yang aktif
            UnitPendidikan::whereKey($tahunAjaran->unit_id)->lockForUpdate()->first();

            TahunAjaran::where('unit_id', $tahunAjaran->unit_id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            $tahunAjaran->is_active = true;
            $tahunAjaran->save();
        });

        return redirect()->route('tahun-ajaran.index')
            ->with('status', "Tahun ajaran {$tahunAjaran->nama} sekarang aktif.");
    }

    public function destroy(Request $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $this->milikUnit($tahunAjaran);

        if ($request->input('konfirmasi') !== $tahunAjaran->nama) {
            return redirect()->route('tahun-ajaran.index')
                ->with('error', 'Konfirmasi nama tidak cocok. Tahun ajaran tidak dihapus.');
        }

        if ($tahunAjaran->is_active) {
            return redirect()->route('tahun-ajaran.index')
                ->with('error', 'Tahun ajaran yang sedang aktif tidak bisa dihapus. Arsipkan dulu.');
        }

        try {
            $tahunAjaran->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: sudah dipakai data lain
            if ((string) $e->getCode() === '23000') {
                return redirect()->route('tahun-ajaran.index')->with('error',
                    "Tahun ajaran {$tahunAjaran->nama} sudah dipakai data lain (kelas, jadwal, atau lainnya) dan tidak bisa dihapus. Biarkan berstatus Arsip.");
            }

            throw $e;
        }

        return redirect()->route('tahun-ajaran.index')
            ->with('status', "Tahun ajaran {$tahunAjaran->nama} dihapus permanen.");
    }

    /** Data milik unit lain: 403 (E14). */
    private function milikUnit(TahunAjaran $tahunAjaran): void
    {
        abort_if($tahunAjaran->unit_id !== $this->unitId(), 403);
    }
}