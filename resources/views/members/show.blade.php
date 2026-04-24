@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h2 class="page-title">Detail Anggota</h2>
            <p class="page-subtitle">Informasi profil peminjam dan akun terkait.</p>
        </div>
    </div>

    <div class="soft-card">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $member->name }}</p>
            <p><strong>Email Akun:</strong> {{ optional($member->user)->email ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $member->address }}</p>
            <p class="mb-0"><strong>Telepon:</strong> {{ $member->phone }}</p>
        </div>
    </div>

    <a href="{{ route('members.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
