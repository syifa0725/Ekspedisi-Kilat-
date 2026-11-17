<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Dashboard Admin
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->middleware('auth');

// Dashboard Manajer
Route::get('/manajer/dashboard', function () {
    return 'Selamat datang, Manajer!';
})->middleware('auth');

// Menampilkan data pelanggan
Route::get('/admin/pelanggan', [PelangganController::class, 'index'])
    ->middleware('auth');

// Form tambah pelanggan
Route::get('/admin/pelanggan/create', [PelangganController::class, 'create'])
    ->middleware('auth');

// Menyimpan pelanggan
Route::post('/admin/pelanggan', [PelangganController::class, 'store'])
    ->middleware('auth');

// Form edit pelanggan
Route::get('/admin/pelanggan/{id}/edit', [PelangganController::class, 'edit'])
    ->middleware('auth');

// Memperbarui pelanggan
Route::put('/admin/pelanggan/{id}', [PelangganController::class, 'update'])
    ->middleware('auth');

// Menghapus pelanggan
Route::delete('/admin/pelanggan/{id}', [PelangganController::class, 'destroy'])
    ->middleware('auth');