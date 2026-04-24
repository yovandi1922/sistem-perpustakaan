@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Riwayat Pinjaman Saya</h2>
        <p class="page-subtitle">Pantau status approval, pinjaman aktif, dan tenggat pengembalian.</p>
    </div>
</div>

@php
    $overdueCount = $loans->filter(function ($loan) {
        return $loan->approved_at && $loan->status === 'borrowed' && $loan->due_date && $loan->due_date->isPast();
    })->count();
@endphp

@if($overdueCount > 0)
    <div class="alert alert-warning">
        Anda memiliki {{ $overdueCount }} pinjaman melewati tenggat. Segera hubungi admin untuk proses pengembalian.
    </div>
@endif

<div class="table-wrap">
<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tenggat</th>
            <th>Tanggal Kembali</th>
            <th>Status Approval</th>
            <th>Status Pinjaman</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>
                    {{ $loan->due_date ?? '-' }}
                    @if($loan->approved_at && $loan->status === 'borrowed' && $loan->due_date && $loan->due_date->isPast())
                        <span class="badge bg-danger ms-1">Terlambat</span>
                    @endif
                </td>
                <td>{{ $loan->return_date ?? '-' }}</td>
                <td>
                    @if($loan->isPendingApproval())
                        <span class="badge bg-info text-dark">Menunggu Approval</span>
                    @elseif($loan->rejected_at)
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-success">Disetujui</span>
                    @endif
                </td>
                <td>
                    @if($loan->rejected_at)
                        <span class="badge bg-danger">Rejected</span>
                    @elseif($loan->isPendingApproval())
                        <span class="badge bg-secondary">Belum Aktif</span>
                    @elseif($loan->status === 'returned')
                        <span class="badge bg-success">Dikembalikan</span>
                    @else
                        <span class="badge bg-warning text-dark">Dipinjam</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada riwayat pinjaman.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
