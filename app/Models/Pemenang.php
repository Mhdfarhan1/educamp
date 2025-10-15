<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemenang extends Model
{
    use HasFactory;

    protected $table = 'pemenang';

    protected $fillable = [
        'id_lomba',
        'id_peserta',
        'peringkat',
        'sertifikat',
    ];

    /**
     * Relasi ke tabel lomba
     */
    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }

    /**
     * Relasi ke tabel peserta lomba
     */
    public function peserta()
    {
        return $this->belongsTo(PesertaLomba::class, 'id_peserta');
    }
}
