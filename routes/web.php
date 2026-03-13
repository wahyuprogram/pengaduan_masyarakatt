<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;

// Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Route Pengaduan
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    
    // Tambahkan 2 baris ini
    Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{id}/tanggapan', [TanggapanController::class, 'store'])->name('tanggapan.store');

    // Route Laporan (Khusus Admin)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // Route Kelola Petugas (Khusus Admin)
    Route::get('/data-petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::get('/data-petugas/create', [PetugasController::class, 'create'])->name('petugas.create');
    Route::post('/data-petugas', [PetugasController::class, 'store'])->name('petugas.store');
    Route::delete('/data-petugas/{id}', [PetugasController::class, 'destroy'])->name('petugas.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});