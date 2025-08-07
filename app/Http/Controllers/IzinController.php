<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Requests\StoreIzinRequest;
use Illuminate\Support\Facades\Storage; // <--- TAMBAHKAN INI

class IzinController extends Controller
{
    public function index()
    {
        // Mengambil semua izin yang diajukan oleh user yang sedang login
        // Diurutkan berdasarkan tanggal mulai terbaru
        $izins = Izin::where('user_id', Auth::id())
                      ->orderBy('start_date', 'desc')
                      ->orderBy('created_at', 'desc')
                      ->get();

        // Pastikan view yang dipanggil sesuai dengan lokasi file Anda, misal 'pegawai.izin.index'
        return view('pegawai.izin.index', compact('izins'));
    }

    public function create()
    {
        // Metode ini mungkin tidak lagi diperlukan jika form pengajuan ada di index
        // Namun, jika ada halaman terpisah untuk membuat, bisa tetap dipertahankan.
        return view('pegawai.izin.create');
    }

    // Menggunakan StoreIzinRequest untuk validasi
    public function store(StoreIzinRequest $request)
    {
        // Data sudah divalidasi oleh StoreIzinRequest.
        // Pastikan StoreIzinRequest juga sudah mencakup validasi untuk 'bukti_terlampir'.
        // Jika belum, Anda bisa menambahkannya di sana:
        // 'bukti_terlampir' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:2048', // Max 2MB

        // Hitung end_date berdasarkan start_date dan jumlah_hari
        $startDate = Carbon::parse($request->start_date);
        $jumlahHari = 0;

        if ($request->jenis_izin === 'Cuti Tahunan' || $request->jenis_izin === 'Cuti Sakit') {
            // Jika jumlah_hari_select ada (dari form), gunakan itu
            $jumlahHari = $request->input('jumlah_hari_select', 1);
        } elseif ($request->jenis_izin === 'Cuti karena Alasan Penting') {
            $jumlahHari = 1;
        } elseif ($request->jenis_izin === 'Cuti Melahirkan') {
            $jumlahHari = 30;
        }

        // Pastikan jumlahHari adalah integer dan lebih dari 0
        $jumlahHari = (int) $jumlahHari;
        if ($jumlahHari <= 0) {
            return redirect()->back()->with('error', 'Jumlah hari izin tidak valid.');
        }

        // end_date adalah start_date + (jumlah_hari - 1) hari
        $endDate = $startDate->copy()->addDays($jumlahHari - 1);

        // Cek apakah ada izin yang tumpang tindih untuk user ini
        $overlappingIzin = Izin::where('user_id', Auth::id())
                               ->where(function ($query) use ($startDate, $endDate) {
                                   $query->whereBetween('start_date', [$startDate, $endDate])
                                         ->orWhereBetween('end_date', [$startDate, $endDate])
                                         ->orWhere(function ($query) use ($startDate, $endDate) {
                                             $query->where('start_date', '<', $startDate)
                                                   ->where('end_date', '>', $endDate);
                                         });
                               })
                               ->first();

        if ($overlappingIzin) {
            return redirect()->back()->with('error', 'Anda sudah memiliki pengajuan izin yang tumpang tindih dengan tanggal ini.');
        }

        // Handle file upload
        $buktiPath = null;
        if ($request->hasFile('bukti_terlampir')) {
            $file = $request->file('bukti_terlampir');
            // Simpan file ke direktori 'public/izin_bukti'
            // Pastikan direktori 'public/izin_bukti' sudah ada atau dibuat
            $buktiPath = $file->store('izin_bukti', 'public');
        }

        // Simpan data izin
        $izin = new Izin();
        $izin->user_id = Auth::id();
        $izin->jenis_izin = $request->jenis_izin;
        $izin->start_date = $startDate->toDateString();
        $izin->end_date = $endDate->toDateString();
        $izin->jumlah_hari = $jumlahHari;
        $izin->alasan = $request->alasan;
        $izin->alamat_cuti = $request->alamat_cuti;
        $izin->status = 'Menunggu';
        $izin->bukti_path = $buktiPath; // <--- SIMPAN JALUR FILE DI SINI

        $izin->save();

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dikirim. Menunggu persetujuan.');
    }

    /**
     * Catatan: Method updateStatus ini tampaknya untuk admin.
     * Sebaiknya dipindahkan ke App\Http\Controllers\Admin\IzinController.php
     * agar pemisahan peran lebih jelas dan aman.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus($id, Request $request)
    {
        $izin = Izin::findOrFail($id);
        $izin->status = $request->status;
        $izin->save();

        // Jika izin disetujui, update atau buat record absensi
        if ($izin->status === 'Disetujui') {
            // Loop dari start_date sampai end_date untuk setiap hari izin
            $currentDate = Carbon::parse($izin->start_date);
            $endDate = Carbon::parse($izin->end_date);

            while ($currentDate->lte($endDate)) {
                Absensi::updateOrCreate(
                    ['user_id' => $izin->user_id, 'tanggal' => $currentDate->toDateString()],
                    ['keterangan' => 'Izin']
                );
                $currentDate->addDay();
            }
        }

        return redirect()->back()->with('success', 'Status izin diperbarui.');
    }
}
