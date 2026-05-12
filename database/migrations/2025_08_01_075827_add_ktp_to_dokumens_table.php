<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKtpToDokumensTable extends Migration
{
    public function up()
    {
        Schema::table('dokumens', function (Blueprint $table) {
            if (!Schema::hasColumn('dokumens', 'ktp')) {
                $table->string('ktp')->nullable()->after('transkrip_nilai');
            }
        });
    }

    public function down()
    {
        Schema::table('dokumens', function (Blueprint $table) {
            if (Schema::hasColumn('dokumens', 'ktp')) {
                $table->dropColumn('ktp');
            }
        });
    }
}
