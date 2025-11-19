<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;

Route::prefix('v1')->group(function () {

    // ===== PRODUCT CRUD =====
    Route::get('/products', [ProductController::class, 'index']);       // Get semua produk
    Route::post('/products', [ProductController::class, 'store']);      // Tambah produk
    Route::get('/products/{id}', [ProductController::class, 'show']);   // Detail produk
    Route::put('/products/{id}', [ProductController::class, 'update']); // Update produk
    Route::delete('/products/{id}', [ProductController::class, 'destroy']); // Hapus produk

    // ===== TRANSACTIONS =====
    Route::post('/transactions', [TransactionController::class, 'store']);  // Buat transaksi
    Route::get('/transactions', [TransactionController::class, 'index']);   // Get semua transaksi (opsional)
    Route::get('/transactions/{id}', [TransactionController::class, 'show']); // Detail transaksi
});
