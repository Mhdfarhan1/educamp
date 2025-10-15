<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';

    protected $fillable = [
        'id_lomba',
        'id_peserta',
        'aspek',
        'skor',
        'komentar',
    ];

    /**
     * Relasi ke tabel lomba
     */
    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }

    /**
     * Relasi ke tabel peserta_lomba
     */
    public function peserta()
    {
        return $this->belongsTo(PesertaLomba::class, 'id_peserta');
    }

    
}
