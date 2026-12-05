<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');

Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
Route::get('/produk/{product}/edit', [ProductController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{product}', [ProductController::class, 'update'])->name('produk.update');
Route::delete('/produk/{product}', [ProductController::class, 'destroy'])->name('produk.destroy');
Route::post('/produk/{product}/stok', [ProductController::class, 'adjustStock'])->name('produk.stok');

Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
Route::get('/riwayat/{transaction}', [RiwayatController::class, 'show'])->name('riwayat.show');
