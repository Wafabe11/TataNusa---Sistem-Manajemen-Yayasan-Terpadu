<?php

use App\Http\Controllers\AdminUnitController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\UnitPendidikanController;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUnitWritable;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenugasanMengajarController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JadwalKhususController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\JadwalSayaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruYayasanController;
use App\Http\Controllers\PenautanGuruController;
use App\Http\Controllers\PermintaanPenautanController;

// {admin} hanya cocok dengan akun Admin Unit. Id akun lain menghasilkan 404.
Route::bind('admin', fn (string $value) => User::where('role', User::ROLE_ADMIN_UNIT)->findOrFail($value));

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {

    // Boleh dibuka walau password masih sementara (E24)
    Route::get('/ganti-password', [PasswordChangeController::class, 'edit'])->name('password.force');
    Route::put('/ganti-password', [PasswordChangeController::class, 'update'])->name('password.force.update');

    // Semua halaman di bawah ini baru bisa dibuka setelah password diganti
    Route::middleware(EnsurePasswordChanged::class)->group(function () {

        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Khusus Super Admin
        Route::middleware(EnsureRole::class . ':SUPER_ADMIN')->group(function () {
            Route::resource('unit-pendidikan', UnitPendidikanController::class)
                ->parameters(['unit-pendidikan' => 'unit'])
                ->except(['show', 'destroy']);
            Route::patch('unit-pendidikan/{unit}/status', [UnitPendidikanController::class, 'toggle'])
                ->name('unit-pendidikan.toggle');

            Route::resource('admin-unit', AdminUnitController::class)
                ->parameters(['admin-unit' => 'admin'])
                ->except(['show']);
            Route::patch('admin-unit/{admin}/status', [AdminUnitController::class, 'toggle'])
                ->name('admin-unit.toggle');
            Route::post('admin-unit/{admin}/reset-password', [AdminUnitController::class, 'resetPassword'])
                ->name('admin-unit.reset');
            
            Route::get('guru-yayasan', [GuruYayasanController::class, 'index'])
                ->name('guru-yayasan.index');
            Route::get('guru-yayasan/{guru}/ubah', [GuruYayasanController::class, 'edit'])
                ->whereNumber('guru')->name('guru-yayasan.edit');
            Route::put('guru-yayasan/{guru}', [GuruYayasanController::class, 'update'])
                ->whereNumber('guru')->name('guru-yayasan.update');
            Route::post('guru-yayasan/{guru}/reset-password', [GuruYayasanController::class, 'resetPassword'])
                ->whereNumber('guru')->name('guru-yayasan.reset');
            Route::post('guru-yayasan/{guru}/tautkan', [GuruYayasanController::class, 'tautkan'])
                ->whereNumber('guru')->name('guru-yayasan.tautkan');

            Route::get('permintaan-penautan', [PermintaanPenautanController::class, 'index'])
                ->name('permintaan-penautan.index');
            Route::get('permintaan-penautan/{permintaan}', [PermintaanPenautanController::class, 'show'])
                ->whereNumber('permintaan')->name('permintaan-penautan.show');
            Route::post('permintaan-penautan/{permintaan}/setujui', [PermintaanPenautanController::class, 'setujui'])
                ->whereNumber('permintaan')->name('permintaan-penautan.setujui');
            Route::post('permintaan-penautan/{permintaan}/tolak', [PermintaanPenautanController::class, 'tolak'])
                ->whereNumber('permintaan')->name('permintaan-penautan.tolak');
        });

        //Khusus Guru
        Route::middleware(EnsureRole::class . ':GURU')->group(function () {
            Route::get('jadwal-saya', [JadwalSayaController::class, 'index'])->name('jadwal-saya.index');
        });


        // Khusus Admin Unit (mode hanya lihat otomatis berlaku jika unitnya nonaktif)
        Route::middleware([EnsureRole::class . ':ADMIN_UNIT', EnsureUnitWritable::class])->group(function () {
            Route::resource('guru', GuruController::class)
                ->parameters(['guru' => 'guru'])
                ->except(['show']);
            Route::patch('guru/{guru}/status', [GuruController::class, 'toggle'])
                ->name('guru.toggle');
            Route::post('guru/{guru}/reset-password', [GuruController::class, 'resetPassword'])
                ->name('guru.reset');

            Route::resource('tahun-ajaran', TahunAjaranController::class)
                ->parameters(['tahun-ajaran' => 'tahunAjaran'])
                ->except(['show']);
            Route::patch('tahun-ajaran/{tahunAjaran}/status', [TahunAjaranController::class, 'status'])
                ->name('tahun-ajaran.status');

            Route::resource('ruang', RuangController::class)
                ->parameters(['ruang' => 'ruang'])
                ->except(['show']);
            Route::patch('ruang/{ruang}/status', [RuangController::class, 'status'])
                ->name('ruang.status');

            Route::resource('mata-pelajaran', MataPelajaranController::class)
                ->parameters(['mata-pelajaran' => 'mataPelajaran'])
                ->except(['show']);
            Route::patch('mata-pelajaran/{mataPelajaran}/status', [MataPelajaranController::class, 'status'])
                ->name('mata-pelajaran.status');

            Route::resource('siswa', SiswaController::class)
                ->parameters(['siswa' => 'siswa'])
                ->except(['show']);
            Route::patch('siswa/{siswa}/status', [SiswaController::class, 'status'])
                ->name('siswa.status');

            Route::post('kelas/salin', [KelasController::class, 'salin'])
                ->name('kelas.salin');    
            Route::resource('kelas', KelasController::class)
                ->parameters(['kelas' => 'kelas'])
                ->except(['show']);
            Route::patch('kelas/{kelas}/status', [KelasController::class, 'status'])
                ->name('kelas.status');
            Route::get('kelas/{kelas}/anggota', [KelasController::class, 'anggota'])
                ->name('kelas.anggota');
            Route::post('kelas/{kelas}/anggota', [KelasController::class, 'tambahAnggota'])
                ->name('kelas.anggota.store');
            Route::patch('kelas/{kelas}/anggota/{keanggotaan}/akhiri', [KelasController::class, 'akhiriAnggota'])
                ->whereNumber('keanggotaan')->name('kelas.anggota.akhiri');
            Route::delete('kelas/{kelas}/anggota/{keanggotaan}', [KelasController::class, 'batalkanAnggota'])
                ->whereNumber('keanggotaan')->name('kelas.anggota.batal');            
            Route::resource('penugasan-mengajar', PenugasanMengajarController::class)
                ->parameters(['penugasan-mengajar' => 'penugasan'])
                ->only(['index', 'create', 'store', 'destroy']);
            Route::patch('penugasan-mengajar/{penugasan}/status', [PenugasanMengajarController::class, 'status'])
                ->name('penugasan-mengajar.status');     
            Route::get('jadwal/tabel', [JadwalController::class, 'tabel'])
                ->name('jadwal.tabel');       
            Route::resource('jadwal', JadwalController::class)
                ->except(['show']);
            Route::resource('jadwal-khusus', JadwalKhususController::class)
                ->parameters(['jadwal-khusus' => 'khusus'])
                ->except(['show']);
            Route::resource('periode', PeriodeController::class)
                ->parameters(['periode' => 'periode'])
                ->except(['show', 'destroy']);
            Route::patch('periode/{periode}/batalkan', [PeriodeController::class, 'batalkan'])
                ->name('periode.batalkan');
            
            Route::get('penautan-guru', [PenautanGuruController::class, 'index'])
                ->name('penautan-guru.index');
            Route::get('penautan-guru/create', [PenautanGuruController::class, 'create'])
                ->name('penautan-guru.create');
            Route::post('penautan-guru', [PenautanGuruController::class, 'store'])
                ->name('penautan-guru.store');
            Route::patch('penautan-guru/{permintaan}/batalkan', [PenautanGuruController::class, 'batalkan'])
                ->whereNumber('permintaan')->name('penautan-guru.batalkan');
        });
    });
});

require __DIR__.'/auth.php';