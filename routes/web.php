<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\KurikulumController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\AkunPenggunaController;

use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\JadwalController;
use App\Http\Controllers\Mahasiswa\KhsController;
use App\Http\Controllers\Mahasiswa\KrsController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Mahasiswa
    Route::get('/admin/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('admin.mahasiswa.index');

    Route::get('/admin/mahasiswa/create', [MahasiswaController::class, 'create'])
        ->name('admin.mahasiswa.create');

    Route::post('/admin/mahasiswa', [MahasiswaController::class, 'store'])
        ->name('admin.mahasiswa.store');

    Route::get('/admin/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])
        ->name('admin.mahasiswa.edit');

    Route::put('/admin/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])
        ->name('admin.mahasiswa.update');

    Route::delete('/admin/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])
        ->name('admin.mahasiswa.destroy');

    // CRUD Dosen
    Route::get('/admin/dosen', [DosenController::class, 'index'])
        ->name('admin.dosen.index');

    Route::get('/admin/dosen/create', [DosenController::class, 'create'])
        ->name('admin.dosen.create');

    Route::post('/admin/dosen', [DosenController::class, 'store'])
        ->name('admin.dosen.store');

    Route::get('/admin/dosen/{dosen}/edit', [DosenController::class, 'edit'])
        ->name('admin.dosen.edit');

    Route::put('/admin/dosen/{dosen}', [DosenController::class, 'update'])
        ->name('admin.dosen.update');

    Route::delete('/admin/dosen/{dosen}', [DosenController::class, 'destroy'])
        ->name('admin.dosen.destroy');

    // CRUD Mata Kuliah
    Route::get('/admin/mata-kuliah', [MataKuliahController::class, 'index'])
        ->name('admin.mata-kuliah.index');

    Route::get('/admin/mata-kuliah/create', [MataKuliahController::class, 'create'])
        ->name('admin.mata-kuliah.create');

    Route::post('/admin/mata-kuliah', [MataKuliahController::class, 'store'])
        ->name('admin.mata-kuliah.store');

    Route::get('/admin/mata-kuliah/{mataKuliah}/edit', [MataKuliahController::class, 'edit'])
        ->name('admin.mata-kuliah.edit');

    Route::put('/admin/mata-kuliah/{mataKuliah}', [MataKuliahController::class, 'update'])
        ->name('admin.mata-kuliah.update');

    Route::delete('/admin/mata-kuliah/{mataKuliah}', [MataKuliahController::class, 'destroy'])
        ->name('admin.mata-kuliah.destroy');

    // CRUD Kurikulum
    Route::resource('admin/kurikulum', KurikulumController::class)
        ->names('admin.kurikulum');

    // CRUD Kelas
    Route::resource('admin/kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->except(['show'])
        ->names('admin.kelas');

    // CRUD Akun Pengguna
    Route::get('/admin/akun-pengguna', [AkunPenggunaController::class, 'index'])
        ->name('admin.akun.index');

    Route::get('/admin/akun-pengguna/create', [AkunPenggunaController::class, 'create'])
        ->name('admin.akun.create');

    Route::post('/admin/akun-pengguna', [AkunPenggunaController::class, 'store'])
        ->name('admin.akun.store');

    Route::get('/admin/akun-pengguna/{user}/edit', [AkunPenggunaController::class, 'edit'])
        ->name('admin.akun.edit');

    Route::put('/admin/akun-pengguna/{user}', [AkunPenggunaController::class, 'update'])
        ->name('admin.akun.update');

    Route::delete('/admin/akun-pengguna/{user}', [AkunPenggunaController::class, 'destroy'])
        ->name('admin.akun.destroy');
});

/*
|--------------------------------------------------------------------------
| Dashboard Dosen
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboards.dosen');
        })->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Fitur Mahasiswa
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        Route::get('/dashboard', MahasiswaDashboardController::class)
            ->name('dashboard');

        // KRS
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

        // Jadwal
        Route::get('/jadwal', JadwalController::class)
            ->name('jadwal.index');

        // Nilai
        Route::get('/nilai', [KhsController::class, 'nilai'])
            ->name('nilai.index');

        // KHS
        Route::get('/khs', [KhsController::class, 'index'])
            ->name('khs.index');
    });
