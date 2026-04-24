@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit Data Buku</h2>
        <p class="page-subtitle">Perbarui informasi buku sesuai kondisi terbaru.</p>
    </div>
</div>
<div class="form-card">
<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" required value="{{ old('title', $book->title) }}">
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="author" class="form-control" required value="{{ old('author', $book->author) }}">
    </div>
    <div class="mb-3">
        <label>Penerbit</label>
        <input type="text" name="publisher" class="form-control" required value="{{ old('publisher', $book->publisher) }}">
    </div>
    <div class="mb-3">
        <label>Tahun</label>
        <input type="number" name="year" class="form-control" required value="{{ old('year', $book->year) }}">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" required value="{{ old('stock', $book->stock) }}">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
