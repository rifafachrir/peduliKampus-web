<?php

use Illuminate\Support\Facades\Route;

Route::get('/laporan', function () {
    return view('laporan');
});

Route::get('/detail-laporan', function () {
    return view('detail-laporan');
});

Route::get('/buat-laporan', function () {
    return view('buat-laporan');
});