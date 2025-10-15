<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PanitiaController extends Controller
{
    public function index()
    {
        $panitia = User::where('role', 'panitia')->get();
        return view('admin.panitia.index', compact('panitia'));
    }

    public function create()
    {
        return view('admin.panitia.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Hanya assign password langsung, mutator akan otomatis bcrypt
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'panitia',
        ]);

        return redirect()->route('admin.panitia.index')
            ->with('success', 'Akun panitia berhasil dibuat!');
    }

    public function edit($id)
    {
        $panitia = User::where('role', 'panitia')->findOrFail($id);
        return view('admin.panitia.edit', compact('panitia'));
    }

    public function update(Request $request, $id)
    {
        $panitia = User::where('role', 'panitia')->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $panitia->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $panitia->nama = $request->nama;
        $panitia->email = $request->email;

        // Jika password diisi, mutator akan otomatis hash
        if ($request->password) {
            $panitia->password = $request->password;
        }

        $panitia->save();

        return redirect()->route('admin.panitia.index')
            ->with('success', 'Data panitia berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $panitia = User::where('role', 'panitia')->findOrFail($id);
        $panitia->delete();
        return redirect()->route('admin.panitia.index')
            ->with('success', 'Akun panitia berhasil dihapus!');
    }
}
