
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dosen\DashboardController;


// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Modul Dosen
Route::prefix('dosen')->name('dosen.')->group(function () {

    // Dashboard Dosen
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});
