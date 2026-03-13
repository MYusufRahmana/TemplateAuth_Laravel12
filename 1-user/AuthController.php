<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ┌─────────────────────────────────────────────────────────────┐
// │  AUTH CONTROLLER — SINGLE ROLE (1 Tipe User)               │
// │  Cocok untuk: 1 jenis pengguna saja (misal: hanya admin)   │
// │                                                             │
// │  CARA PAKAI:                                                │
// │  1. Ganti ALLOWED_ROLE dengan role di project kamu          │
// │  2. Ganti DASHBOARD_ROUTE dengan nama route dashboard kamu  │
// │  3. Taruh file ini di: app/Http/Controllers/                │
// └─────────────────────────────────────────────────────────────┘

class AuthController extends Controller
{
    // ══════════════════════════════════
    //  ⚙️  KONFIGURASI — ubah di sini
    // ══════════════════════════════════

    /** Role satu-satunya yang boleh login */
    private const ALLOWED_ROLE = 'admin'; // ← GANTI jika role kamu berbeda

    /** Nama route setelah login berhasil */
    private const DASHBOARD_ROUTE = 'admin.dashboard'; // ← GANTI jika nama route berbeda

    /** Nama route halaman login */
    private const LOGIN_ROUTE = 'login'; // biasanya tidak perlu diubah


    // ══════════════════════════════════
    //  METHODS
    // ══════════════════════════════════

    /**
     * Tampilkan halaman login.
     * Jika sudah login → langsung ke dashboard.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(self::DASHBOARD_ROUTE);
        }
        return view('auth.login');
    }

    /**
     * Proses login.
     * Alur: validasi input → Auth::attempt → cek role → redirect
     */
    public function login(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        // 2. Coba login dengan email + password
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 3. Cek role — tolak jika bukan role yang diizinkan
            if ($user->role !== self::ALLOWED_ROLE) {
                Auth::logout();

                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akun Anda tidak memiliki akses ke portal ini.',
                    ], 403);
                }
                return back()->withErrors(['email' => 'Akun Anda tidak memiliki akses ke portal ini.']);
            }

            // 4. Login berhasil → kirim response
            if ($request->wantsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Login berhasil! Mengalihkan ke dashboard...',
                    'redirect' => route(self::DASHBOARD_ROUTE),
                    'user'     => ['name' => $user->name, 'role' => $user->role],
                ]);
            }

            return redirect()->intended(route(self::DASHBOARD_ROUTE));
        }

        // 5. Login gagal
        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah. Silakan coba lagi.',
            ], 401);
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    /**
     * Logout — hapus session, kembali ke halaman login.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(self::LOGIN_ROUTE)
            ->with('success', 'Anda berhasil logout dari sistem.');
    }
}
