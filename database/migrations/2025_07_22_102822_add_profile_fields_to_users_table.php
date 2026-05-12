<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom 'avatar' jika belum ada
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('email');
            }

            // Contoh tambahan (jika kamu ingin menambah kolom lain)
            // if (!Schema::hasColumn('users', 'bio')) {
            //     $table->text('bio')->nullable()->after('avatar');
            // }
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom hanya jika memang ada
            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }

            // if (Schema::hasColumn('users', 'bio')) {
            //     $table->dropColumn('bio');
            // }
        });
    }
};
