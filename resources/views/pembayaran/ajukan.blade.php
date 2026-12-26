@extends('layouts.app')
@section('title', 'Ajukan pembayaran')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Ajukan pembayaran kas</h1>
        <p class="page-sub">Bendahara akan memverifikasi pengajuan Anda.</p>
    </div>
</div>

@if(! $periode)
    <div class="panel empty">Belum ada periode kas yang aktif.</div>
@elseif($existing && $existing->status !== 'ditolak')
    <div class="panel form-narrow">
        <div class="fw-bold mb-1">Kas {{ $periode->label }}</div>
        <span class="chip chip-{{ $existing->status }}">{{ ucfirst($existing->status) }}</span>
        <p class="mt-3 mb-0 text-secondary">
            {{ $existing->status === 'lunas' ? 'Pembayaran Anda sudah diterima.' : 'Pengajuan Anda sedang menunggu verifikasi bendahara.' }}
        </p>
    </div>
@else
    <form method="POST" action="{{ route('ajukan.store') }}" enctype="multipart/form-data" class="panel form-narrow">
        @csrf
        @if($existing)
            <div class="alert alert-warning">Pengajuan sebelumnya ditolak. Anda bisa mengajukan ulang.</div>
        @endif

        <div class="mb-3">
            <div class="stat-label">Periode</div>
            <div class="fw-bold">{{ $periode->label }}</div>
        </div>
        <div class="mb-3">
            <div class="stat-label">Nominal yang dibayar</div>
            <div class="fw-bold fs-4">@rp($periode->nominal_kas)</div>
        </div>
        <div class="mb-3">
            <label for="metode_bayar" class="form-label">Metode pembayaran</label>
            <select id="metode_bayar" name="metode_bayar" class="form-select" required>
                @foreach(['tunai' => 'Tunai (serahkan ke bendahara)', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('metode_bayar', 'transfer') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="bukti_bayar" class="form-label">Bukti pembayaran</label>
            <input id="bukti_bayar" type="file" name="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
            <div class="form-text">Wajib untuk transfer dan QRIS. Format JPG, PNG, atau PDF, maksimal 2 MB.</div>
        </div>
        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="2" class="form-control">{{ old('keterangan') }}</textarea>
        </div>

        <button class="btn btn-primary">Kirim pengajuan</button>
        <a href="{{ route('dashboard') }}" class="btn btn-link">Batal</a>
    </form>
@endif
@endsection
