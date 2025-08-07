<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Izin; // Import model Izin
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    // --- KONFIGURASI LOKASI KANTOR ---
    // GANTI DENGAN KOORDINAT ASLI
    private const OFFICE_LOCATIONS = [
        [
            'latitude'  => -7.807191952420341,
            'longitude' => 112.04316686937189,
            'name'      => 'Kantor Pusat DPMPTSP Kab. Kediri'
        ],
        [
            // Tambahkan lokasi kedua di sini
            'latitude'  => -7.8080450381681095,
            'longitude' => 112.04088872520711,
            'name'      => 'Kantor Cabang Baru' // Ganti dengan nama kantor yang sebenarnya
        ],
        // Tambahkan lokasi lain jika diperlukan
    ];
    
    private const MAX_DISTANCE_METERS = 100; 
    private const MAX_ACCURACY_METERS = 50;

    private const ABSEN_PULANG_BATAS = '19:00:00';

    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta'); // Gunakan Carbon untuk mendapatkan tanggal dan waktu saat ini

        $absenHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $now->toDateString())
            ->first();

        // --- START: Pengecekan Izin yang Disetujui untuk tampilan ---
        // Cek apakah ada izin yang disetujui yang mencakup hari ini
        $izinDisetujui = Izin::where('user_id', $user->id)
            ->where('status', 'Disetujui')
            ->whereDate('start_date', '<=', $now->toDateString()) // Tanggal mulai izin <= hari ini
            ->whereDate('end_date', '>=', $now->toDateString())   // Tanggal selesai izin >= hari ini
            ->exists(); // Gunakan exists() karena kita hanya butuh tahu apakah ada atau tidak
        // --- END: Pengecekan Izin yang Disetujui untuk tampilan ---

        return view('absensi.index', compact('absenHariIni', 'izinDisetujui')); // Kirim izinDisetujui ke view
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');

        // Cek jika hari ini Sabtu atau Minggu
        if ($now->isWeekend()) {
            return redirect()->back()->with('error', 'Tidak dapat melakukan absensi di hari libur (Sabtu/Minggu).');
        }

        // --- START: Pengecekan Izin yang Disetujui ---
        $izinDisetujui = Izin::where('user_id', $user->id)
            ->where('status', 'Disetujui')
            ->whereDate('start_date', '<=', $now->toDateString())
            ->whereDate('end_date', '>=', $now->toDateString())
            ->exists();

        if ($izinDisetujui) {
            return redirect()->back()->with('error', 'Anda memiliki pengajuan izin yang sudah disetujui untuk hari ini. Absensi tidak diperlukan.');
        }
        // --- END: Pengecekan Izin yang Disetujui ---

        // Validasi input latitude, longitude, dan accuracy
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy'  => 'required|numeric|min:0',
        ]);

        $userLatitude = (float) $request->input('latitude');
        $userLongitude = (float) $request->input('longitude');
        $userAccuracy = (float) $request->input('accuracy');

        // Validasi Akurasi GPS
        if ($userAccuracy > self::MAX_ACCURACY_METERS) {
            return redirect()->back()->with('error', 'Akurasi lokasi GPS terlalu rendah (' . round($userAccuracy, 2) . ' meter). Mohon coba lagi di area terbuka.');
        }

        // --- START: Validasi Jarak dari Semua Lokasi Kantor ---
        $isWithinOffice = false;
        $closestDistance = PHP_INT_MAX; // Inisialisasi jarak terdekat dengan nilai yang sangat besar

        foreach (self::OFFICE_LOCATIONS as $office) {
            $distance = $this->calculateDistance(
                $office['latitude'],
                $office['longitude'],
                $userLatitude,
                $userLongitude
            );

            // Cari jarak terdekat
            if ($distance < $closestDistance) {
                $closestDistance = $distance;
            }

            // Cek apakah user berada di salah satu lokasi kantor
            if ($distance <= self::MAX_DISTANCE_METERS) {
                $isWithinOffice = true;
                break; // Hentikan perulangan jika sudah menemukan lokasi yang cocok
            }
        }

        // Jika pegawai tidak berada di salah satu lokasi kantor, tolak absensi
        if (!$isWithinOffice) {
            return redirect()->back()->with('error', 'Anda berada ' . round($closestDistance, 2) . ' meter dari lokasi kantor terdekat. Absensi hanya bisa dilakukan di area kantor.');
        }
        // --- END: Validasi Jarak dari Semua Lokasi Kantor ---

        $absen = Absensi::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $now->toDateString(),
        ]);

            // Jam masuk
        if (!$absen->jam_masuk) {
            $absen->jam_masuk = $now->toDateTimeString();

            $batasMasuk = Carbon::createFromTimeString('07:16:00', 'Asia/Jakarta');
            $jamMasuk = Carbon::parse($absen->jam_masuk);

            if ($jamMasuk->gt($batasMasuk)) {
                $absen->status = 'Terlambat';
                $lamaTerlambatMenit = abs($jamMasuk->diffInMinutes($batasMasuk));
                $absen->lama_terlambat = $lamaTerlambatMenit;
            } else {
                $absen->status = 'Tepat Waktu';
                $absen->lama_terlambat = null;
            }

            $absen->latitude_masuk = $userLatitude;
            $absen->longitude_masuk = $userLongitude;
            $absen->accuracy_masuk = $userAccuracy;
        }
        // Jam pulang
        elseif (!$absen->jam_pulang) {
            $batasPulang = Carbon::createFromTimeString(self::ABSEN_PULANG_BATAS, 'Asia/Jakarta');
            
            if ($now->greaterThan($batasPulang)) {
                return redirect()->back()->with('error', 'Waktu absen pulang telah berakhir (pukul 19:00). Anda tidak dapat melakukan absensi pulang.');
            }

            $absen->jam_pulang = $now->toDateTimeString();
            $absen->latitude_pulang = $userLatitude;
            $absen->longitude_pulang = $userLongitude;
            $absen->accuracy_pulang = $userAccuracy;
        }

        // Tetapkan keterangan Hadir jika sudah absen pulang
        if ($absen->jam_masuk && $absen->jam_pulang) {
            $absen->keterangan = 'Hadir';
        }

        $absen->save();

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }

    /**
     * Fungsi untuk menghitung jarak antara dua titik koordinat (Haversine formula).
     *
     * @param float $lat1 Latitude titik 1
     * @param float $lon1 Longitude titik 1
     * @param float $lat2 Latitude titik 2
     * @param float $lon2 Longitude titik 2
     * @return float Jarak dalam meter
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c; // Jarak dalam meter

        return $distance;
    }

    /**
     * Menampilkan rekap absensi pegawai yang sedang login, dengan filter bulan.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function rekapPegawai(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now('Asia/Jakarta');

        // Ambil bulan dan tahun dari request, default ke bulan dan tahun saat ini
        $selectedBulan = $request->input('bulan', $now->format('Y-m')); // Format YYYY-MM

        // Parse bulan dan tahun dari input
        try {
            $tanggalMulai = Carbon::createFromFormat('Y-m', $selectedBulan, 'Asia/Jakarta')->startOfMonth();
        } catch (\Exception $e) {
            // Fallback jika format tidak valid
            $tanggalMulai = $now->copy()->startOfMonth();
            $selectedBulan = $now->format('Y-m');
        }
        $daysInMonth = $tanggalMulai->daysInMonth;
        $tanggalAkhir = $tanggalMulai->copy()->endOfMonth();

        // Ambil semua absensi untuk user dan bulan yang dipilih
        $absensiRecords = Absensi::where('user_id', $user->id)
                                 ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalAkhir->toDateString()])
                                 ->get();

        // Ubah koleksi absensi menjadi associative array dengan tanggal sebagai kunci
        $absensi = $absensiRecords->keyBy(function($item) {
            return Carbon::parse($item->tanggal)->format('Y-m-d');
        });

        return view('absensi.rekap_pegawai', compact(
            'absensi',
            'selectedBulan',
            'tanggalMulai',
            'daysInMonth'
        ));
    }
}
