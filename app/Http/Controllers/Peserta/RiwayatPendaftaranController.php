<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PesertaLomba;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Tambahkan () agar dapat memanggil query builder
        $pendaftaran = PesertaLomba::with('lomba')
            ->where('id_user', $user->id)
            ->latest()
            ->get();

        return view('peserta.riwayat.index', compact('pendaftaran'));
    }

    

}

