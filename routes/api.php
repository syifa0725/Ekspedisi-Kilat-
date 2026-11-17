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

// Menampilkan tugas kurir yang sedang login
Route::get('/tugas-kurir', [TugasKurirController::class, 'index'])
    ->middleware('auth:sanctum');

// Menampilkan data paket
Route::get('/paket', [PaketController::class, 'index']);

// Menyimpan paket baru
Route::post('/paket', [PaketController::class, 'store']);

// Memperbarui status paket oleh kurir
Route::post('/tugas-kurir/{id}/status', [TugasKurirController::class, 'updateStatus'])
    ->middleware('auth:sanctum');
