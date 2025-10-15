<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // jika ingin bisa login
use Illuminate\Notifications\Notifiable;

class Pendaftaran extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tabel yang digunakan
    protected $table = 'pendaftaran';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'password',
        'status',
    ];

    // Sembunyikan kolom saat dikembalikan sebagai array/JSON
    protected $hidden = [
        'password',
    ];

    // Tipe data khusus
    protected $casts = [
        'email_verified_at' => 'datetime', // optional jika pakai verifikasi email
    ];
}
