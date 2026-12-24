<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuruIdentitasRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\PermintaanPenautan;
use App\Models\UnitPendidikan;
use App\Support\TemporaryPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruYayasanController extends Controller
{
    /** Semua guru dari semua unit. */
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q'));

        $items = Guru::query()
            ->with(['assignments.unit', 'user'])
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%{$cari}%")
                ->orWhere('nip_nidn', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")))
            ->orderBy('nama_lengkap')
            ->paginate(25)
            ->withQueryString();

        return view('guru-yayasan.index', ['items' => $items]);
    }

    public function edit(Guru $guru): View
    {
        $guru->load(['user', 'assignments.unit']);

        $unitTersedia = UnitPendidikan::where('is_active', true)
            ->whereNotIn('id', $guru->assignments->pluck('unit_id'))
            ->orderBy('jenjang')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('guru-yayasan.edit', ['guru' => $guru, 'unitTersedia' => $unitTersedia]);
    }

    public function update(GuruIdentitasRequest $request, Guru $guru): RedirectResponse
    {
        DB::transaction(function () use ($request, $guru) {
            $guru->update($request->safe()->only(['nip_nidn', 'nama_lengkap', 'email', 'no_telepon']));

            if ($akun = $guru->user) {
                $akun->name = $guru->nama_lengkap;
                $akun->username = $request->validated('username');
                $akun->email = $guru->email;
                $akun->save();
            }
        });

        return redirect()->route('guru-yayasan.edit', $guru)
            ->with('status', "Identitas {$guru->nama_lengkap} berhasil diperbarui.");
    }

    public function resetPassword(Guru $guru): RedirectResponse
    {
        $akun = $guru->user;
        abort_if(! $akun, 404);

        $password = TemporaryPassword::generate();

        $akun->password = $password;
        $akun->must_change_password = true;
        $akun->save();

        // Keluarkan sesi lama supaya password lama tidak bisa dipakai lagi
        DB::table('sessions')->where('user_id', $akun->id)->delete();

        $units = $guru->assignments()->with('unit')->get()->pluck('unit.nama')->implode(', ');

        return redirect()->route('guru-yayasan.edit', $guru)->with('credentials', [
            'title' => 'Password berhasil direset',
            'name' => $guru->nama_lengkap,
            'unit' => $units !== '' ? $units : '-',
            'username' => $akun->username,
            'password' => $password,
        ]);
    }

    /** Menautkan langsung ke satu unit, untuk kasus yang sudah jelas. Tercatat sebagai permintaan yang disetujui. */
    public function tautkan(Request $request, Guru $guru): RedirectResponse
    {
        $d = $request->validate(
            ['unit_id' => ['required', Rule::exists('unit_pendidikan', 'id')->where('is_active', true)]],
            ['unit_id.required' => 'Pilih unit yang akan ditautkan.', 'unit_id.exists' => 'Unit tidak valid atau nonaktif.'],
        );

        $unit = UnitPendidikan::findOrFail($d['unit_id']);

        $berhasil = DB::transaction(function () use ($guru, $unit) {
            Guru::whereKey($guru->id)->lockForUpdate()->first();

            if (GuruUnit::where('guru_id', $guru->id)->where('unit_id', $unit->id)->exists()) {
                return false;
            }

            GuruUnit::create(['guru_id' => $guru->id, 'unit_id' => $unit->id]);

            $p = new PermintaanPenautan();
            $p->unit_id = $unit->id;
            $p->nama_guru = $guru->nama_lengkap;
            $p->email = $guru->email;
            $p->nip_nidn = $guru->nip_nidn;
            $p->catatan = 'Ditautkan langsung oleh yayasan';
            $p->status = PermintaanPenautan::DISETUJUI;
            $p->langsung = true;
            $p->diajukan_oleh = auth()->id();
            $p->guru_id = $guru->id;
            $p->diputuskan_oleh = auth()->id();
            $p->diputuskan_pada = now();
            $p->save();

            return true;
        });

        if (! $berhasil) {
            return back()->with('error', "{$guru->nama_lengkap} sudah tertaut ke {$unit->nama}.");
        }

        $guru->refreshActiveState();

        return redirect()->route('guru-yayasan.edit', $guru)
            ->with('status', "{$guru->nama_lengkap} ditautkan ke {$unit->nama}.");
    }
}