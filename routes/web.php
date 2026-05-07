<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\OdpController;

use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'showLogin']);

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('logout');


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    /* ================= ADMIN (FULL AKSES) ================= */
    Route::middleware(['role:admin'])->group(function () {

        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
        Route::get('/admin/tambah', [AdminController::class, 'create'])->name('admin.create');
        Route::post('/admin/simpan', [AdminController::class, 'store'])->name('admin.store');
        Route::get('/admin/edit{id}', [AdminController::class, 'edit'])->name('admin.edit');
        Route::post('/admin/update{id}', [AdminController::class, 'update'])->name('admin.update');
        Route::get('/admin/hapus{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

        Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
        Route::get('/paket/tambah', [PaketController::class, 'create'])->name('paket.create');
        Route::post('/paket/simpan', [PaketController::class, 'store'])->name('paket.store');
        Route::get('/paket/edit{id}', [PaketController::class, 'edit'])->name('paket.edit');
        Route::post('/paket/update{id}', [PaketController::class, 'update'])->name('paket.update');
        Route::delete('/paket/hapus{id}', [PaketController::class, 'destroy'])->name('paket.destroy');

        Route::get('/odp', [OdpController::class, 'index'])->name('odp.index');
        Route::get('/odp/tambah', [OdpController::class, 'create'])->name('odp.create');
        Route::post('/odp/simpan', [OdpController::class, 'store'])->name('odp.store');
        Route::get('/odp/edit/{id}', [OdpController::class, 'edit'])->name('odp.edit');
        Route::put('/odp/update/{id}', [OdpController::class, 'update'])->name('odp.update');
        Route::delete('/odp/hapus/{id}', [OdpController::class, 'destroy'])->name('odp.destroy');

        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi/simpan', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/edit{id}', [TransaksiController::class, 'edit'])->name('transaksi.edit');
        Route::get('/transaksi/detail{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
        Route::put('/transaksi/update{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
        Route::delete('/transaksi/hapus{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
        Route::get('/transaksi/struk/{id}', [TransaksiController::class, 'struk'])->name('transaksi.struk');
        Route::get('/transaksi/bayar/{id}', [TransaksiController::class, 'bayar'])->name('transaksi.bayar');
        Route::post('/transaksi/proses-bayar/{id}', [TransaksiController::class, 'prosesBayar'])->name('transaksi.prosesBayar');
        
        Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi.index');
Route::get('/teknisi/tambah', [TeknisiController::class, 'create'])->name('teknisi.create');
Route::post('/teknisi/simpan', [TeknisiController::class, 'store'])->name('teknisi.store');
Route::get('/teknisi/edit/{id}', [TeknisiController::class, 'edit'])->name('teknisi.edit');
Route::post('/teknisi/update/{id}', [TeknisiController::class, 'update'])->name('teknisi.update');
Route::get('/teknisi/hapus/{id}', [TeknisiController::class, 'destroy'])->name('teknisi.destroy');
    });


    /* ================= PELANGGAN (ADMIN + PELANGGAN) ================= */
    Route::middleware(['role:admin,pelanggan'])->group(function () {

        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.create');
        Route::post('/pelanggan/simpan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::get('/pelanggan/edit{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
        Route::put('/pelanggan/update{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/hapus{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    });


    /* ================= TEKNISI (ADMIN + TEKNISI) ================= */
    Route::middleware(['role:admin,teknisi'])->group(function () {
 Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
        Route::resource('laporan', LaporanController::class);
       

    });

});