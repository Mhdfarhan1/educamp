<?php

namespace App\Http\Controllers;

use App\Models\Lomba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LombaController extends Controller
{
    public function index()
    {
        $lomba = Lomba::with('panitia')->latest()->get();
        return view('admin.lomba.index', compact('lomba'));
    }

    public function create()
    {
        return view('admin.lomba.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_lomba' => 'required|string|max:255',
            'kategori' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'tanggal_pendaftaran_mulai' => 'required|date',
            'tanggal_pendaftaran_selesai' => 'required|date|after_or_equal:tanggal_pendaftaran_mulai',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tempat' => 'nullable|string',
            'status' => 'required|in:dibuka,ditutup,selesai',
        ]);

        // Menambahkan id_panitia ke data yang sudah divalidasi
        $validatedData['id_panitia'] = Auth::id();

        Lomba::create($validatedData);

        return redirect()->route('admin.lomba.index')->with('success', 'Lomba berhasil ditambahkan!');
    }

    public function edit(Lomba $lomba)
    {
        return view('admin.lomba.edit', compact('lomba'));
    }

    public function update(Request $request, Lomba $lomba)
    {
        $validatedData = $request->validate([
            'nama_lomba' => 'required|string|max:255',
            'kategori' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'tanggal_pendaftaran_mulai' => 'required|date',
            'tanggal_pendaftaran_selesai' => 'required|date|after_or_equal:tanggal_pendaftaran_mulai',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tempat' => 'nullable|string',
            'status' => 'required|in:dibuka,ditutup,selesai',
        ]);

        // [PERBAIKAN] Menggunakan data yang sudah divalidasi lebih aman daripada $request->all()
        $lomba->update($validatedData);

        return redirect()->route('admin.lomba.index')->with('success', 'Data lomba berhasil diperbarui!');
    }

    public function destroy(Lomba $lomba)
    {
        $lomba->delete();
        return redirect()->route('admin.lomba.index')->with('success', 'Lomba berhasil dihapus!');
    }
}
