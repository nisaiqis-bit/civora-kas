@extends('layouts.app')
@section('title', $pembayaran ? 'Ubah pembayaran' : 'Catat pembayaran')
@section('content')
<div class="page-head"><h1 class="page-title">{{ $pembayaran ? 'Ubah pembayaran' : 'Catat pembayaran' }}</h1></div>

<form method="POST" enctype="multipart/form-data" class="panel form-narrow"
      action="{{ $pembayaran ? route('pembayaran.update', $pembayaran) : route('pembayaran.store') }}">
    @csrf
    @if($pembayaran) @method('PUT') @endif

    <div class="mb-3">
        <label for="id_mahasiswa" class="form-label">Mahasiswa</label>
        <select id="id_mahasiswa" name="id_mahasiswa" class="form-select" required>
            <option value="">Pilih mahasiswa</option>
            @foreach($mahasiswaList as $m)
                <option value="{{ $m->id_mahasiswa }}" @selected(old('id_mahasiswa', $pembayaran?->id_mahasiswa) == $m->id_mahasiswa)>{{ $m->nim }} - {{ $m->user->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="id_periode" class="form-label">Periode</label>
        <select id="id_periode" name="id_periode" class="form-select" required>
            <option value="">Pilih periode</option>
            @foreach($periodeList as $p)
                <option value="{{ $p->id_periode }}" data-nominal="{{ (int) $p->nominal_kas }}"
                    @selected(old('id_periode', $pembayaran?->id_periode ?? $periodeAktif?->id_periode) == $p->id_periode)>
                    {{ $p->label }} (Rp {{ number_format($p->nominal_kas, 0, ',', '.') }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_bayar" class="form-label">Tanggal bayar</label>
            <input id="tanggal_bayar" type="date" name="tanggal_bayar" class="form-control"
                   value="{{ old('tanggal_bayar', $pembayaran?->tanggal_bayar->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="jumlah_bayar" class="form-label">Jumlah bayar (Rp)</label>
            <input id="jumlah_bayar" type="number" name="jumlah_bayar" min="1" step="1" class="form-control"
                   value="{{ old('jumlah_bayar', $pembayaran ? (int) $pembayaran->jumlah_bayar : '') }}" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="metode_bayar" class="form-label">Metode</label>
            <select id="metode_bayar" name="metode_bayar" class="form-select" required>
                @foreach(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('metode_bayar', $pembayaran?->metode_bayar ?? 'tunai') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select" required>
                @foreach(['lunas' => 'Lunas', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak'] as $v => $l)
                    <option value="{{ $v }}" @selected(old('status', $pembayaran?->status ?? 'lunas') === $v)>{{ $l }}</option>
                @endforeach
            </select>
            <div class="form-text">Status "Lunas" otomatis menambah pemasukan kas.</div>
        </div>
    </div>
    <div class="mb-3">
        <label for="bukti_bayar" class="form-label">Bukti pembayaran (opsional)</label>
        <input id="bukti_bayar" type="file" name="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
        @if($pembayaran?->bukti_bayar)
            <div class="form-text">Sudah ada bukti: <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank" rel="noopener">lihat</a>. Unggah file baru untuk menggantinya.</div>
        @endif
    </div>
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" class="form-control">{{ old('keterangan', $pembayaran?->keterangan) }}</textarea>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('pembayaran.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection

@push('scripts')
<script>
    // Isi jumlah otomatis dengan nominal periode bila masih kosong
    const periode = document.getElementById('id_periode');
    const jumlah = document.getElementById('jumlah_bayar');
    function isiNominal() {
        const nominal = periode.selectedOptions[0]?.dataset.nominal;
        if (nominal && !jumlah.value) jumlah.value = nominal;
    }
    periode.addEventListener('change', () => { jumlah.value = ''; isiNominal(); });
    isiNominal();
</script>
@endpush
