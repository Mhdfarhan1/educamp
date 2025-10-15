<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Lomba extends Model
{
    use HasFactory;

    protected $table = 'lomba';

    protected $fillable = [
        'nama_lomba',
        'kategori',
        'deskripsi',
        'tanggal_pendaftaran_mulai',
        'tanggal_pendaftaran_selesai',
        'tanggal_mulai',
        'tanggal_selesai',
        'tempat',
        'status',
        'id_panitia',
    ];

    /**
     * Cast tanggal menjadi Carbon instance
     */
    protected $casts = [
        'tanggal_pendaftaran_mulai' => 'datetime',
        'tanggal_pendaftaran_selesai' => 'datetime',
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke model User (Panitia)
     */
    public function panitia()
    {
        return $this->belongsTo(User::class, 'id_panitia');
    }
}
