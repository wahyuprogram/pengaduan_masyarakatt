<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    // 1. Menampilkan daftar Petugas & Admin
    public function index()
    {
        // Cek apakah yang akses adalah Admin
        if (Auth::user()->level != 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak! Hanya Admin yang boleh mengelola data petugas.');
        }

        // Ambil semua data kecuali masyarakat
        $petugas = Petugas::whereIn('level', ['petugas', 'admin'])->get();
        return view('petugas.index', compact('petugas'));
    }

    // 2. Menampilkan form tambah petugas baru
    public function create()
    {
        // Cek apakah yang akses adalah Admin
        if (Auth::user()->level != 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak! Hanya Admin yang boleh mengelola data petugas.');
        }

        return view('petugas.create');
    }

    // 3. Menyimpan petugas baru
    public function store(Request $request)
    {
        // Cek apakah yang akses adalah Admin
        if (Auth::user()->level != 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak! Hanya Admin yang boleh mengelola data petugas.');
        }

        $request->validate([
            'nik' => 'required|size:16|unique:petugas,nik',
            'nama' => 'required|max:55',
            'username' => 'required|max:30|unique:petugas,username',
            'password' => 'required|min:6',
            'telp' => 'required|max:16',
            'level' => 'required|in:petugas,admin',
        ]);

        Petugas::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'telp' => $request->telp,
            'level' => $request->level,
        ]);

        return redirect('/data-petugas')->with('success', 'Akun petugas berhasil ditambahkan!');
    }

    // 4. Menghapus akun petugas
    public function destroy($id)
    {
        // Cek apakah yang akses adalah Admin
        if (Auth::user()->level != 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak! Hanya Admin yang boleh mengelola data petugas.');
        }

        $petugas = Petugas::findOrFail($id);
        
        // Mencegah admin menghapus akunnya sendiri yang sedang dipakai login
        if ($petugas->id == Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif!');
        }

        $petugas->delete();
        return back()->with('success', 'Akun petugas berhasil dihapus!');
    }
}