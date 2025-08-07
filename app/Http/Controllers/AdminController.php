<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Exports\RekapHarianExport;
use App\Exports\RekapBulananExport;
use App\Exports\RekapSemuaBulananExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin dengan absensi terbaru.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal');

        $query = Absensi::with('user')->latest();

        if ($tanggal) {
            $query->where('tanggal', $tanggal);
        }

        $absensis = $query->get();

        return view('admin.dashboard', compact('absensis', 'tanggal'));
    }

    /**
     * Menampilkan absensi hari ini untuk semua pegawai.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function absensiHariIni(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->format('Y-m-d'));
        $selectedUser = $request->input('user_id');

        $todayCarbon = Carbon::parse($tanggal)->startOfDay();
        $now = Carbon::now('Asia/Jakarta');
        $deadline = $todayCarbon->copy()->setTime(15, 30); // Batas waktu jam 15:30

        // Ambil semua user dengan role 'pegawai'
        $users = User::where('role', 'pegawai')->get();

        // Siapkan koleksi untuk menampung data gabungan
        $absensiHariIni = collect();

        // Iterasi setiap pegawai untuk memastikan semua muncul
        foreach ($users as $user) {
            // Ambil record absensi untuk user dan tanggal ini
            $absen = Absensi::where('user_id', $user->id)
                ->whereDate('tanggal', $todayCarbon)
                ->first();

            // Jika ada record absensi, gunakan itu.
            // Jika tidak ada, buat instance Absensi baru (dummy) untuk menggunakan accessor.
            if (!$absen) {
                $absen = new Absensi([
                    'user_id' => $user->id, // Penting untuk relasi
                    'tanggal' => $todayCarbon->toDateString(),
                    'jam_masuk' => null,
                    'jam_pulang' => null,
                    'latitude_masuk' => null, // Tambahkan ini agar tidak error di blade
                    'longitude_masuk' => null, // Tambahkan ini agar tidak error di blade
                    'latitude_pulang' => null, // Tambahkan ini agar tidak error di blade
                    'longitude_pulang' => null, // Tambahkan ini agar tidak error di blade
                    'status' => null,
                    'lama_terlambat' => null,
                    'keterangan' => null, // Biarkan null agar accessor yang menentukan
                ]);
                // Set relasi user secara manual untuk dummy model
                $absen->setRelation('user', $user);
            } else {
                // Pastikan relasi user sudah diload jika belum (opsional, tapi bagus untuk konsistensi)
                if (!$absen->relationLoaded('user')) {
                    $absen->load('user');
                }
            }

            // Tambahkan instance Absensi (baik yang dari DB atau dummy) ke koleksi
            $absensiHariIni->push($absen);
        }

        // Filter berdasarkan user jika ada
        if ($selectedUser) {
            $absensiHariIni = $absensiHariIni->filter(function($item) use ($selectedUser) {
                return $item->user->id == $selectedUser;
            });
        }

        // Urutkan berdasarkan nama user
        $absensiHariIni = $absensiHariIni->sortBy(function($item) {
            return $item->user->name;
        })->values(); // Reset keys setelah sort

        return view('admin.absensi-hari-ini', compact('absensiHariIni', 'users', 'tanggal'));
    }

    /**
     * Menampilkan rekap absensi bulanan untuk pegawai tertentu.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function rekap(Request $request)
    {
        $pegawaiId = $request->input('pegawai_id');
        $bulan = $request->input('bulan', now()->format('Y-m'));
        
        $users = User::where('role', 'pegawai')->get(); 

        $absensiBulanan = collect(); 
        $daysInMonth = 0;
        $tanggalMulai = null;

        if ($pegawaiId) {
            $tanggalMulai = Carbon::parse($bulan)->startOfMonth();
            $tanggalAkhir = Carbon::parse($bulan)->endOfMonth();
            $daysInMonth = $tanggalMulai->daysInMonth;

            $existingAbsensi = Absensi::where('user_id', $pegawaiId)
                                      ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalAkhir->toDateString()])
                                      ->get()
                                      ->mapWithKeys(function ($item) {
                                          return [$item->tanggal->format('Y-m-d') => $item];
                                      });

            $selectedUser = $users->firstWhere('id', $pegawaiId);

            for ($i = 0; $i < $daysInMonth; $i++) {
                $currentDate = $tanggalMulai->copy()->addDays($i);
                $currentDateString = $currentDate->toDateString();

                $absen = $existingAbsensi->get($currentDateString);

                if (!$absen) {
                    $absen = new Absensi([
                        'user_id' => $pegawaiId,
                        'tanggal' => $currentDateString,
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'latitude_masuk' => null,
                        'longitude_masuk' => null,
                        'latitude_pulang' => null,
                        'longitude_pulang' => null,
                        'status' => null,
                        'lama_terlambat' => null,
                        'keterangan' => null,
                    ]);
                    if ($selectedUser) {
                        $absen->setRelation('user', $selectedUser);
                    }
                } else {
                    if (!$absen->relationLoaded('user')) {
                        $absen->load('user');
                    }
                }
                $absensiBulanan->put($currentDateString, $absen);
            }
        }

        return view('admin.rekap', [
            'users' => $users,
            'absensi' => $absensiBulanan,
            'pegawaiId' => $pegawaiId,
            'bulan' => $bulan,
            'daysInMonth' => $daysInMonth,
            'tanggalMulai' => $tanggalMulai,
        ]);
    }

    /**
     * Mengekspor rekap absensi harian ke Excel.
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
     public function exportRekapBulanan(Request $request)
    {
        $pegawaiId = $request->input('pegawai_id');
        $bulan = $request->input('bulan');

        if (!$pegawaiId || !$bulan) {
            return redirect()->back()->with('error', 'Silakan pilih pegawai dan bulan terlebih dahulu.');
        }

        $pegawai = User::find($pegawaiId);
        if (!$pegawai) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        }

        $tanggalMulai = Carbon::parse($bulan)->startOfMonth();
        $tanggalAkhir = Carbon::parse($bulan)->endOfMonth();
        $daysInMonth = $tanggalMulai->daysInMonth;

        $existingAbsensi = Absensi::where('user_id', $pegawaiId)
                                 ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalAkhir->toDateString()])
                                 ->get()
                                 ->mapWithKeys(function ($item) {
                                     return [$item->tanggal->format('Y-m-d') => $item];
                                 });

        $absensiBulanan = collect();
        $tanggalList = [];

        for ($i = 0; $i < $daysInMonth; $i++) {
            $currentDate = $tanggalMulai->copy()->addDays($i);
            $currentDateString = $currentDate->toDateString();
            $tanggalList[] = $currentDateString;

            $absen = $existingAbsensi->get($currentDateString);

            if (!$absen) {
                $absen = new Absensi([
                    'user_id' => $pegawaiId,
                    'tanggal' => $currentDateString,
                    'jam_masuk' => null,
                    'jam_pulang' => null,
                    'latitude_masuk' => null,
                    'longitude_masuk' => null,
                    'latitude_pulang' => null,
                    'longitude_pulang' => null,
                    'status' => null,
                    'lama_terlambat' => null,
                    'keterangan' => null,
                ]);
                $absen->setRelation('user', $pegawai);
            } else {
                if (!$absen->relationLoaded('user')) {
                    $absen->load('user');
                }
            }
            $absensiBulanan->put($currentDateString, $absen);
        }

        $fileName = 'Rekap Absensi ' . $pegawai->name . ' - ' . Carbon::parse($bulan)->format('F Y') . '.xlsx';

        return Excel::download(new RekapBulananExport($pegawai, $absensiBulanan, $tanggalList, $bulan), $fileName);
    }

    /**
     * Menampilkan rekap absensi bulanan untuk semua pegawai.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function rekapSemua(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $tanggalAwal = Carbon::parse($bulan)->startOfMonth();
        $tanggalAkhir = Carbon::parse($bulan)->endOfMonth();

        $tanggalList = [];
        $period = Carbon::parse($tanggalAwal)->daysUntil($tanggalAkhir);
        foreach ($period as $date) {
            $tanggalList[] = $date->format('Y-m-d');
        }

        $users = User::where('role', 'pegawai')->get();

        $absensi = [];
        foreach ($users as $user) {
            $userAbsensiRecords = Absensi::where('user_id', $user->id)
                ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->tanggal->format('Y-m-d') => $item];
                });

            $absensi[$user->id] = [];

            foreach ($tanggalList as $tanggalString) {
                $currentDate = Carbon::parse($tanggalString);

                $absen = $userAbsensiRecords->get($tanggalString);

                if (!$absen) {
                    $absen = new Absensi([
                        'user_id' => $user->id,
                        'tanggal' => $tanggalString,
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'latitude_masuk' => null,
                        'longitude_masuk' => null,
                        'latitude_pulang' => null,
                        'longitude_pulang' => null,
                        'status' => null,
                        'lama_terlambat' => null,
                        'keterangan' => null,
                    ]);
                    $absen->setRelation('user', $user);
                }

                $absensi[$user->id][$tanggalString] = $absen;
            }
        }

        return view('admin.rekap-semua', compact('users', 'absensi', 'bulan', 'tanggalList'));
    }

    public function exportRekapSemuaBulanan(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));

        // Ambil semua pegawai dengan role 'pegawai'
        $users = User::where('role', 'pegawai')->get();

        $tanggalAwal = Carbon::parse($bulan)->startOfMonth();
        $tanggalAkhir = Carbon::parse($bulan)->endOfMonth();
        $daysInMonth = $tanggalAwal->daysInMonth;

        $absensiData = []; // Untuk menampung data absensi per user per tanggal
        $tanggalList = []; // Untuk daftar tanggal dalam bulan

        // Isi tanggalList
        for ($i = 0; $i < $daysInMonth; $i++) {
            $currentDate = $tanggalAwal->copy()->addDays($i);
            $tanggalList[] = $currentDate->toDateString();
        }

        foreach ($users as $user) {
            $userAbsensiRecords = Absensi::where('user_id', $user->id)
                ->whereBetween('tanggal', [$tanggalAwal->toDateString(), $tanggalAkhir->toDateString()])
                ->get()
                ->keyBy(function ($item) {
                    return $item->tanggal->format('Y-m-d');
                });

            $absensiData[$user->id] = [];

            foreach ($tanggalList as $tanggalString) {
                $absen = $userAbsensiRecords->get($tanggalString);

                if (!$absen) {
                    // Buat dummy Absensi jika tidak ada data
                    $absen = new Absensi([
                        'user_id' => $user->id,
                        'tanggal' => $tanggalString,
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'latitude_masuk' => null,
                        'longitude_masuk' => null,
                        'latitude_pulang' => null,
                        'longitude_pulang' => null,
                        'status' => null,
                        'lama_terlambat' => null,
                        'keterangan' => null,
                    ]);
                    $absen->setRelation('user', $user); // Set relasi user untuk dummy
                }
                $absensiData[$user->id][$tanggalString] = $absen;
            }
        }

        $fileName = 'Rekap Absensi Semua Pegawai - ' . Carbon::parse($bulan)->format('F Y') . '.xlsx';

        // Panggil kelas export yang baru
        return Excel::download(new RekapSemuaBulananExport($users, $absensiData, $tanggalList, $bulan), $fileName);
    }
}
