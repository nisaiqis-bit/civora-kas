@extends('layouts.app')
@section('title', 'Periode kas')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Periode kas</h1>
        <p class="page-sub">Setiap periode punya nominal kas sendiri. Hanya satu periode yang bisa aktif.</p>
    </div>
    <a href="{{ route('periode.create') }}" class="btn btn-primary">Tambah periode</a>
</div>

<div class="panel panel-flush">
    <div class="table-responsive">
        <table class="table tbl">
            <thead><tr><th>Periode</th><th class="num">Nominal kas</th><th>Status</th><th class="num">Pembayaran</th><th class="num">Aksi</th></tr></thead>
            <tbody>
            @forelse($daftar as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->label }}</td>
                    <td class="num">@rp($p->nominal_kas)</td>
                    <td><span class="chip chip-{{ $p->status_periode }}">{{ ucfirst($p->status_periode) }}</span></td>
                    <td class="num">{{ $p->pembayaran_count }}</td>
                    <td class="num">
                        <a href="{{ route('periode.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form method="POST" action="{{ route('periode.destroy', $p) }}" class="d-inline"
                              onsubmit="return confirm('Hapus periode {{ $p->label }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Belum ada periode. Buat periode agar pembayaran bisa dicatat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $daftar->links() }}</div>
@endsection
