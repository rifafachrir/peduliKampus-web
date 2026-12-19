<?php

use App\Http\Controllers\Pengelola\LaporanController;
use App\Http\Middleware\EnsureUserIsPengelola;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserIsPengelola::class])->prefix('pengelola')->name('pengelola.')->group(function () {
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
    Route::put('laporan/{laporan}', [LaporanController::class, 'update'])->name('laporan.update');
});
