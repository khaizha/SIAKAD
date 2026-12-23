<?php

use App\Http\Controllers\Admin\AkunPenggunaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DosenController as AdminDosenController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\KurikulumController;
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController as AdminMataKuliahController;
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
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Mahasiswa
    Route::get('/admin/mahasiswa', [AdminMahasiswaController::class, 'index'])
        ->name('admin.mahasiswa.index');

    Route::get('/admin/mahasiswa/create', [AdminMahasiswaController::class, 'create'])
        ->name('admin.mahasiswa.create');

    Route::post('/admin/mahasiswa', [AdminMahasiswaController::class, 'store'])
        ->name('admin.mahasiswa.store');

    Route::get('/admin/mahasiswa/{mahasiswa}/edit', [AdminMahasiswaController::class, 'edit'])
        ->name('admin.mahasiswa.edit');

    Route::put('/admin/mahasiswa/{mahasiswa}', [AdminMahasiswaController::class, 'update'])
        ->name('admin.mahasiswa.update');

    Route::delete('/admin/mahasiswa/{mahasiswa}', [AdminMahasiswaController::class, 'destroy'])
        ->name('admin.mahasiswa.destroy');

    // CRUD Dosen
    Route::get('/admin/dosen', [AdminDosenController::class, 'index'])
        ->name('admin.dosen.index');

    Route::get('/admin/dosen/create', [AdminDosenController::class, 'create'])
        ->name('admin.dosen.create');

    Route::post('/admin/dosen', [AdminDosenController::class, 'store'])
        ->name('admin.dosen.store');

    Route::get('/admin/dosen/{dosen}/edit', [AdminDosenController::class, 'edit'])
        ->name('admin.dosen.edit');

    Route::put('/admin/dosen/{dosen}', [AdminDosenController::class, 'update'])
        ->name('admin.dosen.update');

    Route::delete('/admin/dosen/{dosen}', [AdminDosenController::class, 'destroy'])
        ->name('admin.dosen.destroy');

    // CRUD Mata Kuliah
    Route::get('/admin/mata-kuliah', [AdminMataKuliahController::class, 'index'])
        ->name('admin.mata-kuliah.index');

    Route::get('/admin/mata-kuliah/create', [AdminMataKuliahController::class, 'create'])
        ->name('admin.mata-kuliah.create');

    Route::post('/admin/mata-kuliah', [AdminMataKuliahController::class, 'store'])
        ->name('admin.mata-kuliah.store');

    Route::get('/admin/mata-kuliah/{mataKuliah}/edit', [AdminMataKuliahController::class, 'edit'])
        ->name('admin.mata-kuliah.edit');

    Route::put('/admin/mata-kuliah/{mataKuliah}', [AdminMataKuliahController::class, 'update'])
        ->name('admin.mata-kuliah.update');

    Route::delete('/admin/mata-kuliah/{mataKuliah}', [AdminMataKuliahController::class, 'destroy'])
        ->name('admin.mata-kuliah.destroy');

    // CRUD Kurikulum
    Route::resource('admin/kurikulum', KurikulumController::class)
        ->names('admin.kurikulum');

    // CRUD Kelas
    Route::resource('admin/kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->except(['show'])
        ->names('admin.kelas');

    // CRUD Jadwal Kuliah
    Route::resource('admin/jadwal', AdminJadwalController::class)
        ->parameters(['jadwal' => 'jadwal'])
        ->except(['show'])
        ->names('admin.jadwal');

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
| Modul Dosen
|--------------------------------------------------------------------------
*/

Route::prefix('dosen')
    ->name('dosen.')
    ->middleware([DosenLocalPreview::class, 'role:dosen'])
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

/*
|--------------------------------------------------------------------------
| Modul Mahasiswa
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
