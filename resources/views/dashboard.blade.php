@extends('layouts.app')
@section('title', 'Ringkasan kas')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Ringkasan kas</h1>
        <p class="page-sub">Saldo dihitung otomatis dari total pemasukan dikurangi pengeluaran.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="saldo-card h-100">
            <div class="label">Saldo kas saat ini</div>
            <div class="value">@rp($ringkasan['saldo'])</div>
            <div class="split">
                <div><span style="color:#9db8ac">Total pemasukan</span><b>@rp($ringkasan['pemasukan'])</b></div>
                <div><span style="color:#9db8ac">Total pengeluaran</span><b>@rp($ringkasan['pengeluaran'])</b></div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel h-100">
            @if($periode)
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="stat-label">Periode aktif</div>
                        <div class="fw-bold fs-5">{{ $periode->label }}</div>
                    </div>
                    <div class="text-end">
                        <div class="stat-label">Nominal kas</div>
                        <div class="fw-bold">@rp($periode->nominal_kas)</div>
                    </div>
                </div>
                @php($persen = $totalMahasiswa ? round($lunas / $totalMahasiswa * 100) : 0)
                <div class="progress mb-2" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ $persen }}%"></div>
                </div>
                <div class="stat-label mb-3">{{ $lunas }} dari {{ $totalMahasiswa }} mahasiswa sudah lunas</div>
                <div class="d-flex gap-4">
                    <div><div class="stat">{{ $lunas }}</div><div class="stat-label">Lunas</div></div>
                    <div><div class="stat">{{ $menunggu }}</div><div class="stat-label">Menunggu</div></div>
                    <div><div class="stat">{{ $belum }}</div><div class="stat-label">Belum bayar</div></div>
                </div>
            @else
                <div class="empty">
                    Belum ada periode kas yang aktif.
                    @if(auth()->user()->isBendahara())
                        <div class="mt-2"><a href="{{ route('periode.create') }}" class="btn btn-sm btn-primary">Buat periode kas</a></div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@if(auth()->user()->role === 'mahasiswa' && $periode)
    <div class="panel mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="fw-semibold">Kas {{ $periode->label }} milik Anda</div>
            @if($saya)
                <span class="chip chip-{{ $saya->status }}">{{ ucfirst($saya->status) }}</span>
            @else
                <span class="chip chip-belum">Belum bayar</span>
            @endif
        </div>
        @if(! $saya || $saya->status === 'ditolak')
            <a href="{{ route('ajukan.create') }}" class="btn btn-primary">Ajukan pembayaran</a>
        @endif
    </div>
@endif

@if(auth()->user()->isBendahara() && $menunggu > 0)
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>{{ $menunggu }} pengajuan pembayaran menunggu verifikasi.</span>
        <a href="{{ route('pembayaran.index', ['status' => 'menunggu']) }}" class="btn btn-sm btn-primary">Verifikasi sekarang</a>
    </div>
@endif

<div class="panel panel-flush">
    <div class="d-flex justify-content-between align-items-center p-3 pb-2">
        <h2 class="fs-6 fw-bold m-0">Transaksi terakhir</h2>
        <a href="{{ route('transaksi.index') }}" class="small">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table tbl">
            <thead><tr><th>Tanggal</th><th>Keterangan</th><th class="num">Jumlah</th></tr></thead>
            <tbody>
            @forelse($terakhir as $t)
                <tr>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $t->keterangan }}</td>
                    <td class="num {{ $t->jenis_transaksi === 'pemasukan' ? 'money-in' : 'money-out' }}">
                        {{ $t->jenis_transaksi === 'pemasukan' ? '+' : '-' }} @rp($t->jumlah)
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">Belum ada transaksi kas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
