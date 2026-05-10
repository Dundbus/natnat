<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;


Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $recent_peminjaman = \App\Models\Peminjaman::with(['siswa'])->latest()->paginate(5);
        return view('dashboard', compact('recent_peminjaman'));
    })->name('dashboard');

    Route::resource('/buku', BukuController::class);
    Route::resource('/kategori', KategoriController::class);
    Route::resource('/peminjaman', PeminjamanController::class);
    Route::resource('/siswa', SiswaController::class);
    Route::resource('/user', UserController::class);
    Route::resource('/pengembalian', PengembalianController::class);
    Route::post('/pengembalian/{id}/bayar-denda', [PengembalianController::class, 'bayarDenda'])->name('pengembalian.bayarDenda');

    // Laporan
    Route::get('/laporan/denda', [LaporanController::class, 'denda'])->name('laporan.denda');


});
