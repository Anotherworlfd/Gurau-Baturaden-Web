<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'customer'])->group(function (): void {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/pilih-semua', [CartController::class, 'toggleAll'])->name('cart.toggle-all');
    Route::patch('/keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/keranjang/checkout', [OrderController::class, 'createFromCart'])->name('cart.checkout');

    Route::get('/pesan/{product:slug}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::patch('/pesanan/{order}/metode', [OrderController::class, 'switchPaymentMethod'])->name('orders.switch-method');
    Route::post('/pesanan/{order}/bukti', [OrderController::class, 'uploadProof'])->name('orders.upload-proof');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/tiket', [OrderController::class, 'ticket'])->name('orders.ticket');
});