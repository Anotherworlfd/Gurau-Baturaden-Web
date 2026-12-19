<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/pemesanan', [DashboardController::class, 'orders'])->name('orders');
        Route::get('/pembayaran', [DashboardController::class, 'payments'])->name('payments');
        Route::get('/pembayaran/{order}/verifikasi', [DashboardController::class, 'showVerification'])->name('payments.verify');
        Route::post('/pembayaran/{order}/setujui', [DashboardController::class, 'approvePayment'])->name('payments.approve');
        Route::post('/pembayaran/{order}/tolak', [DashboardController::class, 'rejectPayment'])->name('payments.reject');
        Route::post('/pembayaran/{order}/batalkan', [DashboardController::class, 'cancelOrder'])->name('payments.cancel');
        Route::get('/produk', [DashboardController::class, 'products'])->name('products');
        Route::post('/produk', [DashboardController::class, 'storeProduct'])->name('products.store');
        Route::patch('/produk/{product:slug}', [DashboardController::class, 'updateProduct'])->name('products.update');
        Route::patch('/produk/{product:slug}/ketersediaan', [DashboardController::class, 'toggleAvailability'])->name('products.toggle-availability');
        Route::delete('/produk/{product:slug}', [DashboardController::class, 'destroyProduct'])->name('products.destroy');
    });
