<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return redirect('/login');
});

// Route Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang butuh Login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PeminjamanController::class, 'dashboard'])->name('dashboard');
    Route::post('/ruangan', [PeminjamanController::class, 'storeRuangan'])->name('ruangan.store');
    Route::post('/peminjaman', [PeminjamanController::class, 'storePeminjaman'])->name('peminjaman.store');
    Route::get('/peminjaman/{id}/{status}', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.status');
});