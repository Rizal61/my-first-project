<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Exports\RekapBulananExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;

// Import Controller untuk Pegawai
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\IzinController; // Ini IzinController untuk pegawai

// Import Controller untuk Admin
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\IzinController as AdminIzinController; // Alias untuk IzinController admin
use App\Http\Controllers\Admin\PegawaiController; // Pastikan ini juga diimpor jika digunakan

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'pegawai'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// --- ROUTE UNTUK PEGAWAI ---
Route::middleware(['auth', 'pegawai'])->group(function () {
    // Absensi Pegawai
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi/rekap', [AbsensiController::class, 'rekapPegawai'])->name('absensi.rekapPegawai');

    // Izin Pegawai (Menggunakan App\Http\Controllers\IzinController)
    Route::get('/izin', [IzinController::class, 'index'])->name('izin.index');
    Route::post('/izin', [IzinController::class, 'store'])->name('izin.store');
});


// --- ROUTE UNTUK ADMIN ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin dan Rekap Absensi
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/rekap', [AdminController::class, 'rekap'])->name('rekap');
    Route::get('/rekap-semua', [AdminController::class, 'rekapSemua'])->name('rekap.semua');
    Route::get('/absensi-hari-ini', [AdminController::class, 'absensiHariIni'])->name('absensiHariIni');
    Route::get('/rekap-bulanan/export', [AdminController::class, 'exportRekapBulanan'])->name('rekap.bulanan.export');

    Route::get('/rekap-semua/export-bulanan', [AdminController::class, 'exportRekapSemuaBulanan'])->name('rekap.semua.export.bulanan');


    // Kelola Pegawai (Menggunakan App\Http\Controllers\Admin\PegawaiController)
    Route::resource('pegawai', PegawaiController::class);

    // Kelola Izin (Menggunakan App\Http\Controllers\Admin\IzinController)
    Route::get('/izin', [AdminIzinController::class, 'index'])->name('izin.index');
    Route::post('/izin/{id}/terima', [AdminIzinController::class, 'terima'])->name('izin.terima');
    Route::post('/izin/{id}/tolak', [AdminIzinController::class, 'tolak'])->name('izin.tolak');
    // Route untuk export surat izin - MENGGUNAKAN ADMINIZINCONTROLLER
    Route::get('/izin/{izin}/export-surat', [AdminIzinController::class, 'exportSuratIzin'])->name('izin.export-surat');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');
});

// Di routes/web.php
Route::get('/admin/test-write-file', [App\Http\Controllers\AdminController::class, 'testWriteFile']);