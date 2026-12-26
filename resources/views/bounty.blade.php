@extends('layouts.app')
@section('title', 'Bounty belum bayar')
@php($bendahara = auth()->user()->isBendahara())
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Bounty belum bayar</h1>
        <p class="page-sub">{{ $periode ? 'Mahasiswa yang belum membayar kas ' . $periode->label . '.' : 'Belum ada periode kas yang aktif.' }}</p>
    </div>
</div>

@if($periode)
<div class="row g-3">
    <div class="col-lg-6">
        <div class="panel panel-flush">
            <div class="p-3 pb-2 fw-bold">Daftar belum bayar ({{ $belum->count() }})</div>
            <div class="table-responsive">
                <table class="table tbl">
                    <thead><tr><th>NIM</th><th>Nama</th><th>HP</th>@if($bendahara)<th class="text-end">Chat</th>@endif</tr></thead>
                    <tbody>
                    @forelse($belum as $m)
                        <tr>
                            <td>{{ $m->nim }}</td>
                            <td>{{ $m->user->nama }}</td>
                            <td>{{ $m->phone ?? '-' }}</td>
                            @if($bendahara)
                                <td class="text-end">
                                    @if($m->wa_link)
                                        <a href="{{ $m->wa_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-wa" title="Chat WhatsApp {{ $m->user->nama }}">
                                            Chat
                                        </a>
                                    @else
                                        <span class="small text-secondary" title="Nomor HP kosong atau tidak valid">—</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ $bendahara ? 4 : 3 }}" class="empty">Semua mahasiswa sudah membayar kas periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel">
            <div class="fw-bold mb-2">Teks penagihan</div>
            @if($teks)
                <textarea id="teks" class="form-control mb-2" rows="12" readonly>{{ $teks }}</textarea>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($bendahara)
                        @if($grupSiap)
                            <form method="POST" action="{{ route('bounty.tagih') }}" id="form-tagih">
                                @csrf
                                <button type="submit" class="btn btn-wa" id="btn-tagih">
                                    Tagih
                                </button>
                            </form>
                        @else
                            {{-- Gateway belum diatur: buka WhatsApp lalu pilih grup kelas secara manual --}}
                            <a href="{{ $shareLink }}" target="_blank" rel="noopener" class="btn btn-wa">
                                Tagih
                            </a>
                        @endif
                    @endif
                    <button type="button" id="salin" class="btn btn-outline-primary">Salin teks</button>
                    <span id="info" class="small text-success"></span>
                </div>

                @if($bendahara)
                    <div class="small text-secondary mt-2">
                        @if($grupSiap)
                            Tombol <b>Tagih</b> langsung mengirim teks di atas ke grup WhatsApp kelas.
                        @else
                            Gateway grup belum diatur, jadi <b>Tagih</b> membuka WhatsApp dan Anda memilih grup kelas sendiri.
                            Isi <code>WA_FONNTE_TOKEN</code> dan <code>WA_GROUP_ID</code> di <code>.env</code> agar terkirim otomatis.
                        @endif
                        @if($terakhirTagih)
                            <br>Terakhir ditagih: {{ $terakhirTagih->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}.
                        @endif
                    </div>
                @endif
            @else
                <div class="text-secondary">Tidak ada yang perlu ditagih.</div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection

@push('head')
<style>
    .btn-wa { background: #25d366; border-color: #25d366; color: #fff; font-weight: 600; }
    .btn-wa:hover, .btn-wa:focus { background: #1ebe5b; border-color: #1ebe5b; color: #fff; }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('salin')?.addEventListener('click', async () => {
        const area = document.getElementById('teks');
        try { await navigator.clipboard.writeText(area.value); }
        catch (e) { area.select(); document.execCommand('copy'); }
        document.getElementById('info').textContent = 'Tersalin.';
    });

    document.getElementById('form-tagih')?.addEventListener('submit', (e) => {
        if (!confirm('Kirim tagihan ke grup WhatsApp kelas sekarang?')) { e.preventDefault(); return; }
        const btn = document.getElementById('btn-tagih');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim…';
    });
</script>
@endpush
