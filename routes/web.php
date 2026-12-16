<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanFasilitasController;


Route::get('/laporan', function () {
    return view('laporan');
});

Route::view('/login', 'page.login');
Route::view('/register', 'page.register');
Route::view('/verify-email', 'page.verify-email');
Route::get('/detail-laporan', function () {
    return view('detail-laporan');
});

Route::get('/buat-laporan', function () {
    return view('buat-laporan');
});

Route::resource('laporan', LaporanFasilitasController::class);
