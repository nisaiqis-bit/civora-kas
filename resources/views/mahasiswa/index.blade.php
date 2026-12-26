@extends('layouts.app')
@section('title', 'Data mahasiswa')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Data mahasiswa</h1>
        <p class="page-sub">Peserta kas kelas beserta akun loginnya.</p>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">Tambah mahasiswa</a>
</div>

<form method="GET" class="mb-3 d-flex gap-2" style="max-width:420px">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama atau NIM" aria-label="Cari">
    <button class="btn btn-outline-primary">Cari</button>
</form>

<div class="panel panel-flush">
    <div class="table-responsive">
        <table class="table tbl">
            <thead><tr><th>NIM</th><th>Nama</th><th>Username</th><th>Kelas</th><th>HP</th><th class="num">Aksi</th></tr></thead>
            <tbody>
            @forelse($daftar as $m)
                <tr>
                    <td>{{ $m->nim }}</td>
                    <td><div class="d-flex align-items-center gap-2">@include('partials.avatar', ['user' => $m->user, 'size' => 32]){{ $m->user->nama }}</div></td>
                    <td>{{ $m->user->username }}</td>
                    <td>{{ $m->kelas }}</td>
                    <td>{{ $m->phone ?? '-' }}</td>
                    <td class="num">
                        <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form method="POST" action="{{ route('mahasiswa.destroy', $m) }}" class="d-inline"
                              onsubmit="return confirm('Hapus {{ addslashes($m->user->nama) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada mahasiswa. Tambahkan mahasiswa pertama.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
