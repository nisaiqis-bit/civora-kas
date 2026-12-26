@extends('layouts.app')
@section('title', $transaksi ? 'Ubah transaksi' : 'Catat transaksi')
@section('content')
<div class="page-head"><h1 class="page-title">{{ $transaksi ? 'Ubah transaksi kas' : 'Catat transaksi kas' }}</h1></div>

<form method="POST" class="panel form-narrow"
      action="{{ $transaksi ? route('transaksi.update', $transaksi) : route('transaksi.store') }}">
    @csrf
    @if($transaksi) @method('PUT') @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="jenis_transaksi" class="form-label">Jenis</label>
            <select id="jenis_transaksi" name="jenis_transaksi" class="form-select" required>
                @foreach(['pengeluaran' => 'Pengeluaran', 'pemasukan' => 'Pemasukan lain (donasi, dll.)'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('jenis_transaksi', $transaksi?->jenis_transaksi ?? 'pengeluaran') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" class="form-control"
                   value="{{ old('tanggal', $transaksi?->tanggal->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="jumlah" class="form-label">Jumlah (Rp)</label>
        <input id="jumlah" type="number" name="jumlah" min="1" step="1" class="form-control"
               value="{{ old('jumlah', $transaksi ? (int) $transaksi->jumlah : '') }}" required>
    </div>
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3" class="form-control" required>{{ old('keterangan', $transaksi?->keterangan) }}</textarea>
        <div class="form-text">Contoh: Beli spidol papan tulis.</div>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('transaksi.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection
