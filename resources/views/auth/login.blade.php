<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-box { width: 400px; }
        .card { border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: none; }
        .btn-primary { background-color: #0d6efd; border: none; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="text-center mb-4">
        <h2 style="color: #333; font-weight: 300;">Pengaduan<strong style="color: #1a1a1a;">Masyarakat</strong></h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body p-4">
            <p class="text-center text-muted mb-4">Silahkan Login Terlebih dahulu</p>
            
            <form action="/login" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required value="{{ old('username') }}">
                    <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                </div>
                
                <div class="input-group mb-4">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                </div>
                
                <div class="d-flex justify-content-end mb-4">
                    <button type="submit" class="btn btn-primary px-4 py-2">Login</button>
                </div>
            </form>
            
            <div class="text-start">
                <a href="/register" class="text-primary text-decoration-none">Register a new membership</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>