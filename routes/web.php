<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect('/transaksi');
});

Route::resource('transaksi', TransaksiController::class);