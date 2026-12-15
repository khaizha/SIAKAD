<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\JadwalController;
use App\Http\Controllers\Mahasiswa\KhsController;
use App\Http\Controllers\Mahasiswa\KrsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.admin'))->name('dashboard');
    });

Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('dashboards.dosen'))->name('dashboard');
    });

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/krs/items', [KrsController::class, 'storeItem'])->name('krs.items.store');
        Route::delete('/krs/items/{detail}', [KrsController::class, 'destroyItem'])->name('krs.items.destroy');
        Route::post('/krs/submit', [KrsController::class, 'submit'])->name('krs.submit');
        Route::post('/krs/cancel', [KrsController::class, 'cancel'])->name('krs.cancel');
        Route::get('/jadwal', JadwalController::class)->name('jadwal.index');
        Route::get('/nilai', [KhsController::class, 'nilai'])->name('nilai.index');
        Route::get('/khs', [KhsController::class, 'index'])->name('khs.index');
    });
