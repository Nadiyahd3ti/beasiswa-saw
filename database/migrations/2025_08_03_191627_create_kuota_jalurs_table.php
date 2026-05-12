<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('kuota_jalurs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalur')->unique();  // contoh: Prestasi, Reguler, dll
            $table->integer('kuota');               // jumlah kuota pendaftar
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuota_jalurs');
    }
};
