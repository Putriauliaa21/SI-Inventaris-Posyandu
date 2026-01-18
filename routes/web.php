<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriAlatController;
use App\Http\Controllers\RiwayatAlatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // User
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    // Kategori
    Route::get('/kategori', [KategoriAlatController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriAlatController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori_alat}', [KategoriAlatController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori_alat}', [KategoriAlatController::class, 'destroy'])->name('kategori.destroy');
    // Alat
    Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');
    Route::post('/alat', [AlatController::class, 'store'])->name('alat.store');
    Route::put('/alat/{alat}', [AlatController::class, 'update'])->name('alat.update');
    Route::delete('/alat/{alat}', [AlatController::class, 'destroy'])->name('alat.destroy');
    // Riwayat Alat
    Route::get('/riwayat-alat', [RiwayatAlatController::class, 'index'])->name('riwayatAlat.index');
    Route::post('/riwayat-alat', [RiwayatAlatController::class, 'store'])->name('riwayatAlat.store');
    Route::put('/riwayat-alat/{riwayatAlat}', [RiwayatAlatController::class, 'update'])->name('riwayatAlat.update');
    Route::delete('/riwayat-alat/{riwayatAlat}', [RiwayatAlatController::class, 'destory'])->name('riwayatAlat.destroy');
});
