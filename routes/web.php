<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index', [
            'totalBarang' => Barang::count(),
            'totalTransaksi' => Transaksi::count(),
            'totalPenjualan' => Transaksi::sum('total_harga'),
        ]);
    })->name('dashboard');

    Route::resource('/master-barang', BarangController::class)->names('barangs');
    Route::resource('/transaksi-penjualan', TransaksiController::class)->names('transaksis');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
