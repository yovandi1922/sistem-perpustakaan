<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/library-theme.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-wrap">
        <div class="auth-card fade-in">
            <div class="row g-0">
                <div class="col-lg-5 auth-left d-none d-lg-block">
                    <h2>Bookish Library</h2>
                    <p class="mb-3">Kelola koleksi, anggota, dan sirkulasi buku dengan pengalaman modern yang tetap hangat seperti ruang baca.</p>
                    <ul class="book-list">
                        <li>Approval akun user oleh admin</li>
                        <li>Approval pengajuan pinjaman</li>
                        <li>Monitoring tenggat pengembalian</li>
                    </ul>
                </div>

                <div class="col-lg-7 auth-right">
                    <h1 class="auth-title">Masuk ke Akun Anda</h1>
                    <p class="text-muted mb-3">Selamat datang kembali di dashboard perpustakaan.</p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </form>

                    <div class="text-center mt-3">
                        <span class="text-muted">Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="text-decoration-none">Daftar di sini</a>
                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        Akun demo admin: admin@perpus.test / admin123
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
