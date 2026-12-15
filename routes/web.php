<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::get('/laporan', function () {
//     return view('laporan');
// });

Route::get('/laporan', function() {
    return view('laporan');
})->middleware(['auth', 'verified'])->name('laporan');

Route::view('/login', 'page.login');
Route::view('/register', 'page.register');
Route::view('/verify-email', 'page.verify-email');
Route::get('/detail-laporan', function () {
    return view('detail-laporan');
});

Route::get('/buat-laporan', function () {
    return view('buat-laporan');
});

require __DIR__.'/auth.php';
