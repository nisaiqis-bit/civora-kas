<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kas Kelas') - Kas Kelas SI C</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink: #17352c; --ink-2: #214b3f; --paper: #f4f6f5; --line: #dde4e0;
            --text: #1c2622; --muted: #5f6f68;
            --in: #1b7a4b; --out: #b4442f;
            --bs-body-font-family: 'Figtree', system-ui, sans-serif;
            --bs-body-bg: var(--paper); --bs-body-color: var(--text);
            --bs-primary: #17352c; --bs-primary-rgb: 23,53,44;
            --bs-link-color: #17352c; --bs-link-hover-color: #0d211b;
        }
        body { font-feature-settings: "tnum"; }
        .btn-primary { --bs-btn-bg: var(--ink); --bs-btn-border-color: var(--ink); --bs-btn-hover-bg: #0f261f;
            --bs-btn-hover-border-color: #0f261f; --bs-btn-active-bg: #0f261f; --bs-btn-active-border-color: #0f261f;
            --bs-btn-disabled-bg: var(--ink); --bs-btn-disabled-border-color: var(--ink); }
        .btn-outline-primary { --bs-btn-color: var(--ink); --bs-btn-border-color: var(--ink);
            --bs-btn-hover-bg: var(--ink); --bs-btn-hover-border-color: var(--ink); --bs-btn-active-bg: var(--ink); }
        .form-control:focus, .form-select:focus { border-color: var(--ink-2); box-shadow: 0 0 0 .2rem rgba(33,75,63,.18); }

        /* sidebar */
        #sidebar { --bs-offcanvas-bg: var(--ink); --bs-offcanvas-width: 260px; color: #cfe0d8; }
        @media (min-width: 992px) {
            .sidebar-wrap { width: 250px; flex: 0 0 250px; background: var(--ink); min-height: 100vh; position: sticky; top: 0; align-self: flex-start; height: 100vh; overflow-y: auto; }
        }
        .brand { padding: 1.5rem 1.25rem 1rem; color: #fff; font-weight: 700; font-size: 1.15rem; letter-spacing: -.01em; }
        .brand small { display: block; font-weight: 400; font-size: .8rem; color: #9db8ac; margin-top: .15rem; }
        .nav-group { padding: .9rem 1.25rem .3rem; font-size: .78rem; color: #8aa89a; }
        .side-link { display: block; padding: .55rem 1.25rem; color: #cfe0d8; text-decoration: none; border-left: 3px solid transparent; font-weight: 500; }
        .side-link:hover { background: rgba(255,255,255,.06); color: #fff; }
        .side-link.active { background: var(--ink-2); color: #fff; border-left-color: #8fd3a9; }
        .side-user { margin-top: auto; padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,.12); font-size: .9rem; }
        .side-user .role { color: #9db8ac; font-size: .8rem; }

        /* content */
        .content { padding: 1.75rem 1.5rem 3rem; max-width: 1180px; }
        @media (min-width: 992px) { .content { padding: 2.25rem 2.5rem 3rem; } }
        .page-head { display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        .page-title { font-size: 1.6rem; font-weight: 700; letter-spacing: -.02em; margin: 0; }
        .page-sub { color: var(--muted); margin: .15rem 0 0; }
        .panel { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 1.25rem; }
        .panel-flush { padding: 0; overflow: hidden; }
        .form-narrow { max-width: 640px; }

        /* tabel ala buku kas */
        .tbl { margin: 0; }
        .tbl thead th { font-size: .82rem; font-weight: 600; color: var(--muted); background: #f8faf9; border-bottom: 1px solid var(--line); white-space: nowrap; }
        .tbl td { vertical-align: middle; border-color: #eaefec; }
        .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .money-in { color: var(--in); font-weight: 600; }
        .money-out { color: var(--out); font-weight: 600; }

        /* status */
        .chip { display: inline-block; padding: .18rem .6rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
        .chip-lunas, .chip-pemasukan { background: #dff3e6; color: #14603a; }
        .chip-menunggu { background: #fbefd2; color: #7d5200; }
        .chip-ditolak, .chip-pengeluaran { background: #f8dfd9; color: #8d2f1c; }
        .chip-belum { background: #e7ebe9; color: #45524c; }
        .chip-aktif { background: #dff3e6; color: #14603a; }
        .chip-nonaktif { background: #e7ebe9; color: #45524c; }

        /* dashboard */
        .saldo-card { background: var(--ink); color: #fff; border-radius: 12px; padding: 1.75rem; }
        .saldo-card .label { color: #9db8ac; font-size: .95rem; }
        .saldo-card .value { font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 700; letter-spacing: -.03em; line-height: 1.1; margin: .25rem 0 1rem; font-variant-numeric: tabular-nums; }
        .saldo-card .split { display: flex; gap: 2rem; flex-wrap: wrap; font-size: .95rem; }
        .saldo-card .split b { display: block; font-size: 1.1rem; font-variant-numeric: tabular-nums; }
        .progress { height: .6rem; background: #e7ebe9; }
        .progress-bar { background: var(--in); }
        .stat { font-size: 1.6rem; font-weight: 700; letter-spacing: -.02em; }
        .stat-label { color: var(--muted); font-size: .88rem; }
        .avatar { display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
        .avatar-initial { background: var(--ink-2); color: #8fd3a9; font-weight: 700; border: 1px solid rgba(143,211,169,.35); }
        .panel-active { border-color: var(--in); box-shadow: 0 0 0 1px var(--in); }
        .empty { padding: 2.5rem 1rem; text-align: center; color: var(--muted); }
        .topbar { background: var(--ink); color: #fff; padding: .7rem 1rem; display: flex; align-items: center; gap: .75rem; }
        :focus-visible { outline: 2px solid #2f7d62; outline-offset: 2px; }
    </style>
    @include('partials.theme', ['bawaan' => 'light'])
    @include('partials.theme-app')
    @stack('head')
</head>
<body>
@php($u = auth()->user())
<div class="d-lg-flex">
    <aside class="sidebar-wrap">
        <nav id="sidebar" class="offcanvas-lg offcanvas-start d-flex flex-column" tabindex="-1" aria-label="Menu utama">
            <div class="offcanvas-header d-lg-none">
                <span class="text-white fw-bold">Menu</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-0">
                <div class="brand d-none d-lg-block">Kas Kelas SI C<small>Politeknik Negeri Subang</small></div>

                <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Ringkasan kas</a>
                <a href="{{ route('status') }}" class="side-link {{ request()->routeIs('status') ? 'active' : '' }}">Status pembayaran</a>
                <a href="{{ route('bounty') }}" class="side-link {{ request()->routeIs('bounty') ? 'active' : '' }}">Bounty belum bayar</a>
                <a href="{{ route('pembayaran.index') }}" class="side-link {{ request()->routeIs('pembayaran.index') ? 'active' : '' }}">Riwayat pembayaran</a>
                <a href="{{ route('transaksi.index') }}" class="side-link {{ request()->routeIs('transaksi.index') ? 'active' : '' }}">Pemasukan &amp; pengeluaran</a>

                @if($u->role === 'mahasiswa')
                    <div class="nav-group">Pembayaran saya</div>
                    <a href="{{ route('ajukan.create') }}" class="side-link {{ request()->routeIs('ajukan.*') ? 'active' : '' }}">Ajukan pembayaran kas</a>
                @endif

                @if($u->isBendahara())
                    <div class="nav-group">Kelola data</div>
                    <a href="{{ route('pembayaran.create') }}" class="side-link {{ request()->routeIs('pembayaran.create', 'pembayaran.edit') ? 'active' : '' }}">Catat pembayaran</a>
                    <a href="{{ route('transaksi.create') }}" class="side-link {{ request()->routeIs('transaksi.create', 'transaksi.edit') ? 'active' : '' }}">Catat transaksi kas</a>
                    <a href="{{ route('periode.index') }}" class="side-link {{ request()->routeIs('periode.*') ? 'active' : '' }}">Periode kas</a>
                    <a href="{{ route('mahasiswa.index') }}" class="side-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">Data mahasiswa</a>
                @endif

                <div class="side-user mt-auto">
                    <a href="{{ route('profil') }}" class="d-flex align-items-center gap-2 text-decoration-none" title="Profil &amp; foto saya">
                        @include('partials.avatar', ['user' => $u, 'size' => 40])
                        <span class="lh-sm"><span class="fw-semibold text-white d-block">{{ $u->nama }}</span><span class="role">{{ ucfirst($u->role) }}</span></span>
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-light theme-toggle mt-2">Tema</button>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                </div>
            </div>
        </nav>
    </aside>

    <main class="flex-grow-1" style="min-width:0">
        <div class="topbar d-lg-none">
            <button class="btn btn-sm btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">Menu</button>
            <strong>Kas Kelas SI C</strong>
            <button type="button" class="btn btn-sm btn-outline-light theme-toggle ms-auto">Tema</button>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Data belum bisa disimpan:</strong>
                    <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
