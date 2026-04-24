@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Approval Akun User</h2>
        <p class="page-subtitle">Validasi pendaftaran baru sebelum akun dapat digunakan.</p>
    </div>
</div>

<div class="table-wrap">
<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Dibuat Pada</th>
            <th style="width: 220px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pendingUsers as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at }}</td>
                <td>
                    <form action="{{ route('users.approvals.approve', $user) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-success btn-sm" onclick="return confirm('Approve akun ini?')">Approve</button>
                    </form>
                    <form action="{{ route('users.approvals.reject', $user) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Tolak akun ini?')">Tolak</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Tidak ada akun user yang menunggu approval.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
