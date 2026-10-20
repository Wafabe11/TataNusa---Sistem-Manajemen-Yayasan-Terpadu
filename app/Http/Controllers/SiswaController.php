<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaController extends Controller
{
    use ScopedToAdminUnit;

    public function index(Request $request): View
    {
        $unitId = $this->unitId();
        $cari = trim((string) $request->query('q'));
        $taAktif = TahunAjaran::where('unit_id', $unitId)->where('is_active', true)->first();

        $items = Siswa::where('unit_id', $unitId)
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%{$cari}%")
                ->orWhere('nis_nim', 'like', "%{$cari}%")))
                ->with(['kelas' => fn ($q) => $q
                ->where('kelas.tahun_ajaran_id', $taAktif?->id ?? 0)
                ->whereNull('kelas_siswa.tanggal_berakhir')])
            ->orderByDesc('is_active')
            ->orderBy('nama_lengkap')
            ->paginate(25)
            ->withQueryString();

        return view('siswa.index', [
            'items' => $items,
            'unit' => auth()->user()->unit,
            'taAktif' => $taAktif,
        ]);
    }

    public function create(): View
    {
        $this->unitId();

        return view('siswa.form');
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        $siswa = new Siswa($request->validated());
        $siswa->unit_id = $this->unitId();
        $siswa->is_active = true;
        $siswa->save();

        return redirect()->route('siswa.index')
            ->with('status', "{$siswa->nama_lengkap} berhasil ditambahkan. Masukkan ke kelas lewat menu Kelas, lalu Anggota.");
    }

    public function edit(Siswa $siswa): View
    {
        $this->milikUnit($siswa);

        return view('siswa.form', ['siswa' => $siswa]);
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return redirect()->route('siswa.index')
            ->with('status', "Data {$siswa->nama_lengkap} berhasil diperbarui.");
    }

    public function status(Siswa $siswa): RedirectResponse
    {
        $this->milikUnit($siswa);

        $siswa->is_active = ! $siswa->is_active;
        $siswa->save();

        $aksi = $siswa->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('siswa.index')
            ->with('status', "{$siswa->nama_lengkap} {$aksi}.");
    }

    public function destroy(Request $request, Siswa $siswa): RedirectResponse
    {
        $this->milikUnit($siswa);

        if ($request->input('konfirmasi') !== $siswa->nis_nim) {
            return redirect()->route('siswa.index')
                ->with('error', 'Konfirmasi NIS/NIM tidak cocok. Data tidak dihapus.');
        }

        try {
            DB::transaction(function () use ($siswa) {
                $siswa->kelas()->detach();
                $siswa->delete();
            });
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: siswa sudah dipakai data lain (misalnya absensi)
            if ((string) $e->getCode() === '23000') {
                return redirect()->route('siswa.index')->with('error',
                    "{$siswa->nama_lengkap} sudah memiliki riwayat data dan tidak bisa dihapus. Nonaktifkan saja.");
            }

            throw $e;
        }

        return redirect()->route('siswa.index')
            ->with('status', "{$siswa->nama_lengkap} dihapus permanen.");
    }

    /** Data milik unit lain: 403 (E14). */
    private function milikUnit(Siswa $siswa): void
    {
        abort_if($siswa->unit_id !== $this->unitId(), 403);
    }
}