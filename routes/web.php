<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Route Login & Register (Menampilkan Halaman Form Login/Register)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Route Pembeli
Route::get('/pembeli/dashboard', [OrderController::class, 'dashboard'])->name('pembeli.dashboard');

Route::get('/pembeli/buat-pesanan', function () {
    return view('pembeli.buat-pesanan');
})->name('pembeli.buat-pesanan');

Route::post('/pembeli/buat-pesanan', [OrderController::class, 'store'])->name('pembeli.pesanan.store');

Route::get('/pembeli/riwayat', [OrderController::class, 'riwayat'])->name('pembeli.riwayat');
Route::get('/pembeli/pembayaran', [OrderController::class, 'pembayaran'])->name('pembeli.pembayaran');

// Route Jastiper (Dashboard & Aksi Terima/Tolak Pesanan)
Route::get('/jastiper/dashboard', [OrderController::class, 'jastiperDashboard'])->name('jastiper.dashboard');
Route::post('/jastiper/pesanan/{id}/update', [OrderController::class, 'updateStatus'])->name('jastiper.pesanan.update');