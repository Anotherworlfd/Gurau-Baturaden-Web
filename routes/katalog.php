<?php

use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tiket-masuk', [HomeController::class, 'tiketMasuk'])->name('tiket-masuk');
Route::get('/paket-wisata', [HomeController::class, 'paketWisata'])->name('paket-wisata');
Route::get('/sewa-tempat', [HomeController::class, 'sewaTempat'])->name('sewa-tempat');
Route::get('/semua-paket', [HomeController::class, 'semuaPaket'])->name('semua-paket');
Route::get('/produk/{product:slug}', [HomeController::class, 'showProduct'])->name('products.show');

Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::middleware('auth')->group(function (): void {
    Route::post('/faq', [FaqController::class, 'store'])->name('faq.store');
    Route::patch('/faq/{faq}', [FaqController::class, 'update'])->name('faq.update');
    Route::delete('/faq/{faq}', [FaqController::class, 'destroy'])->name('faq.destroy');
});
