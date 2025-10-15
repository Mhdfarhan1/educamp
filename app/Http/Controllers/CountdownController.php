<?php

namespace App\Http\Controllers;

use App\Models\WaktuCountdown;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CountdownController extends Controller
{
    /**
     * 🧭 Menampilkan daftar semua countdown (halaman admin).
     */
    public function index()
    {
        $countdowns = WaktuCountdown::orderBy('created_at', 'desc')->get();
        return view('admin.countdown.index', ['countdowns' => $countdowns]);
    }

    /**
     * ➕ Menampilkan form tambah countdown baru.
     */
    public function create()
    {
        return view('admin.countdown.create');
    }

    /**
     * 💾 Menyimpan countdown baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_event' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Jika status = aktif, nonaktifkan countdown lain
        if ($request->status === 'aktif') {
            WaktuCountdown::where('status', 'aktif')->update(['status' => 'nonaktif']);
        }

        WaktuCountdown::create($request->all());

        return redirect()->route('admin.countdown.index')->with('success', 'Countdown berhasil ditambahkan.');
    }

    /**
     * ✏️ Menampilkan form edit countdown.
     */
    public function edit($id)
    {
        $countdown = WaktuCountdown::findOrFail($id);
        return view('admin.countdown.edit', compact('countdown'));
    }

    /**
     * 🔄 Menyimpan perubahan data countdown.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_event' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $countdown = WaktuCountdown::findOrFail($id);

        // Jika status diubah ke aktif, nonaktifkan countdown lain
        if ($request->status === 'aktif') {
            WaktuCountdown::where('status', 'aktif')->update(['status' => 'nonaktif']);
        }

        $countdown->update($request->all());

        return redirect()->route('admin.countdown.index')->with('success', 'Countdown berhasil diperbarui.');
    }

    /**
     * 🗑️ Menghapus countdown.
     */
    public function destroy($id)
    {
        $countdown = WaktuCountdown::findOrFail($id);
        $countdown->delete();

        return redirect()->route('admin.countdown.index')->with('success', 'Countdown berhasil dihapus.');
    }

    /**
     * 🌐 Menampilkan countdown aktif di halaman publik (frontend).
     *    Ini yang digunakan untuk section "Hitung Mundur" di index.blade.php
     */
    public function showActive()
    {
        $data = WaktuCountdown::where('status', 'aktif')->first();

        if ($data) {
            $endTime = Carbon::parse($data->tanggal_selesai)->format('Y-m-d\TH:i:s');
        } else {
            $endTime = null;
        }

        // arahkan ke view frontend (misal: resources/views/frontend/countdown.blade.php)
        return view('educhamp', compact('data', 'endTime'));
    }
}
