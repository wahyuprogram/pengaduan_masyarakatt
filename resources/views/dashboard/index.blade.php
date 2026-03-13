@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card card-primary card-outline">
            <div class="card-body">
                <h5 class="card-title">Selamat Datang, <strong>{{ auth()->user()->nama }}</strong>!</h5>
                <br>
                <p class="card-text mt-2">
                    Anda berhasil login ke dalam sistem Pengaduan Masyarakat sebagai <strong>{{ strtoupper(auth()->user()->level) }}</strong>.
                    Pilih menu di samping kiri untuk mulai mengelola atau melihat laporan pengaduan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection