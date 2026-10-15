<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminUnitRequest;
use App\Models\UnitPendidikan;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminUnitController extends Controller
{
    public function index(): View
    {
        $admins = User::where('role', User::ROLE_ADMIN_UNIT)
            ->with('unit')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('admin-unit.index', ['admins' => $admins]);
    }

    public function create(): View
    {
        $units = UnitPendidikan::aktif()->orderBy('jenjang')->orderBy('nama')->get();

        return view('admin-unit.create', [
            'units' => $units,
            'takenUnitIds' => $this->takenUnitIds(),
        ]);
    }

    public function store(AdminUnitRequest $request): RedirectResponse
    {
        $password = TemporaryPassword::generate();

        $admin = new User($request->safe()->only(['name', 'username', 'email']));
        $admin->password = $password;
        $admin->role = User::ROLE_ADMIN_UNIT;
        $admin->unit_id = $request->validated('unit_id');
        $admin->must_change_password = true;
        $admin->is_active = true;
        $admin->save();

        return redirect()->route('admin-unit.index')->with('credentials', [
            'title' => 'Akun berhasil dibuat',
            'name' => $admin->name,
            'unit' => $admin->unit->nama,
            'username' => $admin->username,
            'password' => $password,
        ]);
    }

    public function edit(User $admin): View
    {
        $units = UnitPendidikan::where(
            fn ($q) => $q->where('is_active', true)->orWhere('id', $admin->unit_id)
        )->orderBy('jenjang')->orderBy('nama')->get();

        return view('admin-unit.edit', [
            'admin' => $admin,
            'units' => $units,
            'takenUnitIds' => $this->takenUnitIds($admin),
        ]);
    }

    public function update(AdminUnitRequest $request, User $admin): RedirectResponse
    {
        $admin->fill($request->safe()->only(['name', 'username', 'email']));
        $admin->unit_id = $request->validated('unit_id');
        $admin->save();

        return redirect()->route('admin-unit.index')
            ->with('status', "Akun {$admin->name} berhasil diperbarui.");
    }

    public function toggle(User $admin): RedirectResponse
    {
        // Mengaktifkan kembali: unitnya tidak boleh sudah punya Admin Unit aktif lain
        if (! $admin->is_active && in_array($admin->unit_id, $this->takenUnitIds($admin))) {
            return redirect()->route('admin-unit.index')->with('error',
                "Unit {$admin->unit?->nama} sudah memiliki Admin Unit aktif. Nonaktifkan admin tersebut atau pindahkan akun ini ke unit lain dulu.");
        }

        $admin->is_active = ! $admin->is_active;
        $admin->save();

        $aksi = $admin->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin-unit.index')
            ->with('status', "Akun {$admin->name} {$aksi}.");
    }

    public function resetPassword(User $admin): RedirectResponse
    {
        $password = TemporaryPassword::generate();

        $admin->password = $password;
        $admin->must_change_password = true;
        $admin->save();

        // Keluarkan sesi lama supaya password lama tidak bisa dipakai lagi
        DB::table('sessions')->where('user_id', $admin->id)->delete();

        return redirect()->route('admin-unit.index')->with('credentials', [
            'title' => 'Password berhasil direset',
            'name' => $admin->name,
            'unit' => $admin->unit?->nama ?? '-',
            'username' => $admin->username,
            'password' => $password,
        ]);
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        if ($request->input('konfirmasi') !== $admin->username) {
            return redirect()->route('admin-unit.index')
                ->with('error', 'Konfirmasi username tidak cocok. Akun tidak dihapus.');
        }

        try {
            DB::transaction(function () use ($admin) {
                $admin->delete();
                DB::table('sessions')->where('user_id', $admin->id)->delete();
            });
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: akun masih dirujuk data lain
            if ((string) $e->getCode() === '23000') {
                return redirect()->route('admin-unit.index')->with('error',
                    "Akun {$admin->name} sudah memiliki riwayat data dan tidak bisa dihapus. Nonaktifkan saja.");
            }

            throw $e;
        }

        return redirect()->route('admin-unit.index')
            ->with('status', "Akun {$admin->name} dihapus permanen.");
    }

    /** Id unit yang sudah punya Admin Unit aktif (di luar $kecuali). */
    private function takenUnitIds(?User $kecuali = null): array
    {
        return User::where('role', User::ROLE_ADMIN_UNIT)
            ->where('is_active', true)
            ->whereNotNull('unit_id')
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali->id))
            ->pluck('unit_id')
            ->all();
    }
}