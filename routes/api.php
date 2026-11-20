<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\Api\TugasKurirController;
use App\Http\Controllers\Api\AuthController;

// Mengecek data pengguna yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Login Kurir
Route::post('/login', [AuthController::class, 'login']);
// Ganti password Kurir
Route::post('/ganti-password', [AuthController::class, 'changePassword'])
    ->middleware('auth:sanctum');

// Logout Kurir
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

// Menampilkan tugas kurir yang sedang login
Route::get('/tugas-kurir', [TugasKurirController::class, 'index'])
    ->middleware(['auth:sanctum', 'wajib.ganti.password']);

// Menampilkan rekap COD kurir
Route::get('/rekap-cod', [TugasKurirController::class, 'rekapCod'])
    ->middleware(['auth:sanctum', 'wajib.ganti.password']);

// Memperbarui status paket oleh kurir
Route::post('/tugas-kurir/{id}/status', [TugasKurirController::class, 'updateStatus'])
    ->middleware(['auth:sanctum', 'wajib.ganti.password']);
