@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Tambah Anggota</h2>
        <p class="page-subtitle">Lengkapi data jaminan dan akun login anggota.</p>
    </div>
</div>
<div class="form-card">
<form action="{{ route('members.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="address" class="form-control" required value="{{ old('address') }}">
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
    </div>
    <hr>
    <h5>Data Akun Login</h5>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
        <small class="text-muted">Minimal 6 karakter.</small>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
