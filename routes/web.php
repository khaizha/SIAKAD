
<?php

use App\Http\Controllers\Dosen\DashboardController;
use App\Http\Controllers\Dosen\JadwalMengajarController;
use App\Http\Controllers\Dosen\MahasiswaBimbinganController;
use App\Http\Controllers\Dosen\MahasiswaController;
use App\Http\Controllers\Dosen\MataKuliahController;
use App\Http\Middleware\DosenLocalPreview;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Modul Dosen
Route::prefix('dosen')->name('dosen.')->middleware(DosenLocalPreview::class)->group(function () {

    // Dashboard Dosen
    Route::get('/dashboard', [DashboardController::class, 'index'])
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
