<?php

use App\Http\Controllers\{AnggaranController, AuthController, DashboardController, KategoriController, LaporanController, TransaksiController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Hanya untuk yang belum masuk
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk yang sudah masuk
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    foreach (['transaksi' => TransaksiController::class, 'kategori' => KategoriController::class, 'anggaran' => AnggaranController::class] as $nama => $c) {
        Route::get("/$nama", [$c, 'index']);
        Route::post("/$nama", [$c, 'simpan']);
        Route::delete("/$nama/{id}", [$c, 'hapus']);
    }
    Route::put('/transaksi/{id}', [TransaksiController::class, 'ubah']);
    Route::put('/kategori/{id}', [KategoriController::class, 'ubah']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
