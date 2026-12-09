<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pembeli;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Guest: katalog baca saja
Route::get('/', [CatalogController::class, 'index'])->name('katalog');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Role 1: Admin / Penjual
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::redirect('/', '/admin/dashboard'); // Menangani akses ke /admin
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('produk', Admin\ProdukController::class)
        ->except('show')
        ->names('admin.produk');

    Route::resource('supplier', \App\Http\Controllers\Admin\SupplierController::class)
        ->except('show');
    Route::resource('penjualan', \App\Http\Controllers\Admin\PenjualanController::class)
        ->except('destroy');

    Route::resource('bahan-baku', Admin\BahanBakuController::class)
        ->except('show')
        ->parameters(['bahan-baku' => 'bahanBaku'])
        ->names('admin.bahan-baku');

    Route::get('preorder', [Admin\PreorderController::class, 'index'])->name('admin.preorder.index');
    Route::get('preorder/{preorder}', [Admin\PreorderController::class, 'show'])->name('admin.preorder.show');
    Route::patch('preorder/{preorder}/setujui', [Admin\PreorderController::class, 'setujui'])->name('admin.preorder.setujui');
    Route::patch('preorder/{preorder}/tolak', [Admin\PreorderController::class, 'tolak'])->name('admin.preorder.tolak');
    Route::patch('preorder/{preorder}/diantar', [Admin\PreorderController::class, 'diantar'])->name('admin.preorder.diantar');
    Route::patch('preorder/{preorder}/pembayaran', [Admin\PreorderController::class, 'pembayaran'])->name('admin.preorder.pembayaran');

    Route::resource('pembelian-bahan', Admin\PembelianBahanController::class)
        ->names('admin.pembelian-bahan');
    Route::resource('produksi', Admin\ProduksiController::class)
        ->names('admin.produksi');
    Route::get('laporan', [Admin\LaporanController::class, 'index'])
        ->name('admin.laporan.index');
    Route::get('laporan/export/pdf', [Admin\LaporanController::class, 'exportPdf'])
        ->name('admin.laporan.export.pdf');
    Route::get('laporan/export/excel', [Admin\LaporanController::class, 'exportExcel'])
        ->name('admin.laporan.export.excel');
});

// Role 2: Pembeli
Route::middleware(['auth', 'role:pembeli'])->prefix('pembeli')->group(function () {
    Route::get('/dashboard', [Pembeli\DashboardController::class, 'index'])->name('pembeli.dashboard');

    Route::resource('preorder', Pembeli\PreorderController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->names('pembeli.preorder');
    Route::post('preorder/{preorder}/bukti', [Pembeli\PreorderController::class, 'uploadBukti'])
        ->name('pembeli.preorder.bukti');
});
