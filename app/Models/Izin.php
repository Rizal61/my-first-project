<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Izin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_izin',
        'start_date',
        'end_date',
        'jumlah_hari',
        'alasan',
        'alamat_cuti',
        'status',
        'bukti_path', // <--- TAMBAHKAN INI UNTUK MENGIZINKAN MASS ASSIGNMENT
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
