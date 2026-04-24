@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Katalog Buku</h2>
        <p class="page-subtitle">Temukan buku favorit lalu kirim pengajuan peminjaman.</p>
    </div>
    <form method="GET" action="{{ route('user.catalog.index') }}" class="d-flex" role="search">
        <input type="text" class="form-control me-2" name="q" value="{{ $q }}" placeholder="Cari judul, penulis, penerbit">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
    </form>
</div>

<div class="alert alert-info">
    Pengajuan yang disetujui admin memiliki tenggat pengembalian default <strong>7 hari</strong> sejak tanggal persetujuan.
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
            <th style="width: 160px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->publisher }}</td>
                <td>{{ $book->year }}</td>
                <td>{{ $book->stock }}</td>
                <td>
                    @if($book->stock > 0)
                        <form method="POST" action="{{ route('user.catalog.borrow', $book) }}">
                            @csrf
                            <button class="btn btn-sm btn-primary" type="submit">Ajukan Pinjam</button>
                        </form>
                    @else
                        <span class="badge bg-secondary">Stok Habis</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Data buku tidak ditemukan.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
