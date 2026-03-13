@extends('layouts.admin')

@section('title', 'Generate Laporan')

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Data Seluruh Pengaduan</h3>
        <div class="card-tools">
            <a href="/laporan/cetak" target="_blank" class="btn btn-success btn-sm">
                <i class="fas fa-print"></i> Cetak PDF / Print
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pelapor (NIK)</th>
                    <th>Isi Laporan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tg_pengaduan)->format('d M Y') }}</td>
                    <td>{{ $item->pelapor->nama }} <br><small class="text-muted">{{ $item->pelapor->nik }}</small></td>
                    <td style="white-space: normal;">{{ $item->isi_laporan }}</td>
                    <td>
                        @if($item->status == '0')
                            <span class="badge badge-danger">Menunggu</span>
                        @elseif($item->status == 'proses')
                            <span class="badge badge-warning">Diproses</span>
                        @else
                            <span class="badge badge-success">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data laporan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection