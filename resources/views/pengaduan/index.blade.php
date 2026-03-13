@extends('layouts.admin')

@section('title', 'Data Pengaduan')

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Daftar Pengaduan</h3>
        <div class="card-tools">
            @if(auth()->user()->level == 'masyarakat')
            <a href="/pengaduan/create" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> New Pengaduan
            </a>
            @endif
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
                    <th width="15%">Tgl Pengaduan</th>
                    <th width="35%">Isi Laporan</th>
                    <th width="15%">Foto</th>
                    <th width="15%">Status</th>
                    <th width="15%">Pelapor</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tg_pengaduan)->format('d M Y H:i') }}</td>
                    <td style="white-space: normal;">{{ $item->isi_laporan }}</td>
                    <td>
                        @if($item->foto)
                            <a href="{{ asset('storage/' . $item->foto) }}" target="_blank">
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto" width="80" class="img-thumbnail">
                            </a>
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status == '0')
                            <span class="badge badge-danger">Menunggu</span>
                        @elseif($item->status == 'proses')
                            <span class="badge badge-warning">Diproses</span>
                        @else
                            <span class="badge badge-success">Selesai</span>
                        @endif
                    </td>
                    <td>{{ $item->pelapor->nama ?? 'Unknown' }}</td>
                    <td>
                        <a href="/pengaduan/{{ $item->id }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data pengaduan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection