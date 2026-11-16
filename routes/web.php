<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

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
