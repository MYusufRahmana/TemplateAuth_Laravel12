<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
// Tambahkan controller lain di sini sesuai kebutuhan project kamu

/*
 * ┌─────────────────────────────────────────────────────────────┐
 * │  ROUTES — MULTI ROLE (2 Tipe User)                         │
 * │                                                             │
 * │  Struktur:                                                  │
 * │  - Route publik         → siapapun bisa akses               │
 * │  - Route semua role     → admin + superadmin bisa akses     │
 * │  - Route superadmin     → HANYA superadmin yang bisa akses  │
 * └─────────────────────────────────────────────────────────────┘
 */

// ══════════════════════════════════════
//  ROUTE PUBLIK
// ══════════════════════════════════════

Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ══════════════════════════════════════
//  ROUTE PRIVATE — semua role bisa akses
//  (admin biasa + superadmin)
// ══════════════════════════════════════

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard — semua yang login bisa lihat
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ← Tambahkan route umum di sini
    // Route::resource('posts', PostController::class);


    // ══════════════════════════════════════
    //  ROUTE PRIVATE — HANYA superadmin
    //  middleware('role:superadmin') = cek role via RoleMiddleware
    // ══════════════════════════════════════

    Route::middleware('role:superadmin')->prefix('users')->name('users.')->group(function () {
        Route::get('/',                     [UserController::class, 'index'])->name('index');
        Route::post('/',                    [UserController::class, 'store'])->name('store');
        Route::get('/{id}',                 [UserController::class, 'show'])->name('show');
        Route::put('/{id}',                 [UserController::class, 'update'])->name('update');
        Route::delete('/{id}',              [UserController::class, 'destroy'])->name('destroy');
        Route::put('/{id}/restore',         [UserController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [UserController::class, 'forceDelete'])->name('force-delete');
    });

});
