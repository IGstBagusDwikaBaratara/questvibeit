<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendalaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
// Dashboard: satu halaman per jenis. /dashboard langsung ke Aktivitas.
    Route::redirect('/dashboard', '/dashboard/aktivitas')->name('dashboard');
    Route::get('/dashboard/aktivitas', [DashboardController::class, 'aktivitas'])->name('dashboard.aktivitas');
    Route::get('/dashboard/kendala', [DashboardController::class, 'kendala'])->name('dashboard.kendala');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/selamat-datang', [AuthController::class, 'memuat'])->name('memuat');

    Route::view('/petunjuk', 'petunjuk')->name('petunjuk');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi');
    Route::get('/notifikasi/jumlah', [NotificationController::class, 'jumlah'])->name('notifikasi.jumlah');

    // ----- Data Aktivitas -----
    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');
    Route::get('/aktivitas/baru', [AktivitasController::class, 'create'])->name('aktivitas.create');
    Route::post('/aktivitas', [AktivitasController::class, 'store'])->name('aktivitas.store');
    Route::get('/aktivitas/{aktivitas}/ubah', [AktivitasController::class, 'edit'])->name('aktivitas.edit');
    Route::put('/aktivitas/{aktivitas}', [AktivitasController::class, 'update'])->name('aktivitas.update');
    Route::patch('/aktivitas/{aktivitas}/status', [AktivitasController::class, 'status'])->name('aktivitas.status');
    Route::delete('/aktivitas/{aktivitas}', [AktivitasController::class, 'destroy'])->name('aktivitas.destroy');

    // ----- Data Kendala -----
    Route::get('/kendala', [KendalaController::class, 'index'])->name('kendala.index');
    Route::get('/kendala/baru', [KendalaController::class, 'create'])->name('kendala.create');
    Route::post('/kendala', [KendalaController::class, 'store'])->name('kendala.store');
    Route::get('/kendala/{kendala}/ubah', [KendalaController::class, 'edit'])->name('kendala.edit');
    Route::put('/kendala/{kendala}', [KendalaController::class, 'update'])->name('kendala.update');
    Route::patch('/kendala/{kendala}/status', [KendalaController::class, 'status'])->name('kendala.status');
    Route::delete('/kendala/{kendala}', [KendalaController::class, 'destroy'])->name('kendala.destroy');

     // ----- Laporan: satu halaman per jenis, dengan saklar Data Aktivitas | Data Kendala -----
    // /laporan langsung diarahkan ke laporan aktivitas (nama route dipertahankan untuk menu samping)
    Route::redirect('/laporan', '/laporan/aktivitas')->name('laporan.index');

    Route::get('/laporan/aktivitas', [LaporanController::class, 'aktivitas'])->name('laporan.aktivitas');
    Route::get('/laporan/aktivitas/pdf', [LaporanController::class, 'pdfAktivitas'])->name('laporan.aktivitas.pdf');
    Route::get('/laporan/aktivitas/excel', [LaporanController::class, 'excelAktivitas'])->name('laporan.aktivitas.excel');
    Route::get('/laporan/kendala', [LaporanController::class, 'kendala'])->name('laporan.kendala');
    Route::get('/laporan/kendala/pdf', [LaporanController::class, 'pdfKendala'])->name('laporan.kendala.pdf');
    Route::get('/laporan/kendala/excel', [LaporanController::class, 'excelKendala'])->name('laporan.kendala.excel');

    // ----- Kelola Akun (khusus admin) -----
    // can:kelola-akun = hanya akun yang lolos izin di AppServiceProvider. Selain itu mendapat halaman 403.
    Route::middleware('can:kelola-akun')->group(function () {
        Route::get('/kelola-akun', [AkunController::class, 'index'])->name('akun.index');
        Route::get('/kelola-akun/{user}/edit', [AkunController::class, 'edit'])->name('akun.edit');
        Route::put('/kelola-akun/{user}', [AkunController::class, 'update'])->name('akun.update');
        Route::patch('/kelola-akun/{user}/peran', [AkunController::class, 'ubahPeran'])->name('akun.peran');
        Route::delete('/kelola-akun/{user}', [AkunController::class, 'destroy'])->name('akun.destroy');
    });
});