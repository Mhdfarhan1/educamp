<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\Lomba;
use App\Models\PesertaLomba;
use App\Models\BatasLulus; // Tambahkan model batas lulus

class PenilaianController extends Controller
{
    /**
     * Tampilkan semua data penilaian.
     */
    public function index()
    {
        // Eager load lomba & peserta.user agar nama peserta dan info tambahan bisa diakses
        $penilaians = Penilaian::with(['lomba', 'peserta.user'])->latest()->get();

        // Ambil semua batas lulus sekaligus untuk efisiensi
        $batasLulus = BatasLulus::all()->keyBy('id_lomba');

        return view('panitia.penilaian.index', compact('penilaians', 'batasLulus'));
    }

    /**
     * Form tambah penilaian baru.
     */
    public function create()
    {
        $lombas = Lomba::all();

        // Ambil peserta beserta user untuk menampilkan nama dan info opsional
        $pesertas = PesertaLomba::with('user')->get();

        return view('panitia.penilaian.create', compact('lombas', 'pesertas'));
    }

    /**
     * Simpan data penilaian baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id',
            'id_peserta' => 'required|exists:peserta_lomba,id',
            'aspek' => 'required|string|max:255',
            'skor' => 'required|numeric|min:0|max:100',
            'komentar' => 'nullable|string',
        ]);

        Penilaian::create($request->only([
            'id_lomba', 
            'id_peserta', 
            'aspek', 
            'skor', 
            'komentar'
        ]));

        return redirect()->route('panitia.penilaian.index')
            ->with('success', 'Penilaian berhasil ditambahkan.');
    }

    /**
     * Form edit data penilaian.
     */
    public function edit(Penilaian $penilaian)
    {
        $lombas = Lomba::all();
        $pesertas = PesertaLomba::with('user')->get();

        return view('panitia.penilaian.edit', compact('penilaian', 'lombas', 'pesertas'));
    }

    /**
     * Update data penilaian.
     */
    public function update(Request $request, Penilaian $penilaian)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id',
            'id_peserta' => 'required|exists:peserta_lomba,id',
            'aspek' => 'required|string|max:255',
            'skor' => 'required|numeric|min:0|max:100',
            'komentar' => 'nullable|string',
        ]);

        $penilaian->update($request->only([
            'id_lomba', 
            'id_peserta', 
            'aspek', 
            'skor', 
            'komentar'
        ]));

        return redirect()->route('panitia.penilaian.index')
            ->with('success', 'Data penilaian berhasil diperbarui.');
    }

    /**
     * Hapus data penilaian.
     */
    public function destroy(Penilaian $penilaian)
    {
        $penilaian->delete();

        return redirect()->route('panitia.penilaian.index')
            ->with('success', 'Data penilaian berhasil dihapus.');
    }
}
