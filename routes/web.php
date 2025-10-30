<?php

use Illuminate\Support\Facades\Route;

Route::get('/', action: function ()  {
    return view('Home');
});

Route::get('/produk', action: function ()  {
    return view('produk');
});

Route::get('/tambahproduk', action: function ()  {
    return view('tambahproduk');
});