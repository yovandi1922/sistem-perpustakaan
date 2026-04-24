@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Tambah Buku Baru</h2>
        <p class="page-subtitle">Isi detail buku secara lengkap agar mudah ditelusuri.</p>
    </div>
</div>
<div class="form-card">
<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="author" class="form-control" required value="{{ old('author') }}">
    </div>
    <div class="mb-3">
        <label>Penerbit</label>
        <input type="text" name="publisher" class="form-control" required value="{{ old('publisher') }}">
    </div>
    <div class="mb-3">
        <label>Tahun</label>
        <input type="number" name="year" class="form-control" required value="{{ old('year') }}">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" required value="{{ old('stock') }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
