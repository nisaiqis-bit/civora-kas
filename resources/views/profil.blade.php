@extends('layouts.app')
@section('title', 'Profil saya')
@section('content')
<div class="page-head"><h1 class="page-title">Profil saya</h1></div>

<form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="panel form-narrow">
    @csrf
    <div class="d-flex align-items-center gap-3 mb-3">
        <span id="foto-preview">@include('partials.avatar', ['user' => $user, 'size' => 96])</span>
        <div>
            <div class="fw-bold fs-5">{{ $user->nama }}</div>
            <div class="text-secondary">{{ ucfirst($user->role) }} &middot; {{ $user->username }}</div>
        </div>
    </div>

    @include('partials.foto-field', ['user' => $user])

    <button class="btn btn-primary">Simpan foto</button>
</form>
@endsection
