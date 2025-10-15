<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\PesertaLomba;
use Illuminate\Http\Request;
use App\Mail\VerifikasiPesertaMail;
use Illuminate\Support\Facades\Mail;

class PesertaVerifikasiController extends Controller
{
    /**
     * 🧾 Tampilkan semua pendaftaran lomba.
     */
    public function index()
    {
        $peserta = PesertaLomba::with(['user', 'lomba'])
            ->latest()
            ->get();

        return view('panitia.peserta.index', compact('peserta'));
    }

    /**
     * 🔍 Tampilkan detail peserta tertentu.
     */
    public function show($id)
    {
        $peserta = PesertaLomba::with(['user', 'lomba'])
            ->findOrFail($id);

        return view('panitia.peserta.show', compact('peserta'));
    }

    /**
     * ✅ Update status peserta (disetujui / ditolak).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $peserta = PesertaLomba::findOrFail($id);
        $peserta->update([
            'status' => $request->status,
        ]);

        // Kirim email notifikasi ke peserta
        Mail::to($peserta->user->email)->send(new VerifikasiPesertaMail($peserta));

        return redirect()
            ->route('panitia.peserta.index')
            ->with('success', 'Status peserta berhasil diperbarui dan email dikirim!');
    }

    /**
     * ❌ Hapus data peserta.
     */
    public function destroy($id)
    {
        $peserta = PesertaLomba::findOrFail($id);
        $peserta->delete();

        return redirect()
            ->route('panitia.peserta.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}
