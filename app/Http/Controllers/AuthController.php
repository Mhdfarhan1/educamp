<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AkunBerhasil;

class AuthController extends Controller
{
    // Menampilkan form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Menampilkan form register
    public function showRegister()
    {
        return view('auth.register'); // Buat view register.blade.php
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Login pakai guard sesuai role
            Auth::guard($user->role)->login($user);
            $request->session()->regenerate();

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'panitia' => redirect()->route('panitia.dashboard'),
                'peserta' => redirect()->route('peserta.dashboard'),
                default => redirect()->back()->withErrors(['email' => 'Role tidak valid']),
            };
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }


    // Proses register peserta
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password, // mutator otomatis bcrypt
            'role' => 'peserta',
        ]);

        // Kirim email konfirmasi akun ke peserta
        Mail::to($user->email)->send(new AkunBerhasil($user));

        // Kembalikan JSON untuk Ajax
        return response()->json(['success' => true]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
