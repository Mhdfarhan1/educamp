<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\PesertaLomba;
use App\Models\Lomba;
use App\Mail\PendaftaranLombaBerhasil;

class PesertaLombaController extends Controller
{
    /**
     * Tampilkan daftar semua lomba.
     */
    public function index()
    {
        $user = Auth::user();
        $lombas = Lomba::latest()->get();

        // Ambil id lomba yang sudah didaftari user
        $pendaftaranUser = PesertaLomba::where('id_user', $user->id)
            ->pluck('id_lomba')
            ->toArray();

        return view('peserta.pendaftaran.index', compact('lombas', 'pendaftaranUser'));
    }

    /**
     * Tampilkan form pendaftaran lomba.
     */
    public function create(Request $request)
    {
        $id_lomba = $request->query('id_lomba'); // dari query string
        $lomba = Lomba::findOrFail($id_lomba);

        $user = Auth::user();
        if (PesertaLomba::where('id_user', $user->id)->where('id_lomba', $id_lomba)->exists()) {
            return redirect()->route('peserta.pendaftaran.index')
                ->with('error', 'Anda sudah terdaftar pada lomba ini!');
        }

        return view('peserta.pendaftaran.create', compact('lomba'));
    }

    /**
     * Simpan data pendaftaran lomba.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id',
            'asal_sekolah' => 'required|string|max:255',
            'kategori_peserta' => 'required|in:individu,tim',
            'nama_tim' => 'nullable|required_if:kategori_peserta,tim|string|max:255',
            'bukti_pendaftaran' => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
        ]);

        $user = Auth::user();
        $id_lomba = $request->id_lomba;

        // Cek duplikasi
        if (PesertaLomba::where('id_user', $user->id)->where('id_lomba', $id_lomba)->exists()) {
            return redirect()->route('peserta.pendaftaran.index')
                ->with('error', 'Anda sudah terdaftar pada lomba ini!');
        }

        // Upload bukti pendaftaran
        $filePath = $request->hasFile('bukti_pendaftaran')
            ? $request->file('bukti_pendaftaran')->store('bukti_pendaftaran', 'public')
            : null;

        // Simpan data pendaftaran
        $pendaftaran = PesertaLomba::create([
            'id_user' => $user->id,
            'id_lomba' => $id_lomba,
            'asal_sekolah' => $request->asal_sekolah,
            'kategori_peserta' => $request->kategori_peserta,
            'nama_tim' => $request->nama_tim,
            'bukti_pendaftaran' => $filePath,
            'status' => 'terdaftar',
        ]);

        // Kirim email notifikasi
        Mail::to($user->email)->send(new PendaftaranLombaBerhasil($pendaftaran));

        // Redirect ke halaman riwayat
        return redirect()->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil! Email konfirmasi telah dikirim.');
    }

    /**
     * Tampilkan detail pendaftaran tertentu.
     */
    public function show($id)
    {
        $pendaftaran = PesertaLomba::with('lomba')
            ->where('id', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        return view('peserta.pendaftaran.show', compact('pendaftaran'));
    }

    /**
     * Tampilkan riwayat pendaftaran user.
     */
    public function riwayat()
    {
        $user = Auth::user();

        $riwayat = PesertaLomba::with('lomba')
            ->where('id_user', $user->id)
            ->latest()
            ->get();

        return view('peserta.pendaftaran.riwayat', compact('riwayat'));
    }
}
