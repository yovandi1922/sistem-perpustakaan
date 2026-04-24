@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Transaksi Peminjaman</h2>
        <p class="page-subtitle">Pantau approval, status pinjaman, dan tenggat pengembalian.</p>
    </div>
    <a href="{{ route('loans.create') }}" class="btn btn-primary">Pinjam Buku</a>
</div>
<div class="table-wrap">
<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Tenggat</th>
            <th>Tgl Kembali</th>
            <th>Status Approval</th>
            <th>Status Pinjaman</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($loans as $loan)
        <tr>
            <td>{{ $loan->member->name }}</td>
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
                @elseif($loan->status == 'returned')
                    <span class="badge bg-success">Dikembalikan</span>
                @elseif($loan->approved_at)
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @else
                    <span class="badge bg-secondary">Belum Aktif</span>
                @endif
            </td>
            <td>
                @if($loan->isPendingApproval())
                <form action="{{ route('loans.approve', $loan) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-primary btn-sm" onclick="return confirm('Approve permintaan ini?')">Approve</button>
                </form>
                <form action="{{ route('loans.reject', $loan) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Tolak permintaan ini?')">Tolak</button>
                </form>
                @elseif($loan->status == 'borrowed' && $loan->approved_at && !$loan->rejected_at)
                <form action="{{ route('loans.return', $loan) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pengembalian?')">Kembalikan</button>
                </form>
                @endif
                <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline">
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
