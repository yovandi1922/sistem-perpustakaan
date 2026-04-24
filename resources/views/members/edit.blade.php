@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit Anggota</h2>
        <p class="page-subtitle">Perbarui profil anggota serta informasi akun login.</p>
    </div>
</div>
<div class="form-card">
<form action="{{ route('members.update', $member) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $member->name) }}">
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="address" class="form-control" required value="{{ old('address', $member->address) }}">
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="phone" class="form-control" required value="{{ old('phone', $member->phone) }}">
    </div>
    <hr>
    <h5>Data Akun Login</h5>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email', optional($member->user)->email) }}">
    </div>
    <div class="mb-3">
        <label>Password Baru (opsional)</label>
        <input type="password" name="password" class="form-control">
        <small class="text-muted">Isi hanya jika ingin mengganti password.</small>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
