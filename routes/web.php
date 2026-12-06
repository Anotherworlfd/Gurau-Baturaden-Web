<?php

use Illuminate\Support\Facades\Route;

$belumTersedia = fn () => response('Halaman ini berada pada branch fitur anggota lain yang belum digabung.', 200);

if (file_exists(__DIR__.'/katalog.php')) {
    require __DIR__.'/katalog.php';
} else {
    Route::get('/', $belumTersedia)->name('home');
    Route::get('/tiket-masuk', $belumTersedia)->name('tiket-masuk');
    Route::get('/paket-wisata', $belumTersedia)->name('paket-wisata');
    Route::get('/sewa-tempat', $belumTersedia)->name('sewa-tempat');
    Route::get('/semua-paket', $belumTersedia)->name('semua-paket');
    Route::get('/produk/{product}', $belumTersedia)->name('products.show');
    Route::get('/ulasan', $belumTersedia)->name('reviews.index');
    Route::post('/ulasan', $belumTersedia)->name('reviews.store');
    Route::patch('/ulasan/{review}', $belumTersedia)->name('reviews.update');
    Route::delete('/ulasan/{review}', $belumTersedia)->name('reviews.destroy');
}

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
} else {
    Route::get('/selamat-datang', $belumTersedia)->name('welcome');
    Route::get('/masuk', $belumTersedia)->name('login');
    Route::post('/masuk', $belumTersedia)->name('login.attempt');
    Route::get('/daftar', $belumTersedia)->name('register');
    Route::post('/daftar', $belumTersedia)->name('register.store');
    Route::get('/lupa-password', $belumTersedia)->name('password.request');
    Route::post('/lupa-password', $belumTersedia)->name('password.email');
    Route::post('/keluar', $belumTersedia)->name('logout');
    Route::get('/profil', $belumTersedia)->name('profile.index');
    Route::patch('/profil', $belumTersedia)->name('profile.update');
    Route::delete('/profil', $belumTersedia)->name('profile.destroy');
}

if (file_exists(__DIR__.'/transaksi.php')) {
    require __DIR__.'/transaksi.php';
} else {
    Route::get('/keranjang', $belumTersedia)->name('cart.index');
    Route::post('/keranjang', $belumTersedia)->name('cart.store');
    Route::patch('/keranjang/pilih-semua', $belumTersedia)->name('cart.toggle-all');
    Route::patch('/keranjang/{cartItem}', $belumTersedia)->name('cart.update');
    Route::delete('/keranjang/{cartItem}', $belumTersedia)->name('cart.destroy');
    Route::get('/keranjang/checkout', $belumTersedia)->name('cart.checkout');
    Route::get('/pesan/{product}', $belumTersedia)->name('orders.create');
    Route::post('/pesanan', $belumTersedia)->name('orders.store');
    Route::get('/pesanan', $belumTersedia)->name('orders.index');
    Route::get('/pesanan/{order}', $belumTersedia)->name('orders.show');
    Route::get('/pesanan/{order}/bayar', $belumTersedia)->name('orders.pay');
    Route::patch('/pesanan/{order}/metode', $belumTersedia)->name('orders.switch-method');
    Route::post('/pesanan/{order}/bukti', $belumTersedia)->name('orders.upload-proof');
    Route::get('/pesanan/{order}/tiket', $belumTersedia)->name('orders.ticket');
}

if (file_exists(__DIR__.'/admin.php')) {
    require __DIR__.'/admin.php';
} else {
    Route::get('/admin', $belumTersedia)->name('admin.dashboard');
    Route::get('/admin/pemesanan', $belumTersedia)->name('admin.orders');
    Route::get('/admin/pembayaran', $belumTersedia)->name('admin.payments');
    Route::get('/admin/pembayaran/{order}/verifikasi', $belumTersedia)->name('admin.payments.verify');
    Route::post('/admin/pembayaran/{order}/setujui', $belumTersedia)->name('admin.payments.approve');
    Route::post('/admin/pembayaran/{order}/tolak', $belumTersedia)->name('admin.payments.reject');
    Route::post('/admin/pembayaran/{order}/batalkan', $belumTersedia)->name('admin.payments.cancel');
    Route::get('/admin/pembayaran/export-csv', $belumTersedia)->name('admin.payments.export');
    Route::get('/admin/produk', $belumTersedia)->name('admin.products');
    Route::post('/admin/produk', $belumTersedia)->name('admin.products.store');
    Route::patch('/admin/produk/{product}', $belumTersedia)->name('admin.products.update');
    Route::delete('/admin/produk/{product}', $belumTersedia)->name('admin.products.destroy');
}
