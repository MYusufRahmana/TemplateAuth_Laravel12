<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
 * ┌─────────────────────────────────────────────────────────────┐
 * │  USER MODEL                                                 │
 * │  Taruh di: app/Models/User.php (timpa yang sudah ada)       │
 * └─────────────────────────────────────────────────────────────┘
 */

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;
    // Hapus SoftDeletes jika tidak memakai soft delete

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ← wajib ada di fillable
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ══════════════════════════════════
    //  HELPER METHODS (opsional)
    // ══════════════════════════════════

    /** Cek apakah user adalah superadmin */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /** Cek apakah user adalah admin */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Contoh pemakaian di Blade:
     *   @if(auth()->user()->isSuperAdmin())
     *       <button>Hapus Permanen</button>
     *   @endif
     */
}
