<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// ┌─────────────────────────────────────────────────────────────┐
// │  ROLE MIDDLEWARE — Penjaga Akses Halaman per Role           │
// │  Hanya dipakai di setup 2 User                             │
// │                                                             │
// │  CARA PAKAI:                                                │
// │  1. Taruh file ini di: app/Http/Middleware/                 │
// │  2. Daftarkan di Kernel.php (Laravel 10) atau               │
// │     bootstrap/app.php (Laravel 11) — lihat catatan bawah   │
// │  3. Pakai di route: middleware('role:superadmin')           │
// └─────────────────────────────────────────────────────────────┘

class RoleMiddleware
{
    /**
     * Cek apakah user yang login punya role yang diizinkan.
     *
     * Contoh pemakaian di web.php:
     *   Route::middleware('role:superadmin')->group(...)
     *   Route::middleware('role:admin,superadmin')->group(...)
     *
     * @param string ...$roles  Role yang diizinkan (pisah koma di route)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login → ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Role tidak cocok → tolak dengan error 403
        if (!in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Anda tidak memiliki akses ke halaman ini.',
                ], 403);
            }
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}

/*
 * ══════════════════════════════════════════════════════════
 *  CARA DAFTARKAN MIDDLEWARE
 * ══════════════════════════════════════════════════════════
 *
 *  LARAVEL 10 — buka app/Http/Kernel.php, tambahkan:
 *
 *      protected $middlewareAliases = [
 *          // ... yang sudah ada ...
 *          'role' => \App\Http\Middleware\RoleMiddleware::class,
 *      ];
 *
 * ──────────────────────────────────────────────────────────
 *
 *  LARAVEL 11 — buka bootstrap/app.php, tambahkan:
 *
 *      ->withMiddleware(function (Middleware $middleware) {
 *          $middleware->alias([
 *              'role' => \App\Http\Middleware\RoleMiddleware::class,
 *          ]);
 *      })
 *
 * ══════════════════════════════════════════════════════════
 */
