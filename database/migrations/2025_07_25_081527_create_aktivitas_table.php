<?php

// database/migrations/xxxx_xx_xx_create_aktivitas_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAktivitasTable extends Migration
{
    public function up()
    {
        Schema::create('aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('kegiatan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('aktivitas');
    }
}
