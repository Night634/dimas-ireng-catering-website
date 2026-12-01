<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Customer
Route::view('/', 'pages.home')->name('home');

// Autentikasi Customer & Admin (Email & Password)
Route::get('/auth', [AuthController::class, 'show'])->name('auth');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Slicing FE dulu sebelum masuk backend admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/orders', 'admin.orders.index')->name('orders');
    Route::view('/menus', 'admin.menus.index')->name('menus');
});