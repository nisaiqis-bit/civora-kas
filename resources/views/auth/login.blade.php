<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kas Kelas SI C</title>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Figtree', system-ui, sans-serif; background: #17352c; min-height: 100vh; display: grid; place-items: center; padding: 1rem; }
        .box { background: #fff; border-radius: 12px; padding: 2rem; width: 100%; max-width: 400px; }
        h1 { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0; }
        .btn-primary { --bs-btn-bg: #17352c; --bs-btn-border-color: #17352c; --bs-btn-hover-bg: #0f261f; --bs-btn-hover-border-color: #0f261f; }
        .form-control:focus { border-color: #214b3f; box-shadow: 0 0 0 .2rem rgba(33,75,63,.18); }
    </style>
    @include('partials.theme', ['bawaan' => 'dark'])
    @include('partials.theme-login')
</head>
<body>
<button type="button" class="btn btn-sm theme-float theme-toggle">Tema</button>
<div class="box">
    <h1>Kas Kelas SI C</h1>
    <p class="text-secondary mb-4">Masuk untuk melihat atau mengelola uang kas.</p>

    @if($errors->any())
        <div class="alert alert-danger py-2" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input id="username" name="username" value="{{ old('username') }}" class="form-control" autocomplete="username" autofocus required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" type="password" name="password" class="form-control" autocomplete="current-password" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary w-100">Masuk</button>
    </form>
    <div class="text-center mt-3"><a href="{{ route('landing') }}" class="small text-secondary text-decoration-none">&larr; Kembali ke beranda</a></div>
</div>
</body>
</html>
