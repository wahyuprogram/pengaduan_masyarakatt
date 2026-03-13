<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanggapan', function (Blueprint $table) {
            $table->id('id_tanggapan'); // Primary key menggunakan id_tanggapan sesuai ERD
            $table->dateTime('tg_tanggapan');
            $table->string('isi_tanggapan', 1000);
            $table->unsignedBigInteger('petugas_id'); // ID petugas/admin yang membalas
            $table->unsignedBigInteger('pengaduan_id'); // ID pengaduan yang dibalas
            $table->timestamps();

            // Relasi
            $table->foreign('petugas_id')->references('id')->on('petugas')->onDelete('cascade');
            $table->foreign('pengaduan_id')->references('id')->on('pengaduan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanggapan');
    }
};