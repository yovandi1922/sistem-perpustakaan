@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ruang Baca Digital</h1>
        <p class="page-subtitle">Dashboard utama untuk mengelola aktivitas perpustakaan.</p>
    </div>
</div>

<div class="soft-card">
    <div class="card-body">
        @if(auth()->user()->isAdmin())
            <p class="mb-2">Anda login sebagai <strong>ADMIN</strong>. Kelola katalog buku, anggota, serta persetujuan akun dan peminjaman dari panel navigasi.</p>
            <div class="stat-grid">
                <div class="stat-item">
                    <div class="label">Kelola Katalog</div>
                    <div class="value">Buku & Anggota</div>
                </div>
                <div class="stat-item">
                    <div class="label">Operasional</div>
                    <div class="value">Approval & Transaksi</div>
                </div>
                <div class="stat-item">
                    <div class="label">Akses Cepat</div>
                    <div class="value"><a href="{{ route('users.approvals.index') }}" class="text-decoration-none">Review User Baru</a></div>
                </div>
            </div>
        @else
            <p class="mb-2">Anda login sebagai <strong>USER</strong>. Jelajahi katalog, ajukan pinjaman, lalu pantau status approval dan tenggat pengembalian.</p>
            <div class="stat-grid">
                <div class="stat-item">
                    <div class="label">Mulai Jelajah</div>
                    <div class="value"><a href="{{ route('user.catalog.index') }}" class="text-decoration-none">Buka Katalog Buku</a></div>
                </div>
                <div class="stat-item">
                    <div class="label">Pinjaman Saya</div>
                    <div class="value"><a href="{{ route('user.loans.index') }}" class="text-decoration-none">Cek Riwayat</a></div>
                </div>
                <div class="stat-item">
                    <div class="label">Catatan</div>
                    <div class="value">Perhatikan tenggat</div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
