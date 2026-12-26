<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Civora — Class Official Website</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Rye&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palet sama dengan layouts/app.blade.php */
            --ink: #17352c; --ink-2: #214b3f; --ink-0: #0f261f;
            --paper: #f4f6f5; --line: #dde4e0; --text: #1c2622; --muted: #5f6f68;
            --mint: #8fd3a9; --in: #1b7a4b; --out: #b4442f;
            --card: #1c4034; --card-line: #2f5e50; --muted-dark: #9db8ac;
            --bs-body-font-family: 'Figtree', system-ui, sans-serif;
            --bs-danger: #b4442f; --bs-danger-rgb: 180,68,47;
            --bs-success: #1b7a4b; --bs-success-rgb: 27,122,75;
        }
        html { scroll-behavior: smooth; }
        section[id] { scroll-margin-top: 70px; }

        body { font-family: 'Figtree', system-ui, sans-serif; background-color: var(--ink); color: #fff; overflow-x: hidden; font-feature-settings: "tnum"; }
        .fw-extrabold { font-weight: 800; }
        .text-muted { color: var(--muted-dark) !important; }
        .text-mint { color: var(--mint) !important; }
        .text-brand { color: var(--ink-2) !important; }
        .text-in { color: #6fd49b !important; }
        .text-out { color: #f0907a !important; }
        .text-wait { color: #f2c46b !important; }
        .border-brand { border-color: var(--ink-2) !important; }
        .border-secondary { border-color: rgba(255,255,255,.14) !important; }

        /* NAVBAR */
        .civora-nav { background-color: var(--ink-0); border-bottom: 1px solid var(--card-line); box-shadow: 0 4px 20px rgba(0,0,0,.35); }
        .logo-badge {
            background: var(--ink-2); color: var(--mint); border: 1px solid var(--mint);
            width: 42px; height: 42px; border-radius: 10px; font-weight: 800; font-size: 1.25rem;
            display: flex; align-items: center; justify-content: center;
        }
        .nav-link { color: #cfe0d8 !important; font-weight: 600; font-size: .95rem; padding: .5rem .9rem !important; transition: all .2s ease; }
        .nav-link:hover, .nav-link.active, .nav-link.nav-kas { color: var(--mint) !important; }
        .nav-link:hover, .nav-link.active { transform: translateY(-1px); }

        /* HERO */
        .hero-section { padding-top: 130px; padding-bottom: 70px; background: linear-gradient(180deg, var(--ink-0) 0%, var(--ink) 100%); border-bottom: 1px solid var(--card-line); }
        .hero-title { font-size: 3.2rem; font-weight: 800; line-height: 1.15; letter-spacing: -.02em; color: #fff; }
        .hero-title span { background: linear-gradient(135deg, var(--mint) 0%, #d6efe0 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-subtitle { font-size: 1.2rem; color: #cfe0d8; font-weight: 500; }
        .pill { border: 1px solid var(--mint); color: var(--mint); background: rgba(143,211,169,.12); }

        /* CARDS */
        .card-dark { background-color: var(--card); border: 1px solid var(--card-line); border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,.25); transition: transform .25s ease, border-color .25s ease; }
        .card-dark:hover { transform: translateY(-4px); border-color: var(--mint); }
        .card-dark.accent-mint { border-left: 5px solid var(--mint); }
        .card-dark.accent-in { border-left: 5px solid var(--in); }
        .card-dark.accent-out { border-left: 5px solid var(--out); }
        .card-light { background-color: #fff; color: var(--text); border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 6px 18px rgba(23,53,44,.08); }
        .card-light .bg-light { background-color: #f8faf9 !important; }
        .inset { background-color: var(--ink-0); }

        /* BUTTONS */
        .btn-civora-primary { background: var(--mint); color: var(--ink-0) !important; font-weight: 700; padding: .75rem 1.6rem; border-radius: 10px; border: none; transition: all .2s ease; }
        .btn-civora-primary:hover { background: #a9e2bf; transform: translateY(-2px); box-shadow: 0 6px 18px rgba(143,211,169,.35); }
        .btn-sm.btn-civora-primary { padding: .4rem .9rem; }
        .btn-bounty-alert {
            background: linear-gradient(135deg, #b4442f, #8d2f1c); color: #fff !important; font-weight: 800;
            padding: .75rem 1.6rem; border-radius: 10px; border: 2px solid #e08a78; animation: pulse-border 1.8s infinite;
        }
        @keyframes pulse-border {
            0% { box-shadow: 0 0 0 0 rgba(224,138,120,.75); }
            70% { box-shadow: 0 0 0 12px rgba(224,138,120,0); }
            100% { box-shadow: 0 0 0 0 rgba(224,138,120,0); }
        }
        @media (prefers-reduced-motion: reduce) { .btn-bounty-alert { animation: none; } html { scroll-behavior: auto; } }

        /* BADGE & CHIP (sama seperti dashboard) */
        .badge-brand { background: var(--ink-2); color: #fff; border: 1px solid var(--card-line); }
        .badge-mint { background: var(--mint); color: var(--ink-0); }
        .chip { display: inline-block; padding: .18rem .6rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
        .chip-lunas { background: #dff3e6; color: #14603a; }
        .chip-menunggu { background: #fbefd2; color: #7d5200; }
        .chip-ditolak { background: #f8dfd9; color: #8d2f1c; }
        .chip-belum { background: #e7ebe9; color: #45524c; }

        /* STATS */
        .stat-box { background: var(--card); border: 1px solid var(--mint); border-radius: 12px; padding: 1.25rem; text-align: center; }
        .stat-number { font-size: 2.2rem; font-weight: 800; color: var(--mint); line-height: 1; letter-spacing: -.02em; }
        .stat-label { color: #e6f0eb; font-weight: 600; font-size: .9rem; margin-top: .35rem; }

        /* AVATAR & ROLE */
        .avatar-circle { width: 90px; height: 90px; border-radius: 50%; border: 3px solid var(--mint); object-fit: cover; margin: 0 auto 12px; background-color: var(--ink-2); }
        .avatar-initial { display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--ink-2); color: var(--mint); font-weight: 700; flex-shrink: 0; object-fit: cover; }
        .avatar-circle.avatar-initial { display: flex; font-size: 1.9rem; letter-spacing: .02em; }
        .role-badge { background-color: #2f6b58; color: #fff; font-weight: 700; font-size: .8rem; padding: .3rem .8rem; border-radius: 20px; display: inline-block; }
        .role-badge.role-light { background-color: var(--mint); color: var(--ink-0); }

        /* TABEL KAS */
        .kas-table-container { background-color: var(--ink-0); border-radius: 10px; border: 1px solid var(--card-line); overflow: hidden; }
        .kas-scroll { max-height: 480px; overflow-y: auto; }
        .table-kas { margin-bottom: 0; color: #f1f7f4; --bs-table-bg: transparent; --bs-table-color: #f1f7f4; }
        .table-kas thead th { background-color: var(--ink-2); color: var(--mint); font-weight: 700; border-bottom: 1px solid var(--card-line); position: sticky; top: 0; }
        .table-kas td, .table-kas th { padding: .85rem 1rem; vertical-align: middle; border-color: var(--card); }

        /* WANTED POSTER (sengaja tetap bergaya kertas poster) */
        .bounty-poster-container {
            background-color: #fef3c7; background-image: radial-gradient(#b45309 .8px, transparent .8px); background-size: 16px 16px;
            border: 8px solid #78350f; border-radius: 12px; padding: 24px; color: #451a03; box-shadow: 0 20px 40px rgba(0,0,0,.8);
        }
        .bounty-header-title { font-family: 'Rye', cursive, serif; font-size: 3rem; color: #78350f; text-align: center; letter-spacing: 4px; line-height: 1; margin-bottom: 0; text-shadow: 2px 2px 0 #fef3c7, 4px 4px 0 #451a03; }
        .bounty-sub { text-align: center; font-weight: 800; color: #991b1b; letter-spacing: 2px; font-size: 1rem; margin-bottom: 20px; }
        .bounty-card { background: #fffbeb; border: 3px solid #78350f; border-radius: 10px; padding: 14px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,.2); height: 100%; }
        .bounty-img { width: 100px; height: 100px; border-radius: 8px; border: 3px solid #78350f; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; background: #fde68a; color: #78350f; font-family: 'Rye', cursive, serif; font-size: 2rem; }
        .bounty-price { font-family: 'Rye', cursive, serif; font-size: 1.15rem; color: #b91c1c; }

        /* SECTION */
        .section-light { background-color: var(--paper); color: var(--text); }
        .section-light .text-muted, .card-light .text-muted { color: var(--muted) !important; }
        .section-dark { background-color: var(--ink); color: #fff; }
        .section-kas { background-color: var(--ink-0); color: #fff; }

        @media (max-width: 575.98px) { .hero-title { font-size: 2.3rem; } .bounty-header-title { font-size: 2.2rem; } }
    </style>
    @include('partials.theme', ['bawaan' => 'dark'])
    @include('partials.theme-landing')
</head>
<body>
@php
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $inisial = fn (string $nama) => collect(preg_split('/\s+/', trim($nama)))->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $nominal = $periode ? $rp($periode->nominal_kas) : null;
@endphp

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top civora-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
                <div class="logo-badge">C</div>
                <span class="fw-extrabold fs-4 text-white">CIVORA</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#civoraMenu" aria-controls="civoraMenu" aria-expanded="false" aria-label="Buka menu">
                <i class="fa-solid fa-bars fs-3 text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="civoraMenu">
                <ul class="navbar-nav mx-auto text-center py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#struktur">Struktur</a></li>
                    <li class="nav-item"><a class="nav-link nav-kas fw-bold" href="#uang-kas"><i class="fa-solid fa-coins me-1"></i>Uang Kas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pengumuman">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tugas">Penugasan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jadwal">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
                </ul>
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-light btn-sm fw-bold rounded-3 theme-toggle">Tema</button>
                    <button type="button" class="btn btn-outline-light btn-sm fw-bold rounded-3" data-bs-toggle="modal" data-bs-target="#bountyModal">
                        <i class="fa-solid fa-skull-crossbones me-1"></i> Wanted Kas
                    </button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-civora-primary btn-sm">
                            <i class="fa-solid fa-gauge me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-civora-primary btn-sm">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section id="home" class="hero-section text-center text-lg-start">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <div class="pill d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill fw-bold small mb-3">
                        <i class="fa-solid fa-rocket"></i> Official Class Platform
                    </div>
                    <h1 class="hero-title mb-3">
                        Welcome to Website <br><span>CIVORA</span>
                    </h1>
                    <p class="hero-subtitle mb-4 pe-lg-4">
                        Class of Innovation, Vision, and Unity. Portal resmi mahasiswa Civora untuk informasi kas kelas, materi kuliah, jadwal, dan penugasan.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                        <a href="#uang-kas" class="btn btn-civora-primary">
                            <i class="fa-solid fa-coins me-2"></i>Lihat Uang Kas
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-light fw-bold px-4 py-2 rounded-3">
                                <i class="fa-solid fa-gauge me-2"></i>Ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light fw-bold px-4 py-2 rounded-3">
                                <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk Sistem Kas
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card-dark p-3 text-center">
                        <img src="{{ asset('FotoKelas.jpeg') }}" alt="Mahasiswa Civora" class="img-fluid rounded-3 mb-3" style="max-height: 250px; width: 100%; object-fit: cover;">
                        <div class="d-flex justify-content-between align-items-center inset p-2 rounded border border-secondary">
                            <div class="text-start">
                                <h6 class="fw-bold text-white mb-0">Komunitas Civora</h6>
                                <small class="text-muted"><i class="fa-solid fa-location-dot text-danger me-1"></i>Ruang Kelas (menyusaikan)</small>
                            </div>
                            <span class="badge badge-brand px-3 py-2">{{ $totalMahasiswa }} Mahasiswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-4 justify-content-center">
                <div class="col-6 col-md-4">
                    <div class="stat-box">
                        <div class="stat-number">{{ $totalMahasiswa }}</div>
                        <div class="stat-label"><i class="fa-solid fa-users me-1"></i> Total Mahasiswa</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-box">
                        <div class="stat-number">{{ $rp($ringkasan['saldo']) }}</div>
                        <div class="stat-label"><i class="fa-solid fa-wallet me-1"></i> Saldo Kas Kelas</div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stat-box">
                        <div class="stat-number">{{ $totalDosen }}</div>
                        <div class="stat-label"><i class="fa-solid fa-chalkboard-user me-1"></i> Dosen Pembimbing</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROFIL -->
    <section id="profil" class="py-5 section-light">
        <div class="container py-4">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <span class="badge badge-brand fw-bold px-3 py-2 mb-2">Tentang Civora</span>
                    <h2 class="fw-extrabold fs-1 text-dark">Filosofi &amp; Identitas Kelas</h2>
                    <p class="lead">Civora beranggotakan {{ $totalMahasiswa }} mahasiswa yang berkomitmen saling mendukung secara akademik maupun non-akademik.</p>
                    <div class="d-flex flex-column gap-3 mt-4">
                        <div class="d-flex align-items-start gap-3 p-3 bg-white rounded-3 shadow-sm border border-light">
                            <i class="fa-solid fa-lightbulb fs-2 text-brand"></i>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Innovation (Inovasi)</h5>
                                <p class="text-muted small mb-0">Selalu mencari pendekatan dan solusi kreatif dalam tugas kuliah dan proyek bersama.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 p-3 bg-white rounded-3 shadow-sm border border-light">
                            <i class="fa-solid fa-compass fs-2 text-brand"></i>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Vision (Visi)</h5>
                                <p class="text-muted small mb-0">Berfokus pada tujuan lulus tepat waktu dengan prestasi akademik terbaik.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 p-3 bg-white rounded-3 shadow-sm border border-light">
                            <i class="fa-solid fa-handshake fs-2 text-brand"></i>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Unity (Kekeluargaan)</h5>
                                <p class="text-muted small mb-0">Merangkul seluruh anggota kelas demi terciptanya suasana belajar yang kompak.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card-light p-4">
                        <h4 class="fw-bold text-dark mb-3"><i class="fa-solid fa-bullhorn text-brand me-2"></i>Visi &amp; Misi Utama</h4>
                        <div class="p-3 border-start border-4 border-brand rounded mb-3" style="background: rgba(33,75,63,.08);">
                            <strong class="text-brand d-block mb-1">Visi Kelas:</strong>
                            <p class="text-dark small mb-0">Menjadi kelas yang paling solid, berprestasi, dan inovatif di lingkungan kampus.</p>
                        </div>
                        <strong class="text-dark d-block mb-2">Misi Utama Civora:</strong>
                        <ul class="text-muted small mb-0">
                            <li class="mb-2">Mengelola kas kelas untuk kebutuhan bersama secara rapi dan akurat.</li>
                            <li class="mb-2">Menyediakan platform pengingat jadwal dan deadline tugas yang teratur.</li>
                            <li class="mb-2">Mengadakan kegiatan kebersamaan untuk mempererat kekeluargaan mahasiswa Civora.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STRUKTUR -->
    <section id="struktur" class="py-5 section-dark">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge badge-brand px-3 py-2 mb-2 fw-bold">Kepengurusan Kelas</span>
                <h2 class="fw-extrabold fs-1 text-white">Struktur Organisasi Civora</h2>
                <p class="text-muted">Pengurus kelas yang bertugas memfasilitasi {{ $totalMahasiswa }} mahasiswa Civora.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card-dark p-4 text-center h-100">
                        <div class="avatar-circle avatar-initial" role="img" aria-label="Rahmat Irsyada, M.Pd.">{{ $inisial('Rahmat Irsyada, M.Pd.') }}</div>
                        <h5 class="fw-bold text-white mb-1">Rahmat Irsyada, M.Pd.</h5>
                        <span class="role-badge role-light mb-3">Dosen Pembimbing / Wali</span>
                        <p class="text-muted small fst-italic">"Terus berkarya dan jaga kekompakan mahasiswa Civora!"</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-dark p-4 text-center h-100" style="border-color: var(--mint);">
                        <div class="avatar-circle avatar-initial" role="img" aria-label="Yanuar Faturrahman">{{ $inisial('Yanuar Faturrahman') }}</div>
                        <h5 class="fw-bold text-white mb-1">Yanuar Faturrahman</h5>
                        <span class="role-badge mb-3">Ketua Kelas</span>
                        <p class="text-muted small fst-italic">"Lead by example, serve with heart!"</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card-dark p-4 text-center h-100">
                        <div class="avatar-circle avatar-initial" role="img" aria-label="Raffi Saputra">{{ $inisial('Raffi Saputra') }}</div>
                        <h5 class="fw-bold text-white mb-1">Raffi Saputra</h5>
                        <span class="role-badge mb-3">Wakil Ketua</span>
                        <p class="text-muted small fst-italic">"Kerja keras tidak pernah mengkhianati hasil."</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-dark p-4 text-center h-100">
                        <div class="avatar-circle avatar-initial" role="img" aria-label="Bilqis Khairunisa">{{ $inisial('Bilqis Khairunisa') }}</div>
                        <h5 class="fw-bold text-white mb-1">Bilqis Khairunisa</h5>
                        <span class="role-badge mb-3">Sekretaris 1</span>
                        <p class="text-muted small fst-italic">"Presensi &amp; berkas rapi aman!"</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-dark p-4 text-center h-100" style="border-color: var(--mint);">
                        <div class="avatar-circle avatar-initial" style="border-color: var(--mint);" role="img" aria-label="Muhammad Nazriel Fadhillah">{{ $inisial('Muhammad Nazriel Fadhillah') }}</div>
                        <h5 class="fw-bold text-white mb-1">Muhammad Nazriel Fadhillah</h5>
                        <span class="role-badge role-light mb-3">Bendahara 1</span>
                        <p class="text-muted small fst-italic">"Bayar kas tepat waktu demi ketenangan hidup!"</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-dark p-4 text-center h-100">
                        <div class="avatar-circle avatar-initial" role="img" aria-label="Arlinda Dwi Ragindiani">{{ $inisial('Arlinda Dwi Ragindiani') }}</div>
                        <h5 class="fw-bold text-white mb-1">Arlinda Dwi Ragindiani</h5>
                        <span class="role-badge role-light mb-3">Bendahara 2</span>
                        <p class="text-muted small fst-italic">"Laporan saldo siap diakses kapan saja."</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-dark p-4 text-center h-100">
                        <div class="avatar-circle avatar-initial" role="img" aria-label="Muhamad Fikri">{{ $inisial('Muhamad Fikri') }}</div>
                        <h5 class="fw-bold text-white mb-1">Muhamad Fikri</h5>
                        <span class="role-badge mb-3">Seksi Keamanan</span>
                        <p class="text-muted small fst-italic">"Nu ngarusuh denda 50rb!"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- UANG KAS -->
    <section id="uang-kas" class="py-5 section-kas border-top border-bottom border-secondary">
        <div class="container py-4">

            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-5 gap-3">
                <div>
                    <span class="badge badge-mint fw-bold px-3 py-2 mb-2">Keuangan Kelas</span>
                    <h2 class="fw-extrabold fs-1 text-white">Laporan <span class="text-mint">Uang Kas Civora</span></h2>
                    <p class="text-muted mb-0">
                        @if($periode)
                            Periode {{ $periode->label }} &middot; iuran {{ $nominal }} per mahasiswa.
                        @else
                            Belum ada periode kas yang aktif.
                        @endif
                    </p>
                </div>
                <div>
                    <button type="button" class="btn btn-bounty-alert" data-bs-toggle="modal" data-bs-target="#bountyModal">
                        <i class="fa-solid fa-skull-crossbones me-2"></i>Lihat Poster Wanted
                    </button>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card-dark p-4 accent-mint">
                        <span class="text-muted fw-bold small text-uppercase">Total Saldo Kas Kelas</span>
                        <h2 class="fw-extrabold text-mint my-1">{{ $rp($ringkasan['saldo']) }}</h2>
                        @if($ringkasan['saldo'] >= 0)
                            <span class="chip chip-lunas"><i class="fa-solid fa-check me-1"></i>Kondisi Kas Aman</span>
                        @else
                            <span class="chip chip-ditolak"><i class="fa-solid fa-triangle-exclamation me-1"></i>Saldo Minus</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-dark p-4 accent-in">
                        <span class="text-muted fw-bold small text-uppercase">Pemasukan Bulan Ini</span>
                        <h2 class="fw-extrabold text-in my-1">{{ $rp($pemasukanBulanIni) }}</h2>
                        <span class="text-muted small">{{ $hitung['lunas'] }} mahasiswa lunas periode ini</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-dark p-4 accent-out">
                        <span class="text-muted fw-bold small text-uppercase">Pengeluaran Bulan Ini</span>
                        <h2 class="fw-extrabold text-out my-1">{{ $rp($pengeluaranBulanIni) }}</h2>
                        <span class="text-muted small">{{ $jumlahPengeluaranBulanIni }} transaksi operasional</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card-dark p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h5 class="fw-bold text-white mb-0"><i class="fa-solid fa-list-check text-mint me-2"></i>Status Pembayaran ({{ $totalMahasiswa }} Mahasiswa)</h5>
                            @if($periode)
                                <span class="small text-muted">
                                    <span class="text-in fw-bold">{{ $hitung['lunas'] }}</span> lunas &middot;
                                    <span class="text-wait fw-bold">{{ $hitung['menunggu'] }}</span> menunggu &middot;
                                    <span class="text-out fw-bold">{{ $hitung['belum'] }}</span> belum bayar
                                </span>
                            @endif
                        </div>

                        <div class="kas-table-container">
                            <div class="table-responsive kas-scroll">
                                <table class="table table-kas">
                                    <thead>
                                        <tr>
                                            <th>Mahasiswa</th>
                                            <th>Status</th>
                                            <th class="text-end">Tunggakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($baris as $b)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($b->foto)
                                                        <img src="{{ asset('storage/' . $b->foto) }}" alt="" class="avatar-initial" style="width:34px;height:34px;" loading="lazy">
                                                    @else
                                                        <span class="avatar-initial" style="width:34px;height:34px;font-size:.8rem;">{{ $inisial($b->nama) }}</span>
                                                    @endif
                                                    <strong class="text-white">{{ $b->nama }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                @switch($b->status)
                                                    @case('lunas')
                                                        <span class="chip chip-lunas"><i class="fa-solid fa-check me-1"></i>Lunas</span> @break
                                                    @case('menunggu')
                                                        <span class="chip chip-menunggu"><i class="fa-solid fa-hourglass-half me-1"></i>Menunggu</span> @break
                                                    @case('ditolak')
                                                        <span class="chip chip-ditolak"><i class="fa-solid fa-xmark me-1"></i>Ditolak</span> @break
                                                    @default
                                                        <span class="chip chip-belum"><i class="fa-solid fa-triangle-exclamation me-1"></i>Belum bayar</span>
                                                @endswitch
                                            </td>
                                            <td class="text-end {{ $b->status === 'belum' ? 'text-out fw-bold' : 'text-muted' }}">
                                                {{ $b->status === 'belum' ? $nominal : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data mahasiswa / periode kas.</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card-dark p-4 h-100">
                        <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-receipt text-mint me-2"></i>Histori Pengeluaran Kas</h5>
                        <div class="d-flex flex-column gap-3">
                            @forelse($pengeluaranTerakhir as $t)
                                <div class="p-3 inset rounded border border-secondary d-flex justify-content-between align-items-center gap-3">
                                    <div>
                                        <strong class="text-white d-block">{{ $t->keterangan }}</strong>
                                        <small class="text-muted">{{ $t->tanggal->format('d/m/Y') }}</small>
                                    </div>
                                    <span class="fw-bold text-out text-nowrap">- {{ $rp($t->jumlah) }}</span>
                                </div>
                            @empty
                                <div class="text-muted text-center py-4">Belum ada pengeluaran.</div>
                            @endforelse
                        </div>
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-bold mt-4 w-100">
                                Masuk untuk lihat riwayat lengkap
                            </a>
                        @else
                            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-light btn-sm fw-bold mt-4 w-100">
                                Lihat riwayat lengkap
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PENGUMUMAN, TUGAS, JADWAL (konten statis) -->
    <section id="materi" class="py-5 section-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge badge-brand px-3 py-2 mb-2 fw-bold">Akademik Civora</span>
                <h2 class="fw-extrabold fs-1 text-dark">Informasi Jadwal &amp; Tugas</h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-4" id="jadwal">
                    <div class="card-light p-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-calendar-day text-brand me-2"></i>Jadwal Hari Ini</h5>
                        <div class="p-3 bg-light rounded border mb-2">
                            <strong class="text-dark d-block">Basis Data 2</strong>
                            <small class="text-muted">08:00 - 10:30 WIB &bull; Lab SI</small>
                        </div>
                        <div class="p-3 bg-light rounded border">
                            <strong class="text-dark d-block">Perancangan Antarmuka</strong>
                            <small class="text-muted">10:45 - 13:15 WIB &bull; Lab Jarkom</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" id="pengumuman">
                    <div class="card-light p-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-bullhorn text-brand me-2"></i>Pengumuman Kelas</h5>
                        <div class="p-3 border-start border-4 border-brand rounded" style="background: rgba(33,75,63,.08);">
                            <span class="badge bg-danger mb-2">Penting</span>
                            <h6 class="fw-bold text-dark mb-1">Pengumpulan Kas</h6>
                            <p class="text-muted small mb-0">
                                @if($periode && $hitung['belum'] > 0)
                                    Masih ada {{ $hitung['belum'] }} mahasiswa yang belum membayar kas {{ $periode->label }}. Harap segera dilunasi!
                                @elseif($periode)
                                    Seluruh mahasiswa sudah membayar kas {{ $periode->label }}. Terima kasih!
                                @else
                                    Belum ada periode kas yang aktif.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" id="tugas">
                    <div class="card-light p-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-clock text-danger me-2"></i>Deadline Tugas</h5>
                        <div class="p-3 border-start border-4 border-danger rounded" style="background: rgba(239,68,68,.08);">
                            <h6 class="fw-bold text-dark mb-1">Makalah Sistem Informasi</h6>
                            <small class="text-danger fw-bold d-block mb-2">Deadline: Besok, 23:59 WIB</small>
                            <div class="progress" style="height: 8px;" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" aria-label="Progres makalah">
                                <div class="progress-bar bg-danger" style="width: 85%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

      <section id="berita" class="py-5 section-dark">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge badge-brand px-3 py-2 mb-2 fw-bold">Berita Civora</span>
                <h2 class="fw-extrabold fs-1 text-white">Kabar Terbaru Mahasiswa Civora</h2>
                <h1>Hello World!</h1>
                <a href="{{ route('berita') }}" class="btn btn-dark btn-sm fw-bold">
                    <i class="fa-solid fa-newspaper me-1"></i> Baca Berita
                </a>
            </div>
        </div>
    </section>

    <footer class="py-4 section-kas text-center border-top border-secondary">
        <div class="container">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                <div class="logo-badge" style="width: 32px; height: 32px; font-size: 1rem;">C</div>
                <span class="fw-bold fs-5 text-white">CIVORA CLASS</span>
            </div>
            <p class="text-muted small mb-0">&copy; {{ now()->year }} Civora Class Website. Kas Kelas SI C.</p>
        </div>
    </footer>

    <!-- MODAL WANTED -->
    <div class="modal fade" id="bountyModal" tabindex="-1" aria-labelledby="bountyTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0">
                    <div class="bounty-poster-container">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger text-white px-3 py-1 fs-6">OFFICIAL CIVORA POLICE</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="bounty-header-title" id="bountyTitle">WANTED</div>
                        <div class="bounty-sub">DITANGKAP HIDUP HIDUP — BURONAN KAS KELAS!</div>

                        <div class="row g-3 justify-content-center">
                            @forelse($buronan as $m)
                                <div class="col-6 col-md-4">
                                    <div class="bounty-card">
                                        <div class="bounty-img">{{ $inisial($m->user->nama) }}</div>
                                        <h6 class="fw-bold text-dark mb-1">{{ $m->user->nama }}</h6>
                                        <small class="text-danger fw-bold d-block mb-2">Belum bayar kas {{ $periode->label }}</small>
                                        <div class="bounty-price">BOUNTY: {{ $nominal }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4">
                                    <div class="fs-1">🎉</div>
                                    <strong class="d-block text-dark">
                                        {{ $periode ? 'Tidak ada buronan! Semua sudah membayar kas ' . $periode->label . '.' : 'Belum ada periode kas yang aktif.' }}
                                    </strong>
                                </div>
                            @endforelse
                        </div>

                        <div class="text-center mt-4 pt-3 border-top border-dark">
                            <strong class="d-block text-uppercase text-dark">Pesan Bendahara Civora:</strong>
                            <small class="fst-italic text-dark">"Uang kas digunakan untuk keperluan fotokopi, spidol, dan kebaikan kelas bareng. Segera lunasi ya bro/sist! 😂"</small>
                            @guest
                                <div class="mt-3">
                                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm fw-bold">
                                        <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk untuk membayar
                                    </a>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Popup Wanted otomatis saat bagian Uang Kas terlihat — hanya jika ada buronan, sekali per sesi browser.
        (function () {
            const hasBuronan = {{ $buronan->isNotEmpty() ? 'true' : 'false' }};
            const section = document.getElementById('uang-kas');
            if (!hasBuronan || !section || !('IntersectionObserver' in window)) return;

            try { if (sessionStorage.getItem('civoraBountySeen')) return; } catch (e) {}

            const observer = new IntersectionObserver((entries) => {
                if (!entries.some(e => e.isIntersecting)) return;
                observer.disconnect();
                try { sessionStorage.setItem('civoraBountySeen', '1'); } catch (e) {}
                setTimeout(() => {
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('bountyModal')).show();
                }, 300);
            }, { threshold: 0.25 });

            observer.observe(section);
        })();

        // Tandai menu aktif saat scroll
        (function () {
            const links = [...document.querySelectorAll('.civora-nav .nav-link[href^="#"]')];
            const map = new Map(links.map(l => [l.getAttribute('href').slice(1), l]));
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (!e.isIntersecting) return;
                    links.forEach(l => l.classList.remove('active'));
                    const l = map.get(e.target.id);
                    if (l) l.classList.add('active');
                });
            }, { rootMargin: '-45% 0px -50% 0px' });
            map.forEach((_, id) => { const el = document.getElementById(id); if (el) io.observe(el); });
        })();
    </script>
</body>
</html>
