<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaLomba extends Model
{
    use HasFactory;

    protected $table = 'peserta_lomba';

    protected $fillable = [
        'id_user',
        'id_lomba',
        'asal_sekolah',
        'kategori_peserta',
        'nama_tim',
        'bukti_pendaftaran',
        'status',
    ];

    /**
     * Relasi ke tabel users (peserta)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Relasi ke tabel lomba
     */
    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }
}
