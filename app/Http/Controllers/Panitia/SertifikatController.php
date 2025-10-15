<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sertifikat;
use App\Models\PesertaLomba;
use App\Models\Lomba;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    public function index()
    {
        $sertifikats = Sertifikat::with(['peserta.user', 'lomba'])->latest()->get();
        return view('panitia.sertifikat.index', compact('sertifikats'));
    }

    public function create()
    {
        $lombas = Lomba::all();
        $pesertas = PesertaLomba::with('user')->get();
        return view('panitia.sertifikat.create', compact('lombas', 'pesertas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id',
            'id_peserta' => 'required|exists:peserta_lomba,id',
            'nama_file' => 'required|file|mimes:pdf,jpg,jpeg,png,gif,doc,docx,xls,xlsx|max:20480', // max 20MB
        ]);

        $file = $request->file('nama_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/sertifikats', $filename);

        Sertifikat::create([
            'id_lomba' => $request->id_lomba,
            'id_peserta' => $request->id_peserta,
            'nama_file' => $filename,
            'tanggal_cetak' => now(),
        ]);

        return redirect()->route('panitia.sertifikat.index')->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Sertifikat $sertifikat)
    {
        $lombas = Lomba::all();
        $pesertas = PesertaLomba::with('user')->get();

        return view('panitia.sertifikat.edit', compact('sertifikat', 'lombas', 'pesertas'));
    }


    public function update(Request $request, Sertifikat $sertifikat)
    {
        $request->validate([
            'id_lomba' => 'required|exists:lomba,id',
            'id_peserta' => 'required|exists:peserta_lomba,id',
            'nama_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif,doc,docx,xls,xlsx|max:20480', // max 20MB
        ]);

        $data = $request->only('id_lomba', 'id_peserta');

        if ($request->hasFile('nama_file')) {
            // hapus file lama
            if (Storage::exists('public/sertifikats/' . $sertifikat->nama_file)) {
                Storage::delete('public/sertifikats/' . $sertifikat->nama_file);
            }
            $file = $request->file('nama_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/sertifikats', $filename);
            $data['nama_file'] = $filename;
            $data['tanggal_cetak'] = now();
        }

        $sertifikat->update($data);

        return redirect()->route('panitia.sertifikat.index')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Sertifikat $sertifikat)
    {
        if (Storage::exists('public/sertifikats/' . $sertifikat->nama_file)) {
            Storage::delete('public/sertifikats/' . $sertifikat->nama_file);
        }
        $sertifikat->delete();

        return redirect()->route('panitia.sertifikat.index')->with('success', 'Sertifikat berhasil dihapus.');
    }
}
