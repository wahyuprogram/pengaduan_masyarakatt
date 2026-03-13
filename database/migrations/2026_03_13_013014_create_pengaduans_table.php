<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->dateTime('tg_pengaduan');
            $table->string('isi_laporan', 1000);
            $table->string('foto', 255)->nullable(); // nullable agar saat mendaftar/awal bisa kosong dulu
            $table->enum('status', ['0', 'proses', 'selesai'])->default('0');
            $table->unsignedBigInteger('petugas_id'); // ID pelapor (masyarakat)
            $table->timestamps();

            // Relasi ke tabel petugas
            $table->foreign('petugas_id')->references('id')->on('petugas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};