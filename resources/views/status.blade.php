@extends('layouts.app')
@section('title', 'Status pembayaran')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Status pembayaran</h1>
        <p class="page-sub">{{ $periode ? 'Periode ' . $periode->label : 'Belum ada periode kas.' }}</p>
    </div>
    <form method="GET" class="d-flex flex-wrap gap-2">
        <select name="id_periode" class="form-select w-auto" onchange="this.form.submit()" aria-label="Pilih periode">
            @foreach($periodeList as $p)
                <option value="{{ $p->id_periode }}" @selected($periode && $periode->id_periode === $p->id_periode)>
                    {{ $p->label }}{{ $p->status_periode === 'aktif' ? ' (aktif)' : '' }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-select w-auto" onchange="this.form.submit()" aria-label="Filter status">
            <option value="">Semua status</option>
            @foreach($statusList as $k => $label)
                <option value="{{ $k }}" @selected($status === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="search" name="q" value="{{ $q }}" class="form-control w-auto" placeholder="Cari nama atau NIM" aria-label="Cari">
        <button class="btn btn-outline-primary">Cari</button>
        @if($status || $q !== '')
            <a href="{{ route('status', ['id_periode' => $periode?->id_periode]) }}" class="btn btn-link">Reset</a>
        @endif
    </form>
</div>

@if($periode)
<div class="row g-3 mb-3">
    @foreach($statusList as $k => $label)
        <div class="col-6 col-md-3">
            <a href="{{ route('status', array_filter(['id_periode' => $periode->id_periode, 'status' => $status === $k ? null : $k, 'q' => $q])) }}"
               class="panel d-block text-decoration-none text-reset {{ $status === $k ? 'panel-active' : '' }}" @if($status === $k) aria-current="true" @endif>
                <div class="stat">{{ $hitung[$k] }}</div><div class="stat-label">{{ $label }}</div>
            </a>
        </div>
    @endforeach
</div>

<div class="panel panel-flush">
    <div class="table-responsive">
        <table class="table tbl">
            <thead><tr><th>NIM</th><th>Nama</th><th>Status</th><th>Tanggal bayar</th><th class="num">Jumlah</th></tr></thead>
            <tbody>
            @forelse($baris as $b)
                <tr>
                    <td>{{ $b->mahasiswa->nim }}</td>
                    <td><div class="d-flex align-items-center gap-2">@include('partials.avatar', ['user' => $b->mahasiswa->user, 'size' => 32]){{ $b->mahasiswa->user->nama }}</div></td>
                    <td>
                        @if($b->pembayaran)
                            <span class="chip chip-{{ $b->pembayaran->status }}">{{ ucfirst($b->pembayaran->status) }}</span>
                        @else
                            <span class="chip chip-belum">Belum bayar</span>
                        @endif
                    </td>
                    <td>{{ $b->pembayaran?->tanggal_bayar->format('d/m/Y') ?? '-' }}</td>
                    <td class="num">{{ $b->pembayaran ? 'Rp ' . number_format($b->pembayaran->jumlah_bayar, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">{{ ($status || $q !== '') ? 'Tidak ada mahasiswa yang cocok dengan filter.' : 'Belum ada data mahasiswa.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="panel empty">Belum ada periode kas.</div>
@endif
@endsection
