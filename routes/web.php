<?php

use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\KartuStokController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/', [BarangController::class, 'viewbarang'])->name('barang');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::post('/barang/{id}/hapus', [BarangController::class, 'hapus'])->name('barang.hapus');

    Route::get('/pengadaan', [PengadaanController::class, 'viewpengadaan'])->name('pengadaan');
    Route::post('/pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');
    Route::get('/pengadaan/{id}', [PengadaanController::class, 'detail'])->name('pengadaan.detail');
    Route::post('/pengadaan/{id}/detail', [PengadaanController::class, 'storeDetail'])->name('pengadaan.storeDetail');
    Route::post('/pengadaan/detail/{iddetail}/hapus', [PengadaanController::class, 'hapusDetail'])->name('pengadaan.hapusDetail');
    Route::post('/pengadaan/{id}/hapus', [PengadaanController::class, 'hapusPengadaan'])->name('pengadaan.hapus');


    Route::get('/penerimaan', [PenerimaanController::class, 'viewpenerimaan'])->name('penerimaan');
    Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
    Route::post('/penerimaan/{id}/hapus', [penerimaanController::class, 'hapusPenerimaan'])->name('penerimaan.hapuspenerimaan');
    Route::get('/penerimaan/{id}', [PenerimaanController::class, 'viewdetail'])->name('penerimaan.viewdetail');
    Route::get('/penerimaan/{id}/retur', [PenerimaanController::class, 'retur'])->name('penerimaan.retur');
    Route::post('/penerimaan/{id}/retur', [PenerimaanController::class, 'storeRetur'])->name('penerimaan.storeRetur');
    Route::post('/penerimaan/{id}/detail', [PenerimaanController::class, 'storeDetail'])->name('penerimaan.storeDetail');
    Route::post('/penerimaan/detail/{iddetail}/hapus', [PenerimaanController::class, 'hapusDetail'])->name('penerimaan.hapusDetail');
    Route::post('/penerimaan/{id}/selesai', [PenerimaanController::class, 'selesai'])->name('penerimaan.selesai');


    Route::get('/penjualan', [PenjualanController::class, 'viewpenjualan'])->name('penjualan');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/{id}', [PenjualanController::class, 'detail'])->name('penjualan.detail');
    Route::post('/penjualan/{id}/hapus', [PenjualanController::class, 'hapus'])->name('penjualan.hapus');
    Route::post('/penjualan/{id}/detail', [PenjualanController::class, 'storeDetail'])->name('penjualan.storeDetail');


    Route::get('/marginpenjualan', [MarginPenjualanController::class, 'viewmarginpenjualan'])->name('marginpenjualan');
    Route::post('/marginpenjualan', [MarginPenjualanController::class, 'store'])->name('marginpenjualan.store');
    Route::post('/marginpenjualan/{id}/aktifkan', [MarginPenjualanController::class, 'aktifkan'])->name('marginpenjualan.aktifkan');
    Route::post('/marginpenjualan/{id}/hapus', [MarginPenjualanController::class, 'hapusmargin'])->name('marginpenjualan.hapusmargin');


    Route::get('/retur', [ReturController::class, 'viewretur'])->name('retur');


    Route::get('/role', [RoleController::class, 'viewrole'])->name('role');

    Route::get('/user', [UserController::class, 'viewuser'])->name('user');

    Route::get('/satuan', [SatuanController::class, 'viewsatuan'])->name('satuan');

    Route::get('/vendor', [VendorController::class, 'viewvendor'])->name('vendor');
    Route::post('/vendor', [VendorController::class, 'store'])->name('vendor.store');
    Route::post('/vendor/{id}/status', [VendorController::class, 'setStatus'])->name('vendor.setstatus');
    Route::post('/vendor/{id}/hapus', [VendorController::class, 'hapus'])->name('vendor.hapus');


    Route::get('/kartustok', [KartuStokController::class, 'viewkartustok'])->name('kartustok');


    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});

Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);



