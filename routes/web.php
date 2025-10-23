<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

// Halaman depan (redirect ke dashboard jika login)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard (bisa diakses setelah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/products', [ProductController::class, 'index'])->name('product');

    // CRUD Kategori
    Route::resource('categories', CategoryController::class);

    // CRUD Produk
    Route::resource('products', ProductController::class);

    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route bawaan Laravel Breeze (auth/login/register/logout)
require __DIR__.'/auth.php';
