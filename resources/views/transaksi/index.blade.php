@extends('layouts.app')
@section('title', 'Pemasukan & pengeluaran')
@section('content')
@php($bendahara = auth()->user()->isBendahara())
<div class="page-head">
    <div>
        <h1 class="page-title">Pemasukan &amp; pengeluaran</h1>
        <p class="page-sub">Catatan keuangan kas kelas yang terbuka untuk semua anggota.</p>
    </div>
    @if($bendahara)
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Catat transaksi</a>
    @endif
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="panel"><div class="stat-label">Total pemasukan</div><div class="stat money-in">@rp($ringkasan['pemasukan'])</div></div></div>
    <div class="col-md-4"><div class="panel"><div class="stat-label">Total pengeluaran</div><div class="stat money-out">@rp($ringkasan['pengeluaran'])</div></div></div>
    <div class="col-md-4"><div class="panel"><div class="stat-label">Saldo kas</div><div class="stat">@rp($ringkasan['saldo'])</div></div></div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="jenis" class="form-select" aria-label="Jenis">
            <option value="">Semua jenis</option>
            <option value="pemasukan" @selected(($filter['jenis'] ?? '') === 'pemasukan')>Pemasukan</option>
            <option value="pengeluaran" @selected(($filter['jenis'] ?? '') === 'pengeluaran')>Pengeluaran</option>
        </select>
    </div>
    <div class="col-6 col-md-3"><input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control" aria-label="Dari tanggal"></div>
    <div class="col-6 col-md-3"><input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control" aria-label="Sampai tanggal"></div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100">Terapkan</button></div>
</form>

<div class="panel panel-flush">
    <div class="table-responsive">
        <table class="table tbl">
            <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="num">Jumlah</th><th>Dicatat oleh</th>@if($bendahara)<th class="num">Aksi</th>@endif</tr></thead>
            <tbody>
            @forelse($daftar as $t)
                <tr>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td><span class="chip chip-{{ $t->jenis_transaksi }}">{{ ucfirst($t->jenis_transaksi) }}</span></td>
                    <td>{{ $t->keterangan }}</td>
                    <td class="num {{ $t->jenis_transaksi === 'pemasukan' ? 'money-in' : 'money-out' }}">
                        {{ $t->jenis_transaksi === 'pemasukan' ? '+' : '-' }} @rp($t->jumlah)
                    </td>
                    <td>{{ $t->user->nama }}</td>
                    @if($bendahara)
                    <td class="num">
                        @if($t->id_pembayaran)
                            <span class="small text-secondary">Otomatis dari pembayaran</span>
                        @else
                            <a href="{{ route('transaksi.edit', $t) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            <form method="POST" action="{{ route('transaksi.destroy', $t) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $bendahara ? 6 : 5 }}" class="empty">Belum ada transaksi kas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
