<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');
    Route::get('/admin/produk', [AdminProductController::class, 'index'])->name('admin.products');
    Route::post('/admin/produk', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::put('/admin/produk/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/produk/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::get('/admin/pesanan', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::patch('/admin/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');
Route::get('/pesanan/{order}/sukses', [OrderController::class, 'success'])->name('orders.success');
