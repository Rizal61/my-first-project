<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekapBulananExport implements FromView, ShouldAutoSize
{
    protected $pegawai;
    protected $absensi;
    protected $tanggalList;
    protected $bulan; // <-- Properti ini harus ditambahkan

    public function __construct($pegawai, $absensi, $tanggalList, $bulan)
    {
        $this->pegawai = $pegawai;
        $this->absensi = $absensi;
        $this->tanggalList = $tanggalList;
        $this->bulan = $bulan; // <-- Pastikan ini ada di konstruktor
    }

    public function view(): View
    {
        return view('rekap.exports.rekap-bulanan', [
            'pegawai' => $this->pegawai,
            'absensi' => $this->absensi,
            'tanggalList' => $this->tanggalList,
            'bulan' => $this->bulan,
        ]);
    }
}