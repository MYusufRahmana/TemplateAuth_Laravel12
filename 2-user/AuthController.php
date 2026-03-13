<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ┌─────────────────────────────────────────────────────────────┐
// │  AUTH CONTROLLER — MULTI ROLE (2 Tipe User)                │
// │  Cocok untuk: aplikasi dengan level akses berbeda           │
// │  Contoh: superadmin bisa hapus data, admin tidak bisa       │
// │                                                             │
// │  CARA PAKAI:                                                │
// │  1. Ganti isi ALLOWED_ROLES sesuai role di project kamu     │
// │  2. Ganti DASHBOARD_ROUTE dengan nama route dashboard kamu  │
// │  3. Taruh file ini di: app/Http/Controllers/Admin/          │
// │  4. Jangan lupa pasang RoleMiddleware (lihat file tsb.)     │
// └─────────────────────────────────────────────────────────────┘

class AuthController extends Controller
{
    // ══════════════════════════════════
    //  ⚙️  KONFIGURASI — ubah di sini
    // ══════════════════════════════════

    /** Semua role yang boleh login */
    private const ALLOWED_ROLES = ['admin', 'superadmin']; // ← tambah/kurangi sesuai kebutuhan

    /** Nama route setelah login berhasil */
    private const DASHBOARD_ROUTE = 'admin.dashboard'; // ← GANTI jika nama route berbeda

    /** Nama route halaman login */
    private const LOGIN_ROUTE = 'login'; // biasanya tidak perlu diubah


    // ══════════════════════════════════
    //  METHODS
    // ══════════════════════════════════

    /**
     * Tampilkan halaman login.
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
     * Perbedaan vs 1-user: pakai in_array() untuk cek banyak role sekaligus.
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

        // 2. Coba login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 3. Cek apakah role user ada di daftar yang diizinkan
            //    in_array() = cek apakah nilai ada di dalam array
            if (!in_array($user->role, self::ALLOWED_ROLES)) {
                Auth::logout();

                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akun Anda tidak memiliki akses ke portal ini.',
                    ], 403);
                }
                return back()->withErrors(['email' => 'Akun Anda tidak memiliki akses ke portal ini.']);
            }

            // 4. Login berhasil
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
     * Logout.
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
