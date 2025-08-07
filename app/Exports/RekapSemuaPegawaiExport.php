<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class RekapSemuaPegawaiExport implements FromView
{
    public function view(): View
    {
        $bulan = request()->input('bulan', now()->format('Y-m'));
        $tanggalAwal = Carbon::parse($bulan)->startOfMonth();
        $tanggalAkhir = Carbon::parse($bulan)->endOfMonth();

        $users = User::where('role', 'pegawai')->get();

        $rekap = $users->map(function ($user) use ($tanggalAwal, $tanggalAkhir) {
            $absensi = $user->absensi()
                            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                            ->get();

            return [
                'nama' => $user->name,
                'hadir' => $absensi->where('keterangan', 'Hadir')->count(),
                'izin' => $absensi->where('keterangan', 'Izin')->count(),
                'tidak_hadir' => $absensi->where('keterangan', 'Tidak Hadir')->count(),
            ];
        });

        return view('rekap.exports.semua-pegawai', [
            'rekap' => $rekap,
            'bulan' => $bulan
        ]);
    }
}

