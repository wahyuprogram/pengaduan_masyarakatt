# 📢 Aplikasi Pengaduan Masyarakat (Laravel)

Aplikasi Web Pengaduan Masyarakat berbasis **Laravel** (Custom Authentication tanpa Starter Kit seperti Breeze/Jetstream). Proyek ini dirancang menyerupai standar Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak (RPL), dengan memisahkan hak akses menjadi tiga peran: **Admin**, **Petugas**, dan **Masyarakat**.

Tampilan antarmuka (UI/UX) dibangun menggunakan **AdminLTE v3** dan **Bootstrap 5** via CDN agar ringan dan responsif.

---

## ✨ Fitur Utama

Sistem ini menggunakan satu tabel autentikasi (`petugas`) dengan pembagian level/role otomatis:

### 👤 1. Role: Masyarakat (Pelapor)

* **Registrasi & Login:** Mendaftar akun mandiri dengan validasi NIK (16 digit).
* **Tulis Pengaduan:** Mengirimkan detail laporan beserta lampiran foto bukti.
* **Riwayat Laporan:** Melihat daftar laporan yang pernah dibuat beserta statusnya (Menunggu, Diproses, Selesai).
* **Lihat Tanggapan:** Membaca balasan atau tanggapan langsung dari Petugas/Admin.

### 👮 2. Role: Petugas (Operasional)

* **Login:** Masuk menggunakan akun yang dibuatkan oleh Admin.
* **Manajemen Pengaduan:** Melihat seluruh laporan masuk dari masyarakat.
* **Verifikasi & Tanggapan:** Mengubah status laporan dan memberikan balasan/tanggapan resmi kepada pelapor.

### 👑 3. Role: Admin (Administrator)

* **Memiliki Semua Hak Petugas:** Dapat melakukan verifikasi dan menanggapi laporan.
* **Kelola Akun (User Management):** Menambah, melihat, dan menghapus akun untuk level Petugas maupun Admin lainnya.
* **Generate Laporan:** Mencetak rekapitulasi seluruh data pengaduan yang masuk dalam format rapi (Print/PDF).

---

## 🛠️ Teknologi yang Digunakan

* **Framework:** Laravel (v10 / v11)
* **Database:** MySQL / MariaDB
* **Authentication:** Custom Auth (menggunakan trait `Authenticatable` pada model kustom `Petugas`)
* **Frontend:** AdminLTE v3, Bootstrap 5, FontAwesome (via CDN)

---

## 🚀 Panduan Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

### 1. Persiapan Kebutuhan Sistem

Pastikan Anda sudah menginstal:

* PHP (Versi 8.1 atau lebih baru)
* Composer
* Web Server lokal (XAMPP / Laragon)

### 2. Kloning Proyek

Jika Anda menggunakan Git, jalankan:

```bash
git clone https://github.com/wahyuprogram/pengaduan_masyarakatt
cd pengaduan_masyarakat

```

### 3. Instalasi Dependensi

Jalankan perintah composer untuk menginstal paket Laravel:

```bash
composer install

```

### 4. Konfigurasi Environment (Database)

1. Salin file `.env.example` menjadi `.env`.
```bash
cp .env.example .env

```


2. Buka file `.env` dan atur koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduan_masyarakat  # Sesuaikan dengan nama database Anda di phpMyAdmin
DB_USERNAME=root
DB_PASSWORD=

```


3. Generate *Application Key*:
```bash
php artisan key:generate

```



### 5. Migrasi Database

Pastikan database kosong sudah dibuat di phpMyAdmin, lalu jalankan:

```bash
php artisan migrate

```

### 6. Tautkan Folder Storage (Penting untuk Foto)

Agar foto yang diunggah pelapor bisa ditampilkan di aplikasi, jalankan perintah ini untuk membuat *symlink*:

```bash
php artisan storage:link

```

### 7. Buat Akun Admin Pertama (Via Tinker)

Karena sistem belum memiliki akun admin bawaan, buat akun pertama menggunakan Tinker:

```bash
php artisan tinker

```

Lalu *copy-paste* perintah ini dan tekan Enter:

```php
App\Models\Petugas::create(['nik' => '0000000000000001', 'nama' => 'Super Admin', 'username' => 'admin', 'password' => Hash::make('password123'), 'telp' => '08123456789', 'level' => 'admin']);

```

Ketik `exit` untuk keluar dari Tinker.

### 8. Jalankan Server

Mulai server development Laravel:

```bash
php artisan serve

```

Akses aplikasi di browser Anda melalui: `http://localhost:8000`

---

## 🔑 Default Login (Testing)

Gunakan akun yang baru saja dibuat via Tinker untuk login pertama kali:

* **Username:** `admin`
* **Password:** `password123`

Setelah masuk, Anda dapat membuat akun Petugas atau Admin lainnya melalui menu **Data Petugas**. Untuk mencoba fitur pelaporan, klik menu "Register a new membership" di halaman awal aplikasi.
