<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\JadwalMengajarController;
use App\Http\Controllers\Dosen\MahasiswaBimbinganController;
use App\Http\Controllers\Dosen\MahasiswaController;
use App\Http\Controllers\Dosen\MataKuliahController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\JadwalController;
use App\Http\Controllers\Mahasiswa\KhsController;
use App\Http\Controllers\Mahasiswa\KrsController;
use App\Http\Middleware\DosenLocalPreview;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Modul Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.admin'))
            ->name('dashboard');
    });

// Modul Dosen
Route::prefix('dosen')
    ->name('dosen.')
    ->middleware(['auth', DosenLocalPreview::class, 'role:dosen'])
    ->group(function () {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/jadwal', [JadwalMengajarController::class, 'index'])
            ->name('jadwal.index');

        Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])
            ->name('mata-kuliah.index');

        Route::get('/mata-kuliah/{kodeMk}', [MataKuliahController::class, 'show'])
            ->name('mata-kuliah.show');

        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
            ->name('mahasiswa.index');

        Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show'])
            ->name('mahasiswa.show');

        Route::get('/mahasiswa-bimbingan', [MahasiswaBimbinganController::class, 'index'])
            ->name('mahasiswa-bimbingan.index');

        Route::get('/mahasiswa-bimbingan/{nim}', [MahasiswaBimbinganController::class, 'show'])
            ->name('mahasiswa-bimbingan.show');
    });

// Modul Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', MahasiswaDashboardController::class)
            ->name('dashboard');

        Route::get('/krs', [KrsController::class, 'index'])
            ->name('krs.index');

        Route::post('/krs/items', [KrsController::class, 'storeItem'])
            ->name('krs.items.store');

        Route::delete('/krs/items/{detail}', [KrsController::class, 'destroyItem'])
            ->name('krs.items.destroy');

        Route::post('/krs/submit', [KrsController::class, 'submit'])
            ->name('krs.submit');

        Route::post('/krs/cancel', [KrsController::class, 'cancel'])
            ->name('krs.cancel');

        Route::get('/jadwal', JadwalController::class)
            ->name('jadwal.index');

        Route::get('/nilai', [KhsController::class, 'nilai'])
            ->name('nilai.index');

        Route::get('/khs', [KhsController::class, 'index'])
            ->name('khs.index');
    });