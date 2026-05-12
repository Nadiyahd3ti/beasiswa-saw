<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeSlipGajiNullableOnDokumensTable extends Migration
{
    public function up()
    {
        Schema::table('dokumens', function (Blueprint $table) {
            $table->string('slip_gaji')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('dokumens', function (Blueprint $table) {
            $table->string('slip_gaji')->nullable(false)->change();
        });
    }
}
