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
            // Menambahkan kolom lama_terlambat sebagai integer (untuk menyimpan menit)
            // Kolom ini akan bernilai null jika status bukan 'Terlambat'
            $table->integer('lama_terlambat')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Menghapus kolom lama_terlambat jika migrasi di-rollback
            $table->dropColumn('lama_terlambat');
        });
    }
};
