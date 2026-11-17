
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

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

//Dashboard Admin
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

// Dashboard Manajer
Route::get('/manajer/dashboard', [ManajerController::class, 'index'])
    ->middleware(['auth', 'role:manajer']);

// Menampilkan data pelanggan(khusus admin)
Route::get('/admin/pelanggan', [PelangganController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

// Form tambah pelanggan(khusus admin)
Route::get('/admin/pelanggan/create', [PelangganController::class, 'create'])
    ->middleware(['auth', 'role:admin']);

// Menyimpan data pelanggan (khusus Admin)
Route::post('/admin/pelanggan', [PelangganController::class, 'store'])
    ->middleware(['auth', 'role:admin']);

// Form edit pelanggan (khusus Admin)
Route::get('/admin/pelanggan/{id}/edit', [PelangganController::class, 'edit'])
    ->middleware(['auth', 'role:admin']);

// Memperbarui data pelanggan (khusus Admin)
Route::put('/admin/pelanggan/{id}', [PelangganController::class, 'update'])
    ->middleware(['auth', 'role:admin']);

// Menghapus data pelanggan (khusus Admin)
Route::delete('/admin/pelanggan/{id}', [PelangganController::class, 'destroy'])
    ->middleware(['auth', 'role:admin']);

// Menampilkan data kurir (khusus Admin)
Route::get('/admin/kurir', [KurirController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

// Form tambah kurir (khusus Admin)
Route::get('/admin/kurir/create', [KurirController::class, 'create'])
    ->middleware(['auth', 'role:admin']);

// Menyimpan data kurir (khusus Admin)
Route::post('/admin/kurir', [KurirController::class, 'store'])
    ->middleware(['auth', 'role:admin']);

// Form edit kurir (khusus Admin)
Route::get('/admin/kurir/{id}/edit', [KurirController::class, 'edit'])
    ->middleware(['auth', 'role:admin']);

// Memperbarui data kurir (khusus Admin)
Route::put('/admin/kurir/{id}', [KurirController::class, 'update'])
    ->middleware(['auth', 'role:admin']);

// Mengubah status aktif/nonaktif kurir (khusus Admin)
Route::put('/admin/kurir/{id}/status', [KurirController::class, 'toggleStatus'])
    ->middleware(['auth', 'role:admin']);

// Reset password kurir (khusus Admin)
Route::put('/admin/kurir/{id}/reset-password', [KurirController::class, 'resetPassword'])
    ->middleware(['auth', 'role:admin']);

// Menampilkan halaman manajemen paket (khusus Admin)
Route::get('/admin/paket', [PaketController::class, 'halamanIndex'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.index');

// Menampilkan form tambah paket (khusus Admin)
Route::get('/admin/paket/tambah', [PaketController::class, 'halamanCreate'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.create');

// Menyimpan paket baru (khusus Admin)
Route::post('/admin/paket', [PaketController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.store');

// Menampilkan detail paket (khusus Admin)
Route::get('/admin/paket/{id}', [PaketController::class, 'halamanDetail'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.detail');

// Menampilkan form edit paket (khusus Admin)
Route::get('/admin/paket/{id}/edit', [PaketController::class, 'halamanEdit'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.edit');

// Memperbarui data paket (khusus Admin)
Route::put('/admin/paket/{id}', [PaketController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.update');

// Menghapus paket (khusus Admin)
Route::delete('/admin/paket/{id}', [PaketController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.destroy');

// Manajemen Penugasan Kurir
Route::get('/admin/penugasan', [PenugasanController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.penugasan.index');

// Form tambah penugasan
Route::get('/admin/penugasan/create', [PenugasanController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.penugasan.create');

// Menyimpan penugasan
Route::post('/admin/penugasan', [PenugasanController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.penugasan.store');

// Membatalkan penugasan
Route::delete('/admin/penugasan/{id}', [PenugasanController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.penugasan.destroy');

// Memperbarui status paket dan menyimpan riwayat
Route::post('/admin/paket/{id}/status', [RiwayatStatusController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.paket.status');

// Manajemen Setoran COD
Route::get('/admin/setoran-cod', [SetoranCodController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.setoran-cod.index');

Route::post('/admin/setoran-cod', [SetoranCodController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.setoran-cod.store');

// Manajemen Tarif (khusus Manajer)
Route::get('/manajer/tarif', [TarifController::class, 'index'])
    ->middleware(['auth', 'role:manajer'])
    ->name('manajer.tarif.index');

Route::post('/manajer/tarif', [TarifController::class, 'store'])
    ->middleware(['auth', 'role:manajer'])
    ->name('manajer.tarif.store');

Route::put('/manajer/tarif/{id}', [TarifController::class, 'update'])
    ->middleware(['auth', 'role:manajer'])
    ->name('manajer.tarif.update');

Route::put('/manajer/tarif/{id}/status', [TarifController::class, 'toggleStatus'])
    ->middleware(['auth', 'role:manajer'])
    ->name('manajer.tarif.status');
