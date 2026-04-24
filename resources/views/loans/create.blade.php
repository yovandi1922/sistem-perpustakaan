@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Input Peminjaman Admin</h2>
        <p class="page-subtitle">Buat transaksi langsung dan tetapkan lama pinjam.</p>
    </div>
</div>
<div class="form-card">
<form action="{{ route('loans.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Anggota</label>
        <select name="member_id" class="form-control" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach($members as $member)
                <option value="{{ $member->id }}">{{ $member->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Buku</label>
        <select name="book_id" class="form-control" required>
            <option value="">-- Pilih Buku --</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }} (Stok: {{ $book->stock }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Lama Pinjam (hari)</label>
        <input type="number" name="loan_days" class="form-control" min="1" max="30" value="{{ old('loan_days', 7) }}" required>
    </div>
    <button class="btn btn-primary">Pinjam</button>
    <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
