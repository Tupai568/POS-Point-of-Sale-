<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerimaanBarangController;
use App\Http\Controllers\PengeluaranBarangController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [LoginController::class, 'handleLogin'])->name('loginPos');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/users/resetPassword', [UserController::class, 'resetPassword'])->name('resetPassword');
    Route::resource('users', UserController::class);

    Route::prefix('get-data')
        ->as('get-data.')
        ->group(function () {
            Route::get('/produk', [ProductController::class, 'getData'])->name('produk');
            Route::get('cek-stok-produk', [ProductController::class, 'cekStok'])->name('cek-stok');
            Route::get('cek-harga-produk', [ProductController::class, 'cekHarga'])->name('cek-harga');
        });

    Route::prefix('master-data') // Semua route di dalam group ini akan diawali dengan URL '/master-data'
        ->as('master-data.') // Semua route di dalam group ini akan diawali dengan nama 'master-data.'
        ->group(function () {
            // Mulai group utama

            Route::resource('product', ProductController::class);
            Route::resource('kategori', KategoriController::class);
        });

    Route::resource('penerimaan-barang', PenerimaanBarangController::class);
    Route::resource('pengeluaran-barang', PengeluaranBarangController::class);

    Route::prefix('laporan')
        ->as('laporan.')
        ->group(function () {
            Route::prefix('penerimaan-barang')
                ->as('penerimaan-barang.')
                ->controller(PenerimaanBarangController::class)
                ->group(function () {
                    Route::get('/laporan', 'laporan')->name('laporan');
                    Route::get('/laporan/{nomor_penerimaan}/detail', 'detailLaporan')->name('detail-laporan');
                });

            Route::prefix('pengeluaran-barang')
                ->as('pengeluaran-barang.')
                ->controller(PengeluaranBarangController::class)
                ->group(function () {
                    Route::get('/laporan', 'laporan')->name('laporan');
                    Route::get('/laporan/{nomor_pengeluaran}/detail', 'detailLaporan')->name('detail-laporan');
                    // web.php
                    Route::get('/laporan/{nomor_pengeluaran}/print', 'printNota')->name('pengeluaran-print');
                });
        });
});
