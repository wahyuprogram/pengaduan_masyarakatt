<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    public function store(Request $request, $pengaduan_id)
    {
        // Pastikan hanya admin/petugas yang bisa menanggapi
        if (Auth::user()->level == 'masyarakat') {
            return back()->with('error', 'Masyarakat tidak berhak memberikan tanggapan.');
        }

        $request->validate([
            'status' => 'required|in:0,proses,selesai',
            'isi_tanggapan' => 'required'
        ]);

        // 1. Update Status Pengaduan
        $pengaduan = Pengaduan::findOrFail($pengaduan_id);
        $pengaduan->update([
            'status' => $request->status
        ]);

        // 2. Simpan atau Update Tanggapan
        // Menggunakan updateOrCreate agar jika sudah ditanggapi, tidak jadi data ganda, melainkan di-update
        Tanggapan::updateOrCreate(
            ['pengaduan_id' => $pengaduan_id],
            [
                'tg_tanggapan' => now(),
                'isi_tanggapan' => $request->isi_tanggapan,
                'petugas_id' => Auth::id() // ID admin/petugas yang menanggapi
            ]
        );

        return back()->with('success', 'Status dan Tanggapan berhasil diperbarui!');
    }
}