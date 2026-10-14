<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminUnitRequest;
use App\Models\UnitPendidikan;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Http\RedirectResponse;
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

        return view('admin-unit.create', ['units' => $units]);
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

        return view('admin-unit.edit', ['admin' => $admin, 'units' => $units]);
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
}