<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleAuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);

    // Login menggunakan Google
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->name('login.google');
    // Callback dari Google
    Route::get('/auth/google/callback',
        [GoogleAuthController::class, 'callback'])->name('google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/akun', [AkunController::class, 'index'])
        ->name('akun');

    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
});
