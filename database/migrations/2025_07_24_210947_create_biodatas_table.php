<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('biodatas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nim')->unique();
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('agama');
            $table->string('kewarganegaraan');
            $table->text('alamat_domisili');
            $table->text('alamat_ktp');
            $table->string('no_telp');
            $table->string('email');
            $table->string('semester');
            $table->string('nama_instansi');
            $table->string('jurusan');
            $table->decimal('ipk', 3, 2)->nullable();
            $table->year('tahun_lulus');
            $table->string('nama_ayah');
            $table->string('pekerjaan_ayah');
            $table->bigInteger('penghasilan_ayah')->nullable();
            $table->string('nama_ibu');
            $table->string('pekerjaan_ibu');
            $table->bigInteger('penghasilan_ibu')->nullable();
            $table->integer('jumlah_tanggungan')->nullable();
            $table->string('no_telp_orangtua');
            $table->text('pengalaman_organisasi')->nullable();
            $table->text('prestasi')->nullable();
            $table->text('minat_bakat')->nullable();
            $table->text('tujuan_beasiswa');
            $table->text('rencana_setelah_lulus');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biodatas');
    }
};