<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Petugas;

class AuthController extends Controller
{
    // 1. Menampilkan Halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        // Validasi inputan
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Coba melakukan login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek level user, arahkan ke dashboard yang sesuai (sementara kita arahkan ke /dashboard)
            return redirect()->intended('/dashboard');
        }

        // Jika gagal, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // 3. Menampilkan Halaman Register (Khusus Masyarakat)
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. Proses Register
    public function register(Request $request)
    {
        // Validasi input pendaftaran
        $request->validate([
            'nik' => 'required|size:16|unique:petugas,nik',
            'nama' => 'required|max:55',
            'username' => 'required|max:30|unique:petugas,username',
            'password' => 'required|min:6',
            'telp' => 'required|max:16',
        ]);

        // Simpan data ke tabel petugas dengan level 'masyarakat'
        Petugas::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password), // Enkripsi password
            'telp' => $request->telp,
            'level' => 'masyarakat', // Default untuk yang mendaftar sendiri
        ]);

        // Arahkan ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // 5. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}