<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;


Route::get('/', function () {
    return view('Home');
});

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

Route::get('/tambahproduk', [ProdukController::class, 'tambahProduk'])->name('produk.tambah');