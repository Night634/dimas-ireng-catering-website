<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Customer (Tanpa Login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/reviews', [HomeController::class, 'storeReview'])->name('reviews.store');

// Autentikasi Khusus Admin
Route::get('/admin/login', [AuthController::class, 'show'])->name('auth');
Route::post('/admin/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Slicing FE dulu sebelum pasang middleware admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/orders', 'admin.orders.index')->name('orders');
    Route::view('/menus', 'admin.menus.index')->name('menus');
});