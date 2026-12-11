<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Tamu (tanpa login)
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/data-guru', [PublicController::class, 'dataGuru'])->name('guru.index');
Route::get('/detail-guru/{guru}', [PublicController::class, 'detailGuru'])->name('guru.show');
Route::get('/tentang', [PublicController::class, 'profil'])->name('tentang');

// Admin (harus login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::put('/beranda', [AdminController::class, 'updateBeranda'])->name('beranda.update');
    Route::put('/profil', [AdminController::class, 'updateProfil'])->name('profil.update');

    Route::post('/guru', [AdminController::class, 'storeGuru'])->name('guru.store');
    Route::put('/guru/{guru}', [AdminController::class, 'updateGuru'])->name('guru.update');
    Route::delete('/guru/{guru}', [AdminController::class, 'destroyGuru'])->name('guru.destroy');
});

require __DIR__.'/auth.php';