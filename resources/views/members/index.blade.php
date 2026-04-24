@extends('layouts.app')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Data Anggota</h2>
        <p class="page-subtitle">Profil anggota aktif beserta akun login terkait.</p>
    </div>
    <a href="{{ route('members.create') }}" class="btn btn-primary">Tambah Anggota</a>
</div>
<div class="table-wrap">
<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email Akun</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($members as $member)
        <tr>
            <td>{{ $member->name }}</td>
            <td>{{ optional($member->user)->email ?? '-' }}</td>
            <td>{{ $member->address }}</td>
            <td>{{ $member->phone }}</td>
            <td>
                <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline">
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
