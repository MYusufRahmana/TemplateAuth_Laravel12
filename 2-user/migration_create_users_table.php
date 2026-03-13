<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * ┌─────────────────────────────────────────────────────────────┐
 * │  MIGRATION — Tabel Users                                    │
 * │                                                             │
 * │  CARA PAKAI:                                                │
 * │  1. Rename file ini menjadi:                                │
 * │     YYYY_MM_DD_000000_create_users_table.php                │
 * │     Contoh: 2025_01_01_000000_create_users_table.php        │
 * │  2. Taruh di: database/migrations/                          │
 * │  3. Jalankan: php artisan migrate                           │
 * │                                                             │
 * │  PILIHAN KOLOM ROLE:                                        │
 * │  - 1 user: enum('role', ['admin'])                          │
 * │  - 2 user: enum('role', ['admin', 'superadmin'])            │
 * └─────────────────────────────────────────────────────────────┘
 */

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // ════════════════════════════════════════
            //  KOLOM ROLE — wajib ada, jangan dihapus
            // ════════════════════════════════════════
            //
            // Untuk 1 tipe user (misal hanya admin):
            // $table->enum('role', ['admin'])->default('admin');
            //
            // Untuk 2 tipe user (admin + superadmin):
            $table->enum('role', ['admin', 'superadmin'])->default('admin');
            //
            // Untuk 3 tipe user (contoh: tambah editor):
            // $table->enum('role', ['admin', 'superadmin', 'editor'])->default('admin');
            // ════════════════════════════════════════

            $table->rememberToken();
            $table->softDeletes(); // hapus baris ini jika tidak butuh soft delete
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
