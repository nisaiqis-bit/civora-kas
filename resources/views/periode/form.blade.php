@extends('layouts.app')
@section('title', $periode ? 'Ubah periode' : 'Tambah periode')
@section('content')
<div class="page-head"><h1 class="page-title">{{ $periode ? 'Ubah periode kas' : 'Tambah periode kas' }}</h1></div>

<form method="POST" class="panel form-narrow"
      action="{{ $periode ? route('periode.update', $periode) : route('periode.store') }}">
    @csrf
    @if($periode) @method('PUT') @endif

    <div class="row">
        <div class="col-md-7 mb-3">
            <label for="bulan" class="form-label">Bulan</label>
            <select id="bulan" name="bulan" class="form-select" required>
                @foreach(\App\Models\PeriodeKas::BULAN as $no => $nama)
                    <option value="{{ $no }}" @selected((int) old('bulan', $periode?->bulan ?? now()->month) === $no)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5 mb-3">
            <label for="tahun" class="form-label">Tahun</label>
            <input id="tahun" type="number" name="tahun" min="2000" max="2100" class="form-control"
                   value="{{ old('tahun', $periode?->tahun ?? now()->year) }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="nominal_kas" class="form-label">Nominal kas per mahasiswa (Rp)</label>
        <input id="nominal_kas" type="number" name="nominal_kas" min="1" step="1" class="form-control"
               value="{{ old('nominal_kas', $periode ? (int) $periode->nominal_kas : 10000) }}" required>
    </div>
    <div class="mb-3">
        <label for="status_periode" class="form-label">Status</label>
        <select id="status_periode" name="status_periode" class="form-select" required>
            @foreach(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $v => $l)
                <option value="{{ $v }}" @selected(old('status_periode', $periode?->status_periode ?? 'aktif') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        <div class="form-text">Mengaktifkan periode ini akan menonaktifkan periode lain.</div>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('periode.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection
