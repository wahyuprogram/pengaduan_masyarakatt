<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // 1. Menampilkan Daftar Pengaduan
    public function index()
    {
        // Jika yang login masyarakat, tampilkan pengaduannya sendiri
        if (Auth::user()->level == 'masyarakat') {
            $pengaduans = Pengaduan::where('petugas_id', Auth::id())
                                   ->orderBy('tg_pengaduan', 'desc')
                                   ->get();
        } else {
            // Jika yang login petugas/admin, tampilkan SEMUA pengaduan
            $pengaduans = Pengaduan::orderBy('tg_pengaduan', 'desc')->get();
        }

        return view('pengaduan.index', compact('pengaduans'));
    }

    // 2. Menampilkan Form Tambah Laporan (Khusus Masyarakat)
    public function create()
    {
        if (Auth::user()->level != 'masyarakat') {
            return redirect('/pengaduan')->with('error', 'Hanya masyarakat yang dapat membuat laporan baru.');
        }

        return view('pengaduan.create');
    }

    // 3. Menyimpan Laporan ke Database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'isi_laporan' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048' // Maksimal 2MB
        ], [
            'isi_laporan.required' => 'Isi laporan tidak boleh kosong.',
            'foto.image' => 'File harus berupa gambar (JPEG, PNG, JPG).',
            'foto.max' => 'Ukuran foto maksimal 2MB.'
        ]);

        // Proses Upload Foto (jika ada)
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            // Simpan di storage/app/public/foto_pengaduan
            $fotoPath = $request->file('foto')->store('foto_pengaduan', 'public'); 
        }

        // Simpan Data
        Pengaduan::create([
            'tg_pengaduan' => now(), // Otomatis mengambil tanggal & jam saat ini
            'isi_laporan' => $request->isi_laporan,
            'foto' => $fotoPath,
            'status' => '0', // Default status saat baru dibuat
            'petugas_id' => Auth::id() // ID masyarakat yang login
        ]);

        return redirect('/pengaduan')->with('success', 'Laporan pengaduan berhasil dikirim!');
    }

    // 4. Menampilkan Detail Pengaduan & Tanggapan
    public function show($id)
    {
        // Ambil data pengaduan beserta data pelapor dan tanggapannya
        $pengaduan = Pengaduan::with(['pelapor', 'tanggapan.petugas'])->findOrFail($id);

        // Pastikan masyarakat hanya bisa melihat laporannya sendiri
        if (Auth::user()->level == 'masyarakat' && $pengaduan->petugas_id != Auth::id()) {
            return redirect('/pengaduan')->with('error', 'Anda tidak berhak melihat laporan ini.');
        }

        return view('pengaduan.show', compact('pengaduan'));
    }
}