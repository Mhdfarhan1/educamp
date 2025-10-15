<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PesertaController extends Controller
{
    // Menampilkan daftar peserta
    public function index()
    {
        $peserta = User::where('role', 'peserta')->get();
        return view('admin.peserta.index', compact('peserta'));
    }

    // Hapus peserta
    public function destroy($id)
    {
        $peserta = User::where('role', 'peserta')->findOrFail($id);
        $peserta->delete();

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil dihapus!');
    }
}
