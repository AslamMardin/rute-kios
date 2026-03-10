<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Pasar Tradisional Mambi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a3c5e 0%, #2563a8 100%);
            min-height: 100vh; display: flex; align-items: center;
        }
        .login-card {
            border: none; border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            max-width: 420px; width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #1a3c5e, #2563a8);
            color: #fff; border-radius: 16px 16px 0 0;
            padding: 2rem; text-align: center;
        }
        .login-header .icon { font-size: 3rem; margin-bottom: .5rem; }
        .form-control:focus { border-color: #2563a8; box-shadow: 0 0 0 .2rem rgba(37,99,168,.2); }
        .btn-login { background: #2563a8; border-color: #2563a8; }
        .btn-login:hover { background: #1a3c5e; border-color: #1a3c5e; }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-center">
        <div class="login-card card">
            <div class="login-header">
                <div class="icon"><i class="fas fa-store-alt"></i></div>
                <h5 class="mb-0 fw-bold">Admin Panel</h5>
                <small class="opacity-75">Sistem Informasi Pasar Tradisional<br>Kecamatan Mambi</small>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="admin@pasar.com" required autofocus>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control"
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-login btn-primary w-100 py-2 fw-semibold">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
