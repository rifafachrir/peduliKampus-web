<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'page.login');
Route::view('/register', 'page.register');
Route::view('/verify-email', 'page.verify-email');