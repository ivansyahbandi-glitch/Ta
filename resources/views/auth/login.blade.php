<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI-GIZI - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a237e 0%, #283593 30%, #3f51b5 60%, #5c6bc0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            background: linear-gradient(135deg, #1a237e, #3949ab);
            padding: 30px;
            text-align: center;
            color: #fff;
        }
        .login-header i { font-size: 2.5rem; margin-bottom: 10px; }
        .login-header h3 { font-weight: 700; margin-bottom: 5px; }
        .login-header p { opacity: 0.8; font-size: 0.85rem; margin: 0; }
        .login-body { padding: 30px; }
        .form-control:focus {
            border-color: #3f51b5;
            box-shadow: 0 0 0 0.2rem rgba(63,81,181,0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #1a237e, #3949ab);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26,35,126,0.4);
        }
        .demo-info {
            background: #f5f5f5;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <i class="bi bi-heart-pulse"></i>
            <h3>SI-GIZI</h3>
            <p>Sistem Informasi Monitoring Gizi Siswa</p>
        </div>
        <div class="login-body">
            @if(session('status'))
                <div class="alert alert-success small">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-envelope me-1"></i>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="bi bi-lock me-1"></i>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-login btn-primary w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <div class="demo-info">
                <strong>Akun Demo:</strong>
                <table class="table table-sm table-borderless mb-0 mt-1" style="font-size:0.75rem;">
                    <tr><td>Admin</td><td>admin@sigizi.test</td><td>password</td></tr>
                    <tr><td>Guru</td><td>guru1@sigizi.test</td><td>password</td></tr>
                    <tr><td>Orang Tua</td><td>ortu1@sigizi.test</td><td>password</td></tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
