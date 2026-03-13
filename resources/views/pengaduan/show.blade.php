@extends('layouts.admin')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Informasi Pengaduan</h3>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="35%">Pelapor</th>
                        <td>: {{ $pengaduan->pelapor->nama }} (NIK: {{ $pengaduan->pelapor->nik }})</td>
                    </tr>
                    <tr>
                        <th>Tanggal Laporan</th>
                        <td>: {{ \Carbon\Carbon::parse($pengaduan->tg_pengaduan)->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status Saat Ini</th>
                        <td>: 
                            @if($pengaduan->status == '0')
                                <span class="badge badge-danger">Menunggu</span>
                            @elseif($pengaduan->status == 'proses')
                                <span class="badge badge-warning">Diproses</span>
                            @else
                                <span class="badge badge-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Isi Laporan</th>
                        <td>: {{ $pengaduan->isi_laporan }}</td>
                    </tr>
                    <tr>
                        <th>Foto Lampiran</th>
                        <td>: <br>
                            @if($pengaduan->foto)
                                <a href="{{ asset('storage/' . $pengaduan->foto) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" class="img-fluid img-thumbnail mt-2" style="max-width: 250px;">
                                </a>
                            @else
                                <span class="text-muted">Tidak ada lampiran foto.</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer">
                <a href="/pengaduan" class="btn btn-default"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Tanggapan Petugas</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                @if(auth()->user()->level != 'masyarakat')
                    <form action="/pengaduan/{{ $pengaduan->id }}/tanggapan" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Ubah Status Pengaduan</label>
                            <select name="status" class="form-control" required>
                                <option value="0" {{ $pengaduan->status == '0' ? 'selected' : '' }}>Menunggu (0)</option>
                                <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Beri Tanggapan / Balasan</label>
                            <textarea name="isi_tanggapan" class="form-control" rows="5" placeholder="Tulis tanggapan Anda di sini..." required>{{ $pengaduan->tanggapan->isi_tanggapan ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Tanggapan</button>
                    </form>
                
                @else
                    @if($pengaduan->tanggapan)
                        <div class="callout callout-info">
                            <h5>Dibalas oleh: {{ $pengaduan->tanggapan->petugas->nama }}</h5>
                            <small class="text-muted">Pada: {{ \Carbon\Carbon::parse($pengaduan->tanggapan->tg_tanggapan)->format('d F Y H:i') }}</small>
                            <p class="mt-2">{{ $pengaduan->tanggapan->isi_tanggapan }}</p>
                        </div>
                    @else
                        <div class="alert alert-warning text-center">
                            Belum ada tanggapan dari petugas terkait laporan ini.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection