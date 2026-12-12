<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\KurikulumController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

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

// CRUD Data Dosen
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
    
Route::resource('admin/kurikulum', KurikulumController::class)
    ->names('admin.kurikulum');