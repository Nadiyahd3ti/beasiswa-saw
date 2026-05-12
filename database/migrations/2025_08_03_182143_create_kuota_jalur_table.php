<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKuotaJalurTable extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel kuota_jalurs.
     */
    public function up()
    {
        Schema::create('kuota_jalurs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalur')->unique();
            $table->integer('kuota');
            $table->timestamps(); // Hapus jika kamu tidak ingin pakai created_at dan updated_at
        });
    }

    /**
     * Rollback migrasi dengan menghapus tabel kuota_jalurs.
     */
    public function down()
    {
        Schema::dropIfExists('kuota_jalurs'); // ❗ Nama tabel HARUS sama seperti saat create
    }
}
