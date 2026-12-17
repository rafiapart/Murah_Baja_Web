<?php

use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\HalamanDashRekomendasiStokController;
use App\Http\Controllers\KelolaAdminController;
use App\Http\Controllers\KelolaBarangController;
use App\Http\Controllers\KelolaBarangKeluarController;
use App\Http\Controllers\KelolaBarangMasukController;
use App\Http\Controllers\KelolaSupplierController;
use App\Http\Controllers\MonitoringDataController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isKepalaToko()
        ? redirect()->route('monitoring.index')
        : redirect()->route('spk.index');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AutentikasiController::class, 'showLogin'])->name('login');
    Route::post('/login', [AutentikasiController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AutentikasiController::class, 'logout'])->name('logout');

    // Menu yang dapat diakses Admin maupun Kepala Toko (generalisasi Use Case)
    Route::middleware('role:admin,kepala_toko')->group(function () {
        Route::get('/spk', [HalamanDashRekomendasiStokController::class, 'index'])->name('spk.index');
        Route::post('/spk/hitung', [HalamanDashRekomendasiStokController::class, 'hitung'])->name('spk.hitung');

        Route::get('/barang', [KelolaBarangController::class, 'index'])->name('barang.index');
        Route::post('/barang', [KelolaBarangController::class, 'store'])->name('barang.store');
        Route::put('/barang/{barang}', [KelolaBarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [KelolaBarangController::class, 'destroy'])->name('barang.destroy');

        Route::get('/supplier', [KelolaSupplierController::class, 'index'])->name('supplier.index');
        Route::post('/supplier', [KelolaSupplierController::class, 'store'])->name('supplier.store');
        Route::put('/supplier/{supplier}', [KelolaSupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [KelolaSupplierController::class, 'destroy'])->name('supplier.destroy');

        Route::get('/barang-masuk', [KelolaBarangMasukController::class, 'index'])->name('barang-masuk.index');
        Route::post('/barang-masuk', [KelolaBarangMasukController::class, 'store'])->name('barang-masuk.store');
        Route::delete('/barang-masuk/{barangMasuk}', [KelolaBarangMasukController::class, 'destroy'])->name('barang-masuk.destroy');

        Route::get('/barang-keluar', [KelolaBarangKeluarController::class, 'index'])->name('barang-keluar.index');
        Route::post('/barang-keluar', [KelolaBarangKeluarController::class, 'store'])->name('barang-keluar.store');
        Route::delete('/barang-keluar/{barangKeluar}', [KelolaBarangKeluarController::class, 'destroy'])->name('barang-keluar.destroy');
    });

    // Menu khusus Kepala Toko
    Route::middleware('role:kepala_toko')->group(function () {
        Route::get('/monitoring', [MonitoringDataController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/cetak', [MonitoringDataController::class, 'cetakPdf'])->name('monitoring.cetak');

        Route::get('/admin', [KelolaAdminController::class, 'index'])->name('admin.index');
        Route::post('/admin', [KelolaAdminController::class, 'store'])->name('admin.store');
        Route::put('/admin/{user}', [KelolaAdminController::class, 'update'])->name('admin.update');
        Route::delete('/admin/{user}', [KelolaAdminController::class, 'destroy'])->name('admin.destroy');
    });
});
