<?php

namespace App\Http\Controllers;

use App\Enums\Jenjang;
use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\MataPelajaranRequest;
use App\Models\MataPelajaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MataPelajaranController extends Controller
{
    use ScopedToAdminUnit;

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q'));

        $items = MataPelajaran::where('unit_id', $this->unitId())
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('kode', 'like', "%{$cari}%")))
            ->orderByDesc('is_active')
            ->orderBy('nama')
            ->get();

        return view('mata-pelajaran.index', [
            'items' => $items,
            'unit' => auth()->user()->unit,
            'universitas' => $this->universitas(),
        ]);
    }

    public function create(): View
    {
        $this->unitId();

        return view('mata-pelajaran.form', ['universitas' => $this->universitas()]);
    }

    public function store(MataPelajaranRequest $request): RedirectResponse
    {
        $mapel = new MataPelajaran($this->atribut($request));
        $mapel->unit_id = $this->unitId();
        $mapel->is_active = true;
        $mapel->save();

        return redirect()->route('mata-pelajaran.index')
            ->with('status', "{$mapel->nama} berhasil ditambahkan.");
    }

    public function edit(MataPelajaran $mataPelajaran): View
    {
        $this->milikUnit($mataPelajaran);

        return view('mata-pelajaran.form', [
            'mapel' => $mataPelajaran,
            'universitas' => $this->universitas(),
        ]);
    }

    public function update(MataPelajaranRequest $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $mataPelajaran->update($this->atribut($request));

        return redirect()->route('mata-pelajaran.index')
            ->with('status', "{$mataPelajaran->nama} berhasil diperbarui.");
    }

    public function status(MataPelajaran $mataPelajaran): RedirectResponse
    {
        $this->milikUnit($mataPelajaran);

        $mataPelajaran->is_active = ! $mataPelajaran->is_active;
        $mataPelajaran->save();

        $aksi = $mataPelajaran->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('mata-pelajaran.index')
            ->with('status', "{$mataPelajaran->nama} {$aksi}.");
    }

    public function destroy(Request $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $this->milikUnit($mataPelajaran);

        if ($request->input('konfirmasi') !== $mataPelajaran->kode) {
            return redirect()->route('mata-pelajaran.index')
                ->with('error', 'Konfirmasi kode tidak cocok. Data tidak dihapus.');
        }

        try {
            $mataPelajaran->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: sudah dipakai data lain
            if ((string) $e->getCode() === '23000') {
                return redirect()->route('mata-pelajaran.index')->with('error',
                    "{$mataPelajaran->nama} sudah dipakai data lain (misalnya penugasan atau jadwal) dan tidak bisa dihapus. Nonaktifkan saja.");
            }

            throw $e;
        }

        return redirect()->route('mata-pelajaran.index')
            ->with('status', "{$mataPelajaran->nama} dihapus permanen.");
    }

    /** Hanya satu dari jam_per_minggu atau sks yang terisi, sesuai jenjang unit. */
    private function atribut(MataPelajaranRequest $request): array
    {
        $v = $request->validated();
        $universitas = $this->universitas();

        return [
            'kode' => $v['kode'],
            'nama' => $v['nama'],
            'jam_per_minggu' => $universitas ? null : ($v['jam_per_minggu'] ?? null),
            'sks' => $universitas ? ($v['sks'] ?? null) : null,
        ];
    }

    private function universitas(): bool
    {
        return auth()->user()->unit?->jenjang === Jenjang::UNIVERSITAS;
    }

    /** Data milik unit lain: 403 (E14). */
    private function milikUnit(MataPelajaran $mapel): void
    {
        abort_if($mapel->unit_id !== $this->unitId(), 403);
    }
}