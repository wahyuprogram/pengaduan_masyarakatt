@extends('layouts.admin')

@section('title', 'Tambah Petugas Baru')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Petugas</h3>
            </div>
            
            <form action="/data-petugas" method="POST">
                @csrf
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" placeholder="16 Digit NIK" required value="{{ old('nik') }}">
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required value="{{ old('nama') }}">
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Username untuk login" required value="{{ old('username') }}">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="number" name="telp" class="form-control" placeholder="08..." required value="{{ old('telp') }}">
                    </div>

                    <div class="form-group">
                        <label>Level Akses</label>
                        <select name="level" class="form-control" required>
                            <option value="petugas">Petugas (Hanya Verifikasi & Tanggapan)</option>
                            <option value="admin">Admin (Akses Penuh)</option>
                        </select>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="/data-petugas" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection