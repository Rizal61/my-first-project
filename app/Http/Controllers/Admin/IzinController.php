<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Izin;
use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use PDF; // Import facade PDF dari DomPDF

class IzinController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tanggal mulai filter dari request, defaultnya hari ini
        $startDateFilter = $request->input('start_date_filter', now()->toDateString()); // Mengubah dari 'tanggal' ke 'start_date_filter'
        // Ambil user_id dari request
        $userIdFilter = $request->input('user_id');

        // Query dasar untuk pengajuan izin
        $query = Izin::with('user');

        // Filter berdasarkan tanggal mulai izin
        if ($startDateFilter) {
            $query->whereDate('start_date', $startDateFilter); // Mengubah dari 'tanggal' ke 'start_date'
        }

        // Filter berdasarkan user_id jika ada
        if ($userIdFilter) {
            $query->where('user_id', $userIdFilter);
        }

        // Urutkan hasil berdasarkan tanggal mulai terbaru, lalu berdasarkan waktu pembuatan
        $izins = $query->orderBy('start_date', 'desc') // Mengubah dari 'tanggal' ke 'start_date'
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Ambil semua user untuk dropdown filter
        $users = User::orderBy('name')->get();

        // Kirim data ke view
        return view('admin.izin.index', [
            'izins' => $izins,
            'users' => $users,
            'start_date_filter' => $startDateFilter, // Mengubah dari 'tanggalFilter' ke 'start_date_filter'
            'userIdFilter' => $userIdFilter,
        ]);
    }

    public function terima($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->status = 'Disetujui';
        $izin->save();

        // Simpan juga ke tabel absensi untuk setiap hari dalam rentang izin
        $currentDate = Carbon::parse($izin->start_date);
        $endDate = Carbon::parse($izin->end_date);

        while ($currentDate->lte($endDate)) {
            Absensi::updateOrCreate(
                [
                    'user_id' => $izin->user_id,
                    'tanggal' => $currentDate->toDateString(),
                ],
                [
                    'keterangan' => 'Izin',
                    'jam_masuk' => null,
                    'jam_pulang' => null,
                ]
            );
            $currentDate->addDay(); // Lanjut ke hari berikutnya
        }

        return redirect()->back()->with('success', 'Pengajuan izin disetujui.');
    }

    public function tolak($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->status = 'Ditolak';
        $izin->save();

        // Opsional: Jika status diubah dari "Disetujui" menjadi "Ditolak",
        // kamu mungkin ingin menghapus entri "Izin" di tabel absensi.
        // Absensi::where('user_id', $izin->user_id)
        //          ->whereBetween('tanggal', [$izin->start_date, $izin->end_date])
        //          ->delete();

        return back()->with('success', 'Izin ditolak.');
    }

    /**
     * Menghasilkan surat izin dalam format PDF.
     *
     * @param  \App\Models\Izin  $izin
     * @return \Illuminate\Http\Response
     */
    public function exportSuratIzin(Izin $izin)
    {
        // Pastikan izin sudah disetujui sebelum bisa diekspor ke PDF
        if ($izin->status !== 'Disetujui') {
            return redirect()->back()->with('error', 'Surat izin hanya bisa diekspor ke PDF jika statusnya Disetujui.');
        }

        // Load view Blade yang akan dijadikan konten PDF
        // Pastikan view 'admin.izin.surat-izin-template' ada dan siap menerima variabel $izin
        $pdf = PDF::loadView('admin.izin.surat-izin-template', compact('izin'));

        // Atur nama file PDF yang akan diunduh
        // Menggunakan start_date untuk nama file
        $fileName = 'Surat_Izin_' . $izin->user->name . '_' . Carbon::parse($izin->start_date)->format('Ymd') . '.pdf';

        // Unduh PDF
        return $pdf->download($fileName);
    }
}
