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
            // Hapus kolom latitude dan longitude yang lama jika sudah ada
            // Pastikan kolom ini sudah tidak digunakan lagi atau data sudah dimigrasi
            // Ubah 'absensi' menjadi 'absensis' di sini juga
            if (Schema::hasColumn('absensis', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('absensis', 'longitude')) {
                $table->dropColumn('longitude');
            }

            // Tambahkan kolom baru untuk lokasi masuk
            $table->decimal('latitude_masuk', 10, 7)->nullable()->after('keterangan');
            $table->decimal('longitude_masuk', 10, 7)->nullable()->after('latitude_masuk');

            // Tambahkan kolom baru untuk lokasi pulang
            $table->decimal('latitude_pulang', 10, 7)->nullable()->after('longitude_masuk');
            $table->decimal('longitude_pulang', 10, 7)->nullable()->after('latitude_pulang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn([
                'latitude_masuk',
                'longitude_masuk',
                'latitude_pulang',
                'longitude_pulang'
            ]); 
        });
    }
};
