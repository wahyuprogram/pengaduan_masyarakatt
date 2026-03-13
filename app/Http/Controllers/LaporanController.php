<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        // Fitur ini HANYA untuk Admin
        if (Auth::user()->level != 'admin') {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Ambil semua data pengaduan yang berstatus 'selesai' (atau bisa diubah tanpa where jika ingin semua dicetak)
        $pengaduans = Pengaduan::with(['pelapor', 'tanggapan'])->orderBy('tg_pengaduan', 'desc')->get();

        return view('laporan.index', compact('pengaduans'));
    }

    public function cetak()
    {
        // Fitur ini HANYA untuk Admin
        if (Auth::user()->level != 'admin') {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $pengaduans = Pengaduan::with(['pelapor', 'tanggapan'])->orderBy('tg_pengaduan', 'desc')->get();

        return view('laporan.cetak', compact('pengaduans'));
    }
}