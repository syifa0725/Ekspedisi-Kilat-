<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\RiwayatStatusController;
use App\Http\Controllers\SetoranCodController;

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

// Menampilkan data kurir
Route::get('/admin/kurir', [KurirController::class, 'index'])
    ->middleware('auth');

// Form tambah kurir
Route::get('/admin/kurir/create', [KurirController::class, 'create'])
    ->middleware('auth');

// Menyimpan data kurir
Route::post('/admin/kurir', [KurirController::class, 'store'])
    ->middleware('auth');

// Form edit kurir
Route::get('/admin/kurir/{id}/edit', [KurirController::class, 'edit'])
    ->middleware('auth');

// Memperbarui data kurir
Route::put('/admin/kurir/{id}', [KurirController::class, 'update'])
    ->middleware('auth');

// Mengubah status aktif kurir
Route::put('/admin/kurir/{id}/status', [KurirController::class, 'toggleStatus'])
    ->middleware('auth');

// Reset password kurir
Route::put('/admin/kurir/{id}/reset-password', [KurirController::class, 'resetPassword'])
    ->middleware('auth');

// Menampilkan halaman manajemen paket
Route::get('/admin/paket', [PaketController::class, 'halamanIndex'])
    ->middleware('auth')
    ->name('admin.paket.index');

// Menampilkan halaman tambah paket
Route::get('/admin/paket/tambah', [PaketController::class, 'halamanCreate'])
    ->middleware('auth')
    ->name('admin.paket.create');

// Menyimpan paket baru dari halaman Admin
Route::post('/admin/paket', [PaketController::class, 'simpanPaket'])
    ->middleware('auth')
    ->name('admin.paket.simpan');

Route::get('/admin/paket/{id}', [PaketController::class, 'halamanDetail'])
    ->middleware('auth')
    ->name('admin.paket.detail');

// Menampilkan form edit paket
Route::get('/admin/paket/{id}/edit', [PaketController::class, 'halamanEdit'])
    ->middleware('auth')
    ->name('admin.paket.edit');

// Memperbarui data paket
Route::put('/admin/paket/{id}', [PaketController::class, 'updatePaket'])
    ->middleware('auth')
    ->name('admin.paket.update');


Route::delete('/admin/paket/{id}', [PaketController::class, 'hapusPaket'])
    ->middleware('auth')
    ->name('admin.paket.hapus');

// Manajemen Penugasan Kurir
Route::get('/admin/penugasan', [PenugasanController::class, 'index'])
    ->middleware('auth')
    ->name('admin.penugasan.index');

// Form tambah penugasan
Route::get('/admin/penugasan/create', [PenugasanController::class, 'create'])
    ->middleware('auth')
    ->name('admin.penugasan.create');

// Menyimpan penugasan
Route::post('/admin/penugasan', [PenugasanController::class, 'store'])
    ->middleware('auth')
    ->name('admin.penugasan.store');

// Membatalkan penugasan
Route::delete('/admin/penugasan/{id}', [PenugasanController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.penugasan.destroy');

// Route untuk memperbarui status paket dan menyimpan riwayat perubahan status
Route::post('/admin/paket/{id}/status', [RiwayatStatusController::class, 'update'])
    ->middleware('auth')
    ->name('admin.paket.status');

// Route untuk manajemen setoran COD
Route::get('/admin/setoran-cod', [SetoranCodController::class, 'index'])
    ->middleware('auth')
    ->name('admin.setoran-cod.index');

Route::post('/admin/setoran-cod', [SetoranCodController::class, 'store'])
    ->middleware('auth')
    ->name('admin.setoran-cod.store');