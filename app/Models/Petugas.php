<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Sangat penting untuk Login
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Petugas extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'petugas';
    
    // Semua kolom boleh diisi secara massal kecuali ID
    protected $guarded = ['id'];

    // Sembunyikan password saat data dipanggil
    protected $hidden = [
        'password',
    ];

    // Relasi: Jika dia Masyarakat, dia punya banyak Pengaduan
    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'petugas_id');
    }

    // Relasi: Jika dia Admin/Petugas, dia punya banyak Tanggapan
    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class, 'petugas_id');
    }
}