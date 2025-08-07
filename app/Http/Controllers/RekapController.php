<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\RekapSemuaPegawaiExport;
use Maatwebsite\Excel\Facades\Excel;

class RekapController extends Controller
{
    public function export(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        return Excel::download(new RekapSemuaPegawaiExport, "rekap-semua-pegawai-{$bulan}.xlsx");
    }
}
