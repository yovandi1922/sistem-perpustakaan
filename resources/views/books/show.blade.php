@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h2 class="page-title">Detail Buku</h2>
            <p class="page-subtitle">Ringkasan metadata buku di katalog.</p>
        </div>
    </div>

    <div class="soft-card">
        <div class="card-body">
            <p><strong>Judul:</strong> {{ $book->title }}</p>
            <p><strong>Penulis:</strong> {{ $book->author }}</p>
            <p><strong>Penerbit:</strong> {{ $book->publisher }}</p>
            <p><strong>Tahun:</strong> {{ $book->year }}</p>
            <p class="mb-0"><strong>Stok:</strong> {{ $book->stock }}</p>
        </div>
    </div>

    <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
