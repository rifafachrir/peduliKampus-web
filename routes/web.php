<?php

use App\Http\Controllers\LaporanBarangController;
use App\Http\Controllers\LaporanFasilitasController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PermintaanPeninjauanUlangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResponBarangController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LaporanFasilitasController::class, 'map'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->whereNumber('notifikasi')->name('notifikasi.baca');
    Route::post('/laporan/{laporan}/tindak-lanjut-pelapor', [LaporanFasilitasController::class, 'storeTindakLanjutPelapor'])->name('laporan.tindak-lanjut-pelapor');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post(
        '/laporan/{laporan}/peninjauan-ulang',
        [PermintaanPeninjauanUlangController::class, 'store']
    )->name('laporan.peninjauan-ulang.store');
});

Route::resource('laporan', LaporanFasilitasController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->middlewareFor(['create', 'store'], 'auth');

Route::redirect('/laporanFasilitas', '/laporan')->name('laporan');
Route::redirect('/detail-laporan', '/laporan');
Route::get('/buat-laporan', [LaporanFasilitasController::class, 'create'])->middleware('auth')->name('buatLaporan');

Route::redirect('/lost-Found', '/lost-found');
Route::get('/buat-lostFound', [LaporanBarangController::class, 'create'])->middleware('auth');

Route::prefix('lost-found')->scopeBindings()->group(function () {
    Route::get('/', [LaporanBarangController::class, 'index'])->name('lostFound');

    Route::get('/{laporanBarang}', [LaporanBarangController::class, 'show'])->whereUuid('laporanBarang')->name('detailLostFound');
    Route::get('/{laporanBarang}/foto', [LaporanBarangController::class, 'foto'])->name('lostFound.foto');

    Route::middleware('auth')->group(function () {
        Route::get('/buat', [LaporanBarangController::class, 'create'])->name('buatPostingan');
        Route::post('/', [LaporanBarangController::class, 'store'])->name('lostFound.store');
        Route::get('/{laporanBarang}/edit', [LaporanBarangController::class, 'edit'])->name('lostFound.edit');
        Route::patch('/{laporanBarang}', [LaporanBarangController::class, 'update'])->name('lostFound.update');
        Route::post('/{laporanBarang}/bump', [LaporanBarangController::class, 'bump'])->name('lostFound.bump');
        Route::delete('/{laporanBarang}', [LaporanBarangController::class, 'destroy'])->name('lostFound.destroy');

        Route::post('/{laporanBarang}/respons', [ResponBarangController::class, 'store'])->name('lostFound.respons.store');
        Route::get('/{laporanBarang}/respons/{respon}/edit', [ResponBarangController::class, 'edit'])->name('lostFound.respons.edit');
        Route::patch('/{laporanBarang}/respons/{respon}', [ResponBarangController::class, 'update'])->name('lostFound.respons.update');
        Route::delete('/{laporanBarang}/respons/{respon}', [ResponBarangController::class, 'destroy'])->name('lostFound.respons.destroy');

        Route::redirect('/buat-laporan', '/buat-laporan');
    });
});

require __DIR__.'/pengelola.php';
require __DIR__.'/auth.php';
