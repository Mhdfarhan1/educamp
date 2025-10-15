<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaktuCountdown extends Model
{
    use HasFactory;

    protected $table = 'waktu_countdown';

    protected $fillable = [
        'judul_event',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    // (Opsional) agar tanggal otomatis dikonversi ke Carbon instance
    protected $dates = [
        'tanggal_mulai',
        'tanggal_selesai',
        'created_at',
        'updated_at',
    ];
}
