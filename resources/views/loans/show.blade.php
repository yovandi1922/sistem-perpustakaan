@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h2 class="page-title">Detail Transaksi</h2>
            <p class="page-subtitle">Ringkasan data peminjaman per transaksi.</p>
        </div>
    </div>

    <div class="soft-card">
        <div class="card-body">
            <p><strong>Anggota:</strong> {{ $loan->member->name }}</p>
            <p><strong>Buku:</strong> {{ $loan->book->title }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $loan->loan_date }}</p>
            <p><strong>Tenggat:</strong> {{ $loan->due_date ?? '-' }}</p>
            <p><strong>Tanggal Kembali:</strong> {{ $loan->return_date ?? '-' }}</p>
            <p class="mb-0">
                <strong>Status:</strong>
                @if($loan->status === 'borrowed')
                    Dipinjam
                @else
                    Dikembalikan
                @endif
            </p>
        </div>
    </div>

    <a href="{{ route('loans.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
