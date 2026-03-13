<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;

    protected $table = 'tanggapan';
    
    // Karena kita memakai id_tanggapan, kita harus beri tahu Laravel
    protected $primaryKey = 'id_tanggapan';
    protected $guarded = ['id_tanggapan'];

    // Tanggapan ini untuk Pengaduan mana?
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'pengaduan_id');
    }

    // Tanggapan ini ditulis oleh Admin/Petugas siapa?
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }
}