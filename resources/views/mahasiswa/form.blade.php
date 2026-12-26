@extends('layouts.app')
@section('title', $mahasiswa ? 'Ubah mahasiswa' : 'Tambah mahasiswa')
@section('content')
<div class="page-head"><h1 class="page-title">{{ $mahasiswa ? 'Ubah mahasiswa' : 'Tambah mahasiswa' }}</h1></div>

<form method="POST" class="panel form-narrow" enctype="multipart/form-data"
      action="{{ $mahasiswa ? route('mahasiswa.update', $mahasiswa) : route('mahasiswa.store') }}">
    @csrf
    @if($mahasiswa) @method('PUT') @endif

    <div class="d-flex align-items-center gap-3 mb-3">
        <span id="foto-preview">@include('partials.avatar', ['user' => $mahasiswa?->user ?? new \App\Models\User(['nama' => old('nama', '?')]), 'size' => 96])</span>
        <div class="flex-grow-1">@include('partials.foto-field', ['user' => $mahasiswa?->user])</div>
    </div>
    <div class="mb-3">
        <label for="nama" class="form-label">Nama lengkap</label>
        <input id="nama" name="nama" class="form-control" value="{{ old('nama', $mahasiswa?->user->nama) }}" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input id="nim" name="nim" class="form-control" value="{{ old('nim', $mahasiswa?->nim) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input id="kelas" name="kelas" class="form-control" value="{{ old('kelas', $mahasiswa?->kelas ?? 'SI C') }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Nomor HP</label>
        <input id="phone" name="phone" class="form-control" value="{{ old('phone', $mahasiswa?->phone) }}">
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="username" class="form-label">Username login</label>
            <input id="username" name="username" class="form-control" value="{{ old('username', $mahasiswa?->user->username) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" {{ $mahasiswa ? '' : 'required' }}>
            @if($mahasiswa)<div class="form-text">Kosongkan jika tidak ingin mengubah.</div>@endif
        </div>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection
