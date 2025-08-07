<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle; // Opsional: untuk nama sheet

class RekapSemuaBulananExport implements FromView, ShouldAutoSize, WithTitle
{
    protected $users;
    protected $absensi;
    protected $tanggalList;
    protected $bulan;

    public function __construct($users, $absensi, $tanggalList, $bulan)
    {
        $this->users = $users;
        $this->absensi = $absensi;
        $this->tanggalList = $tanggalList;
        $this->bulan = $bulan;
    }

    public function view(): View
    {
        // View khusus untuk ekspor rekap semua pegawai
        return view('rekap.exports.rekap-semua-bulanan', [
            'users' => $this->users,
            'absensi' => $this->absensi,
            'tanggalList' => $this->tanggalList,
            'bulan' => $this->bulan,
        ]);
    }

    /**
     * Opsional: Menetapkan nama sheet di Excel
     * @return string
     */
    public function title(): string
    {
        return 'Rekap ' . \Carbon\Carbon::parse($this->bulan)->isoFormat('MMMM YYYY');
    }
}