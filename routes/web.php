<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Semua route yang membutuhkan login
Route::middleware(['auth'])->group(function () {

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // **Custom route Statistik HARUS di atas resource**
    Route::get('/kegiatan/statistik', [KegiatanController::class, 'statistik'])
        ->name('kegiatan.statistik');

    // Laporan & PDF
    Route::get('/laporan/kegiatan', [KegiatanController::class, 'laporan'])
        ->name('kegiatan.laporan');
    Route::get('/laporan/kegiatan/pdf', [KegiatanController::class, 'exportPdf'])
        ->name('kegiatan.laporan.pdf');

    // CRUD Kegiatan
    Route::resource('kegiatan', KegiatanController::class);
});

require __DIR__.'/auth.php';
