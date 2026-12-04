<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Pelanggan\KeranjangController;
use App\Http\Controllers\Pelanggan\MenuController as PelangganMenuController;
use App\Http\Controllers\Pelanggan\PesananController as PelangganPesananController;
use Illuminate\Support\Facades\Route;

// ================= SISI PELANGGAN (tanpa login) =================
Route::get('/', [PelangganMenuController::class, 'index'])->name('menu');                 // UC-01 (QR: /?meja=5)
Route::get('/menu/{menu}', [PelangganMenuController::class, 'show'])->name('menu.detail'); // UC-02

Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');           // UC-03
Route::get('/keranjang', [KeranjangController::class, 'ringkasan'])->name('keranjang');
Route::post('/keranjang/{menu}/plus', [KeranjangController::class, 'plus'])->name('keranjang.plus');
Route::post('/keranjang/{menu}/minus', [KeranjangController::class, 'minus'])->name('keranjang.minus');
Route::post('/keranjang/{menu}/ubah', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::post('/keranjang/{menu}/hapus', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

Route::post('/pesanan', [PelangganPesananController::class, 'store'])->name('pesanan.simpan');          // UC-04
Route::get('/pesanan-saya', [PelangganPesananController::class, 'saya'])->name('pesanan.saya');
Route::get('/pesanan/{pesanan}', [PelangganPesananController::class, 'show'])->name('pesanan.status'); // UC-05, UC-11
Route::post('/pesanan/{pesanan}/batal', [PelangganPesananController::class, 'batal'])->name('pesanan.batalkan');
Route::post('/pesanan/{pesanan}/simulasi-bayar', [PelangganPesananController::class, 'simulasiBayar'])->name('pesanan.simulasi');

// ================= SISI PEMILIK (admin) =================

Route::prefix('admin')->name('admin.')->group(function () {
    // UC-06 Login
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => redirect()->route('admin.pesanan'));

        // UC-08 Kelola / Pantau Pesanan
        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan');
        Route::post('/pesanan/{pesanan}/bayar', [PesananController::class, 'konfirmasiPembayaran'])->name('pesanan.bayar');
        Route::post('/pesanan/{pesanan}/proses', [PesananController::class, 'proses'])->name('pesanan.proses');
        Route::post('/pesanan/{pesanan}/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');
        Route::post('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');

        // UC-07 Kelola Menu
        Route::get('/menu', [MenuController::class, 'index'])->name('menu');
        Route::get('/menu/tambah', [MenuController::class, 'create'])->name('menu.tambah');
        Route::post('/menu', [MenuController::class, 'store'])->name('menu.simpan');
        Route::get('/menu/{menu}/ubah', [MenuController::class, 'edit'])->name('menu.ubah');
        Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('menu.perbarui');
        Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('menu.hapus');

        // UC-10 Riwayat Pesanan
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');

        // UC-09 Laporan Pemesanan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    });
});
