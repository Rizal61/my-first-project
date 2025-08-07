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
        Schema::table('izins', function (Blueprint $table) {
            // Hapus kolom 'tanggal' jika memang ingin diganti dengan start_date dan end_date
            // Pastikan kolom 'tanggal' ada sebelum mencoba menghapusnya
            if (Schema::hasColumn('izins', 'tanggal')) {
                $table->dropColumn('tanggal');
            }

            // Tambahkan kolom baru sebagai NULLABLE terlebih dahulu untuk menghindari error
            $table->date('start_date')->nullable()->after('jenis_izin'); // Setelah jenis_izin
            $table->date('end_date')->nullable()->after('start_date');
            $table->integer('jumlah_hari')->nullable()->after('end_date');
            $table->text('alamat_cuti')->nullable()->after('alasan'); // Setelah alasan
        });

        // Opsional: Jika kamu ingin mengisi data start_date, end_date, jumlah_hari
        // dari data lama setelah migrasi berhasil, kamu bisa menambahkan
        // logika di sini atau di migrasi terpisah.
        // Contoh:
        // \App\Models\Izin::whereNull('start_date')->get()->each(function ($izin) {
        //     // Logika untuk mengisi start_date, end_date, jumlah_hari dari data lama
        //     // Misalnya, jika ada kolom 'tanggal_lama'
        //     // $izin->start_date = $izin->tanggal_lama;
        //     // $izin->end_date = $izin->tanggal_lama; // Atau hitung berdasarkan default hari
        //     // $izin->jumlah_hari = 1; // Default 1 hari
        //     // $izin->save();
        // });

        // Jika kolom-kolom ini harus NOT NULL, kamu bisa menambahkan migrasi lain
        // setelah data diisi, atau menambahkan alter table di sini
        // setelah memastikan semua data lama sudah diisi dengan nilai yang valid.
        // Namun, untuk saat ini, biarkan nullable dulu agar migrasi berhasil.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            // Hapus kolom yang baru ditambahkan saat rollback
            $table->dropColumn(['start_date', 'end_date', 'jumlah_hari', 'alamat_cuti']);

            // Jika kamu menghapus 'tanggal' di atas, kamu mungkin ingin menambahkannya kembali di sini
            // $table->date('tanggal')->nullable();
        });
    }
};
