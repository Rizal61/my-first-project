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
        // Tambah kolom 'status' setelah 'jam_pulang'
        $table->string('status')->nullable()->after('jam_pulang');

        // Pindahkan kolom 'keterangan' setelah 'status'
        $table->string('keterangan')->nullable()->after('status')->change();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
        // Kembalikan perubahan jika dibatalkan
        $table->dropColumn('status');

        // Tidak bisa mengubah posisi kolom 'keterangan' kembali secara otomatis
        // tapi bisa diatur ulang jika perlu
    });
    }
};
