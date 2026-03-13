<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';
    protected $guarded = ['id'];

    // Pengaduan ini dibuat oleh siapa? (Relasi balik ke tabel Petugas/Masyarakat)
    public function pelapor()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }

    // Pengaduan ini punya 1 tanggapan (Asumsi 1 laporan 1 balasan)
    public function tanggapan()
    {
        return $this->hasOne(Tanggapan::class, 'pengaduan_id');
    }
}