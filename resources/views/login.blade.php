{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Perpustakaan Sahabat Literasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg,#0b2348,#102e63);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .login-wrapper{
            background:#ffffff;
            border-radius:24px;
            box-shadow:0 20px 60px rgba(0,0,0,.15);
            overflow:hidden;
            max-width:1000px;
            width:100%;
        }

        .left-side{
            background:#0b2348;
            color:white;
            padding:60px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .left-side h1{
            font-weight:900;
            font-size:42px;
        }

        .right-side{
            padding:60px;
        }

        .form-control{
            border-radius:14px;
            padding:12px;
        }

        .btn-login{
            background:#0b2348;
            border:none;
            border-radius:14px;
            padding:12px;
            font-weight:700;
        }

        .btn-login:hover{
            background:#081c3a;
        }

        @media(max-width:768px){
            .left-side{
                display:none;
            }
            .right-side{
                padding:40px;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper row g-0">

    {{-- Left Branding --}}
    <div class="col-md-6 left-side">
        <h1>Selamat Datang 👋</h1>
        <p class="mt-3">
            Masuk untuk mengakses koleksi bacaan dan fitur lengkap 
            di Perpustakaan Sahabat Literasi.
        </p>
    </div>

    {{-- Right Form --}}
    <div class="col-md-6 right-side">

        <h4 class="mb-4 fw-bold">Login Akun</h4>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                    placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Masukkan password" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember">
                    <label class="form-check-label">Remember me</label>
                </div>
                <a href="#" class="text-decoration-none fw-semibold">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-login text-white w-100">
                Login
            </button>

            <div class="text-center mt-3">
                <span class="text-muted">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">
                    Daftar
                </a>
            </div>
            
            <div class="text-center mt-2">
                <a href="{{ route('landing') }}" class="text-muted text-decoration-none">
                    ← Kembali ke Beranda
                </a>
            </div>
        </form>

    </div>

</div>

</body>
</html>