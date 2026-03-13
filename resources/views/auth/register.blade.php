<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-box { width: 450px; }
        .card { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: none; }
        .btn-primary { background-color: #0d6efd; border: none; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="text-center mb-4">
        <h2 style="color: #333; font-weight: 300;">Pengaduan<strong style="color: #1a1a1a;">Masyarakat</strong></h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mt-3">
        <div class="card-body p-4">
            <p class="text-center text-muted mb-4">Daftar Pengguna Baru</p>
            
            <form action="/register" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="number" name="nik" class="form-control" placeholder="Nomor Induk Kependudukan (16 digit)" required value="{{ old('nik') }}">
                    <span class="input-group-text bg-white"><i class="fas fa-id-card text-muted"></i></span>
                </div>

                <div class="input-group mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required value="{{ old('nama') }}">
                    <span class="input-group-text bg-white"><i class="fas fa-id-badge text-muted"></i></span>
                </div>

                <div class="input-group mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required value="{{ old('username') }}">
                    <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                </div>
                
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password (Min 6 karakter)" required>
                    <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                </div>

                <div class="input-group mb-4">
                    <input type="number" name="telp" class="form-control" placeholder="Nomor Telepon" required value="{{ old('telp') }}">
                    <span class="input-group-text bg-white"><i class="fas fa-phone text-muted"></i></span>
                </div>
                
                <div class="d-flex justify-content-end mb-4">
                    <button type="submit" class="btn btn-primary px-4 py-2">Daftar</button>
                </div>
            </form>
            
            <div class="text-start">
                <a href="/login" class="text-primary text-decoration-none">Sudah Punya akun? Login</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>