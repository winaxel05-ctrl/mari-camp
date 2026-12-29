<?php

use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminUlasanController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\AdminPelangganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminPemesananController;
use App\Http\Controllers\AdminPembayaranController;

// HALAMAN UTAMA
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// LOGIN DAN REGISTRASI
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // HALAMAN ADMIN
    Route::prefix('admin')->name('admin.')->group(function () {

    // LAPORAN TRANSAKSI
Route::get('/laporan', [AdminLaporanController::class, 'index'])
    ->name('laporan.index');
    
    // RATING DAN ULASAN ADMIN
Route::get('/ulasan', [AdminUlasanController::class, 'index'])
    ->name('ulasan.index');

Route::patch('/ulasan/{ulasan}/balas', [AdminUlasanController::class, 'balas'])
    ->name('ulasan.balas');

    // DATA PELANGGAN
        Route::get('/pelanggan', [AdminPelangganController::class, 'index'])
            ->name('pelanggan.index');

// DETAIL PELANGGAN
        Route::get('/pelanggan/{pelanggan}', [AdminPelangganController::class, 'show'])
            ->name('pelanggan.show');

        // DASHBOARD ADMIN
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // MANAJEMEN DATA PRODUK
        Route::resource('produk', AdminProdukController::class);

        // MANAJEMEN PEMESANAN
        Route::get('/pemesanan', [AdminPemesananController::class, 'index'])
            ->name('pemesanan.index');

        Route::get('/pemesanan/{pemesanan}', [AdminPemesananController::class, 'show'])
            ->name('pemesanan.show');

        Route::patch('/pemesanan/{pemesanan}/status', [AdminPemesananController::class, 'updateStatus'])
            ->name('pemesanan.status');

        // MANAJEMEN PEMBAYARAN
        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::get('/pembayaran/{pembayaran}', [AdminPembayaranController::class, 'show'])
            ->name('pembayaran.show');

        Route::get('/pembayaran/{pembayaran}/bukti', [AdminPembayaranController::class, 'bukti'])
            ->name('pembayaran.bukti');

        Route::patch('/pembayaran/{pembayaran}/verifikasi', [AdminPembayaranController::class, 'verifikasi'])
            ->name('pembayaran.verifikasi');

    });
// RATING DAN ULASAN PELANGGAN
Route::post('/ulasan', [UlasanController::class, 'store'])
    ->name('ulasan.store');

    // DASHBOARD PELANGGAN
    Route::get('/pelanggan/dashboard', [PelangganController::class, 'dashboard'])
        ->name('pelanggan.dashboard');

    // KERANJANG PELANGGAN
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang/{id}', [KeranjangController::class, 'store'])
        ->name('keranjang.store');

    Route::patch('/keranjang/{id}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])
        ->name('keranjang.destroy');

    // CHECKOUT DAN PEMESANAN
    Route::get('/checkout', [PemesananController::class, 'checkout'])
        ->name('checkout.index');

    Route::post('/checkout', [PemesananController::class, 'store'])
        ->name('checkout.store');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
