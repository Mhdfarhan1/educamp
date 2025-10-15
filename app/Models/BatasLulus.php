<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatasLulus extends Model
{
    use HasFactory;

    protected $table = 'batas_lulus';

    protected $fillable = [
        'id_lomba',
        'skor_minimum',
    ];

    /**
     * Relasi ke lomba
     */
    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba');
    }
}
