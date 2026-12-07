<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route khusus tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('proses_login');
});

// Route yang diproteksi middleware 'auth' (hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('portofolio.index');
    });
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


Route::get('/', function () {
    return view('portofolio.index');
})->name('home');