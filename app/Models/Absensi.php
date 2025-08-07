<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Izin; // PENTING: Pastikan model Izin diimport jika digunakan

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status', // 'Tepat Waktu', 'Terlambat'
        'lama_terlambat', // dalam menit
        'keterangan', // 'Hadir', 'Izin', 'Tidak Hadir'
        'latitude_masuk',
        'longitude_masuk',
        'accuracy_masuk',
        'latitude_pulang',
        'longitude_pulang',
        'accuracy_pulang'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime',
        //'jam_pulang' => 'datetime',
    ];

    /**
     * Definisikan relasi dengan model User.
     * Absensi ini dimiliki oleh satu User.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor untuk mendapatkan keterangan absensi yang ditampilkan.
     * Termasuk logika untuk hari ini, hari yang akan datang, dan hari sebelumnya,
     * serta mempertimbangkan hari libur (weekend) dan izin.
     *
     * @return string
     */
    public function getKeteranganDisplayAttribute()
    {
        $tanggal = \Carbon\Carbon::parse($this->tanggal);
        $now = \Carbon\Carbon::now('Asia/Jakarta');

        // 1. Cek Hari Libur (Weekend) - Ini harus diprioritaskan di atas semua kondisi lain
        if ($tanggal->isWeekend()) {
            return 'Weekend';
        }

        // 2. Cek Izin yang Disetujui
        // Periksa apakah ada izin yang disetujui untuk user ini pada tanggal ini
        $izin = Izin::where('user_id', $this->user_id)
                     ->where('status', 'Disetujui')
                     ->whereDate('start_date', '<=', $tanggal)
                     ->whereDate('end_date', '>=', $tanggal)
                     ->first();
        if ($izin) {
            return 'Izin';
        }

        // 3. Untuk hari yang akan datang (belum terjadi)
        if ($tanggal->isFuture()) {
            return '-'; // Belum ada data absensi untuk masa depan
        }

        // 4. Untuk hari ini
        if ($tanggal->isToday()) {
            // Jika ada jam masuk (berarti sudah absen), langsung Hadir atau Pending
            if ($this->jam_masuk) {
                return $this->jam_pulang ? 'Hadir' : 'Pending';
            }
            // Jika belum absen sama sekali dan sudah lewat jam pulang (misal 15:30)
            if ($now->gte(Carbon::createFromTime(15, 30))) {
                return 'Tidak Hadir';
            }
            return '-'; // Belum absen dan belum lewat deadline
        }

        // 5. Untuk hari-hari sebelumnya (past dates) yang bukan weekend atau izin
        // Jika ada jam masuk DAN jam pulang, maka Hadir
        if ($this->jam_masuk && $this->jam_pulang) {
            return 'Hadir';
        }
        // Jika tidak ada jam masuk DAN/ATAU tidak ada jam pulang untuk tanggal lampau, maka Tidak Hadir
        return 'Tidak Hadir';
    }

    /**
     * Accessor untuk mendapatkan status ketepatan waktu (Tepat Waktu/Terlambat).
     * Ini akan membaca dari kolom 'status' di database.
     *
     * @return string|null
     */
    public function getStatusDisplayAttribute()
    {
        // Jika belum absen masuk, tidak ada status waktu
        if (!$this->jam_masuk) {
            return null;
        }

        // Langsung gunakan nilai dari kolom 'status' di database.
        // Ini adalah sumber kebenaran utama untuk status ketepatan waktu.
        // Tidak perlu cek keterangan_display di sini, karena status ketepatan waktu
        // adalah hal yang berbeda dengan keterangan absensi (Hadir, Izin, Pending).
        return $this->status;
    }

    /**
     * Accessor untuk mendapatkan durasi keterlambatan dalam format yang mudah dibaca.
     * Ini akan membaca dari kolom 'lama_terlambat' di database.
     *
     * @return string|null
     */
    public function getLamaTerlambatDisplayAttribute()
    {
        // Hanya tampilkan jika status dari database adalah 'Terlambat'
        // DAN ada nilai di kolom 'lama_terlambat'
        if ($this->status === 'Terlambat' && $this->lama_terlambat !== null) {
            $totalMinutes = $this->lama_terlambat;

            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;

            $display = [];
            if ($hours > 0) {
                $display[] = $hours . ' jam';
            }
            if ($minutes > 0) {
                $display[] = $minutes . ' menit';
            }

            if (empty($display)) {
                return '0 menit'; // Jika totalMinutes 0 atau kurang dari 1 menit
            }

            return implode(' ', $display);
        }
        return null; // Jika status bukan terlambat atau lama_terlambat null
    }
}
