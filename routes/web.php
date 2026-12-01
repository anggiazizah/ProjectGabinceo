<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');

    Route::resource('produk', \App\Http\Controllers\Admin\ProdukController::class)
        ->except('show')
        ->names('admin.produk');

    Route::resource('supplier', \App\Http\Controllers\SupplierController::class)
        ->except('show');
    Route::resource('penjualan', \App\Http\Controllers\PenjualanController::class);
});
