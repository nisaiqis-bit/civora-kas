@extends('layouts.app')
@section('title', 'Riwayat pembayaran')
@section('content')
@php($bendahara = auth()->user()->isBendahara())
<div class="page-head">
    <div>
        <h1 class="page-title">Riwayat pembayaran</h1>
        <p class="page-sub">Seluruh pembayaran kas mahasiswa.</p>
    </div>
    @if($bendahara)
        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">Catat pembayaran</a>
    @elseif(auth()->user()->role === 'mahasiswa')
        <a href="{{ route('ajukan.create') }}" class="btn btn-primary">Ajukan pembayaran</a>
    @endif
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="search" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Cari nama atau NIM" aria-label="Cari"></div>
    <div class="col-6 col-md-3">
        <select name="id_periode" class="form-select" aria-label="Periode">
            <option value="">Semua periode</option>
            @foreach($periodeList as $p)
                <option value="{{ $p->id_periode }}" @selected(($filter['id_periode'] ?? '') == $p->id_periode)>{{ $p->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="status" class="form-select" aria-label="Status">
            <option value="">Semua status</option>
            @foreach(['menunggu', 'lunas', 'ditolak'] as $s)
                <option value="{{ $s }}" @selected(($filter['status'] ?? '') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Terapkan</button></div>
</form>

<div class="panel panel-flush">
    <div class="table-responsive">
        <table class="table tbl">
            <thead>
                <tr><th>Tanggal</th><th>Mahasiswa</th><th>Periode</th><th class="num">Jumlah</th><th>Metode</th><th>Status</th><th>Bukti</th>@if($bendahara)<th class="num">Aksi</th>@endif</tr>
            </thead>
            <tbody>
            @forelse($daftar as $p)
                <tr>
                    <td>{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                    <td><div class="d-flex align-items-center gap-2">@include('partials.avatar', ['user' => $p->mahasiswa->user, 'size' => 32])<div>{{ $p->mahasiswa->user->nama }}<div class="small text-secondary">{{ $p->mahasiswa->nim }}</div></div></div></td>
                    <td>{{ $p->periode->label }}</td>
                    <td class="num">@rp($p->jumlah_bayar)</td>
                    <td>{{ ucfirst($p->metode_bayar) }}</td>
                    <td><span class="chip chip-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        @if($p->bukti_bayar)
                            <a href="{{ asset('storage/' . $p->bukti_bayar) }}" target="_blank" rel="noopener">Lihat</a>
                        @else - @endif
                    </td>
                    @if($bendahara)
                    <td class="num">
                        @if($p->status === 'menunggu')
                            <form method="POST" action="{{ route('pembayaran.verifikasi', $p) }}" class="d-inline">
                                @csrf <input type="hidden" name="status" value="lunas">
                                <button class="btn btn-sm btn-primary">Terima</button>
                            </form>
                            <form method="POST" action="{{ route('pembayaran.verifikasi', $p) }}" class="d-inline">
                                @csrf <input type="hidden" name="status" value="ditolak">
                                <button class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                        @endif
                        <a href="{{ route('pembayaran.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form method="POST" action="{{ route('pembayaran.destroy', $p) }}" class="d-inline"
                              onsubmit="return confirm('Hapus pembayaran ini? Pemasukan kas terkait ikut terhapus.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $bendahara ? 8 : 7 }}" class="empty">Tidak ada pembayaran yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
