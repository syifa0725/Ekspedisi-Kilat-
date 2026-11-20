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
use App\Http\Controllers\ManajerController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\LaporanController;

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

Route::get('/manajer/dashboard', [ManajerController::class, 'index'])
    ->middleware(['auth', 'role:manajer']);

// Pelanggan
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pelanggan', [PelangganController::class, 'index']);
    Route::get('/admin/pelanggan/create', [PelangganController::class, 'create']);
    Route::post('/admin/pelanggan', [PelangganController::class, 'store']);
    Route::get('/admin/pelanggan/{id}/edit', [PelangganController::class, 'edit']);
    Route::put('/admin/pelanggan/{id}', [PelangganController::class, 'update']);
    Route::delete('/admin/pelanggan/{id}', [PelangganController::class, 'destroy']);
});

// Kurir
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/kurir', [KurirController::class, 'index']);
    Route::get('/admin/kurir/create', [KurirController::class, 'create']);
    Route::post('/admin/kurir', [KurirController::class, 'store']);
    Route::get('/admin/kurir/{id}/edit', [KurirController::class, 'edit']);
    Route::put('/admin/kurir/{id}', [KurirController::class, 'update']);
    Route::put('/admin/kurir/{id}/status', [KurirController::class, 'toggleStatus']);
    Route::put('/admin/kurir/{id}/reset-password', [KurirController::class, 'resetPassword']);
});

// Paket
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/paket', [PaketController::class, 'halamanIndex'])->name('admin.paket.index');
    Route::get('/admin/paket/tambah', [PaketController::class, 'halamanCreate'])->name('admin.paket.create');
    Route::post('/admin/paket', [PaketController::class, 'simpanPaket'])->name('admin.paket.store');
    Route::get('/admin/paket/{id}', [PaketController::class, 'halamanDetail'])->name('admin.paket.detail');
    Route::get('/admin/paket/{id}/edit', [PaketController::class, 'halamanEdit'])->name('admin.paket.edit');
    Route::put('/admin/paket/{id}', [PaketController::class, 'update'])->name('admin.paket.update');
    Route::delete('/admin/paket/{id}', [PaketController::class, 'destroy'])->name('admin.paket.destroy');
});

// Penugasan
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/penugasan', [PenugasanController::class, 'index'])->name('admin.penugasan.index');
    Route::get('/admin/penugasan/create', [PenugasanController::class, 'create'])->name('admin.penugasan.create');
    Route::post('/admin/penugasan', [PenugasanController::class, 'store'])->name('admin.penugasan.store');
    Route::delete('/admin/penugasan/{id}', [PenugasanController::class, 'destroy'])->name('admin.penugasan.destroy');
});

// Retur Paket
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/retur', [ReturController::class, 'index'])
        ->name('admin.retur.index');

    Route::post('/admin/retur/{id}', [ReturController::class, 'store'])
        ->name('admin.retur.store');
});

// Riwayat Pengiriman
Route::get('/admin/riwayat-pengiriman', [RiwayatStatusController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.riwayat.index');

Route::post('/admin/paket/{id}/status', [RiwayatStatusController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.status');

Route::post('/admin/paket/{id}/transit', [PaketController::class, 'ubahStatusTransit'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.transit');

// Setoran COD
Route::get('/admin/setoran-cod', [SetoranCodController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.setoran-cod.index');

Route::post('/admin/setoran-cod', [SetoranCodController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.setoran-cod.store');

// Zona dan Tarif - Admin hanya melihat
Route::get('/admin/tarif', [TarifController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.tarif.index');

// Zona dan Tarif - Manajer mengelola
Route::middleware(['auth', 'role:manajer'])->group(function () {
    Route::get('/manajer/tarif', [TarifController::class, 'index'])
        ->name('manajer.tarif.index');

    Route::post('/manajer/tarif', [TarifController::class, 'store'])
        ->name('manajer.tarif.store');

    Route::put('/manajer/tarif/{id}', [TarifController::class, 'update'])
        ->name('manajer.tarif.update');

    Route::put('/manajer/tarif/{id}/status', [TarifController::class, 'toggleStatus'])
        ->name('manajer.tarif.status');
    Route::get('/manajer/laporan', [LaporanController::class, 'index'])
    ->name('manajer.laporan.index');
});
// Cek resi publik
Route::get('/cek-resi', [PaketController::class, 'halamanCekResi'])
    ->name('cek-resi.form');

Route::post('/cek-resi', [PaketController::class, 'cekResi'])
    ->name('cek-resi.cari');
