<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel users, password_reset_tokens, dan sessions.
     */
    public function up(): void
    {
        // Tabel users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama pengguna
            $table->string('email')->unique(); // Email unik
            $table->timestamp('email_verified_at')->nullable(); // Waktu email diverifikasi
            $table->string('password'); // Password terenkripsi
            $table->enum('role', ['admin', 'pendaftar'])->default('pendaftar'); // Role: admin/pendaftar
            $table->string('status')->default('Belum Diverifikasi'); // Status verifikasi
            $table->string('avatar')->nullable(); // Path file avatar (jika ada)
            $table->rememberToken(); // Token remember me
            $table->timestamps(); // created_at dan updated_at
        });

        // Tabel password reset tokens
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email sebagai primary key
            $table->string('token'); // Token reset
            $table->timestamp('created_at')->nullable(); // Tanggal dibuat
        });

        // Tabel sesi login
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // ID sesi
            $table->foreignId('user_id')->nullable()->index(); // Foreign key ke users
            $table->string('ip_address', 45)->nullable(); // IP address pengguna
            $table->text('user_agent')->nullable(); // Informasi browser/perangkat
            $table->longText('payload'); // Data sesi
            $table->integer('last_activity')->index(); // Terakhir aktif
        });
    }

    /**
     * Rollback migrasi (hapus semua tabel terkait).
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
