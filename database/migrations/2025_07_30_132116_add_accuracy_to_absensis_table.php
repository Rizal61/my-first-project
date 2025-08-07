<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Tambahkan kolom accuracy_masuk setelah longitude_masuk
            $table->double('accuracy_masuk')->nullable()->after('longitude_masuk');
            // Tambahkan kolom accuracy_pulang setelah longitude_pulang
            $table->double('accuracy_pulang')->nullable()->after('longitude_pulang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Hapus kolom accuracy_masuk dan accuracy_pulang jika migrasi di-rollback
            $table->dropColumn('accuracy_masuk');
            $table->dropColumn('accuracy_pulang');
        });
    }
};