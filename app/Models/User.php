<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\PesertaLomba;



class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Otomatis hash password
    public function setPasswordAttribute($value)
    {
        // Pastikan ini tidak double hash
        if (!empty($value)) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    // Relasi ke tabel peserta_lomba
    public function pesertaLomba()
    {
        return $this->hasMany(PesertaLomba::class, 'id_user');
    }
}
