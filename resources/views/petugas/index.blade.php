@extends('layouts.admin')

@section('title', 'Kelola Data Petugas')

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Daftar Akun Petugas & Admin</h3>
        <div class="card-tools">
            <a href="/data-petugas/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Petugas
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if(session('success'))
            <div class="alert alert-success m-3">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger m-3">{{ session('error') }}</div>
        @endif

        <table class="table table-hover text-nowrap table-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Telepon</th>
                    <th>Level</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->nama }} <br><small class="text-muted">NIK: {{ $item->nik }}</small></td>
                    <td>{{ $item->username }}</td>
                    <td>{{ $item->telp }}</td>
                    <td>
                        @if($item->level == 'admin')
                            <span class="badge badge-success">Admin</span>
                        @else
                            <span class="badge badge-info">Petugas</span>
                        @endif
                    </td>
                    <td>
                        <form action="/data-petugas/{{ $item->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data petugas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection