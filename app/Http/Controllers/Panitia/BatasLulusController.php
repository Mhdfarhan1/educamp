<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BatasLulus;
use App\Models\Lomba;

class BatasLulusController extends Controller
{
    /**
     * Tampilkan semua data batas lulus.
     */
    public function index()
    {
        $batas_lulus = BatasLulus::with('lomba')->latest()->get();
        return view('panitia.batas_lulus.index', compact('batas_lulus'));
    }

    /**
     * Form tambah batas lulus baru.
     */
    public function create()
    {
        $lombas = Lomba::all();
        return view('panitia.batas_lulus.create', compact('lombas'));
    }

    /**
     * Simpan batas lulus baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id|unique:batas_lulus,id_lomba',
            'skor_minimum' => 'required|numeric|min:0|max:100',
        ]);

        BatasLulus::create($request->only('id_lomba', 'skor_minimum'));

        return redirect()->route('panitia.batas-lulus.index')
            ->with('success', 'Batas lulus berhasil ditambahkan.');
    }

    /**
     * Form edit batas lulus.
     */
    public function edit(BatasLulus $batas_lulus)
    {
        $lombas = Lomba::all();
        // Pastikan variable dikirim sesuai nama parameter di Blade
        return view('panitia.batas_lulus.edit', compact('batas_lulus', 'lombas'));
    }

    /**
     * Update batas lulus.
     */
    public function update(Request $request, BatasLulus $batas_lulus)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id|unique:batas_lulus,id_lomba,' . $batas_lulus->id,
            'skor_minimum' => 'required|numeric|min:0|max:100',
        ]);

        $batas_lulus->update($request->only('id_lomba', 'skor_minimum'));

        return redirect()->route('panitia.batas-lulus.index')
            ->with('success', 'Batas lulus berhasil diperbarui.');
    }

    /**
     * Hapus batas lulus.
     */
    public function destroy(BatasLulus $batas_lulus)
    {
        $batas_lulus->delete();

        return redirect()->route('panitia.batas-lulus.index')
            ->with('success', 'Batas lulus berhasil dihapus.');
    }
}
