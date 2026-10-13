<?php

use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {

    // Boleh dibuka walau password masih sementara (E24)
    Route::get('/ganti-password', [PasswordChangeController::class, 'edit'])->name('password.force');
    Route::put('/ganti-password', [PasswordChangeController::class, 'update'])->name('password.force.update');

    // Semua halaman di bawah ini baru bisa dibuka setelah password diganti
    Route::middleware(EnsurePasswordChanged::class)->group(function () {

        Route::get('/dashboard', function () {
            $view = match (auth()->user()->role) {
                'SUPER_ADMIN' => 'dashboard.super-admin',
                'ADMIN_UNIT' => 'dashboard.admin-unit',
                default => 'dashboard.guru',
            };

            return view($view);
        })->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';