@extends('layouts.admin')

@section('title', 'Tulis Pengaduan Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Laporan Pengaduan</h3>
            </div>
            
            <form action="/pengaduan" method="POST" enctype="multipart/form-data">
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
                        <label>Isi Laporan <span class="text-danger">*</span></label>
                        <textarea name="isi_laporan" class="form-control" rows="5" placeholder="Tuliskan detail kejadian atau keluhan Anda di sini..." required>{{ old('isi_laporan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Pendukung (Opsional)</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="foto" class="custom-file-input" id="fotoInput" accept="image/*">
                                <label class="custom-file-label" for="fotoInput">Pilih file gambar...</label>
                            </div>
                        </div>
                        <small class="form-text text-muted">Format yang diizinkan: JPG, JPEG, PNG. Maksimal 2MB.</small>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Laporan
                    </button>
                    <a href="/pengaduan" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("fotoInput").files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
</script>
@endsection