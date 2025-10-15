<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    use HasFactory;

    protected $table = 'sertifikats';

    protected $fillable = [
        'id_peserta',
        'id_lomba',
        'nama_file',
        'tanggal_cetak',
    ];

    // Relasi ke Peserta
    public function peserta()
    {
        return $this->belongsTo(\App\Models\PesertaLomba::class, 'id_peserta');
    }

    // Relasi ke Lomba
    public function lomba()
    {
        return $this->belongsTo(\App\Models\Lomba::class, 'id_lomba');
    }
}
