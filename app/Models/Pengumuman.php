<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'isi',
        'tanggal_pengumuman',
        'file_tambahan',
    ];

    /**
     * Format tanggal agar tampil lebih rapi (opsional)
     */
    public function getTanggalFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_pengumuman)
            ->translatedFormat('d F Y');
    }
}
