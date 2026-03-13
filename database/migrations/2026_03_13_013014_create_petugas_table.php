<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();
            $table->char('nik', 16)->unique();
            $table->string('nama', 55);
            $table->string('username', 30)->unique();
            $table->string('password', 100);
            $table->string('telp', 16);
            $table->enum('level', ['masyarakat', 'petugas', 'admin']);
            $table->timestamps(); // Menambahkan created_at & updated_at otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};