@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Katalog Buku</h2>
        <p class="page-subtitle">Kelola koleksi perpustakaan dan ketersediaan stok.</p>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku</a>
</div>
<div class="table-wrap">
<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->publisher }}</td>
            <td>{{ $book->year }}</td>
            <td>{{ $book->stock }}</td>
            <td>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection
