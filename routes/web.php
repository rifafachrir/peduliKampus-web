<?php

use Illuminate\Support\Facades\Route;

Route::get('/laporan', function () {
    return view('laporan');
});

Route::view('/login', 'page.login');
Route::view('/register', 'page.register');
Route::view('/verify-email', 'page.verify-email');