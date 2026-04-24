<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Sederhana</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/library-theme.css') }}" rel="stylesheet">
</head>
<body class="library-body">
    <nav class="navbar navbar-expand-lg navbar-dark main-navbar mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">
                <span class="brand-seal">LIB</span>
                <span>Bookish Library</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="/books">Buku</a></li>
                            <li class="nav-item"><a class="nav-link" href="/members">Anggota</a></li>
                            <li class="nav-item"><a class="nav-link" href="/loans">Transaksi</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('users.approvals.index') }}">Approval User</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('user.catalog.index') }}">Katalog Buku</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('user.loans.index') }}">Pinjaman Saya</a></li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item me-2 d-flex align-items-center">
                            <span class="user-pill">{{ Auth::user()->name }} ({{ strtoupper(Auth::user()->role) }})</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-link nav-link" type="submit">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="page-shell fade-in">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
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
        @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
