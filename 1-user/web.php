<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
// Tambahkan controller lain di sini sesuai kebutuhan project kamu

/*
 * ┌─────────────────────────────────────────────────────────────┐
 * │  ROUTES — SINGLE ROLE (1 Tipe User)                        │
 * │                                                             │
 * │  Struktur:                                                  │
 * │  - Route publik  → bisa diakses siapapun (login, logout)   │
 * │  - Route private → hanya bisa diakses yang sudah login      │
 * └─────────────────────────────────────────────────────────────┘
 */

// ══════════════════════════════════════
//  ROUTE PUBLIK (tidak perlu login)
// ══════════════════════════════════════

Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ══════════════════════════════════════
//  ROUTE PRIVATE (harus login dulu)
//  middleware('auth') = cek apakah sudah login
// ══════════════════════════════════════

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ← Tambahkan route lain di sini
    // Contoh:
    // Route::resource('posts', PostController::class);
    // Route::resource('users', UserController::class);
});
