<?php

use App\Http\Controllers\AjukanPembayaranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PeriodeKasController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TransaksiKasController;
use App\Http\Controllers\BeritaController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// Landing page publik (sebelum login)
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Bisa dilihat semua role (bendahara, mahasiswa, dosen)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/status', [StatusController::class, 'status'])->name('status');
    Route::get('/bounty', [StatusController::class, 'bounty'])->name('bounty');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/transaksi', [TransaksiKasController::class, 'index'])->name('transaksi.index');

    // Hanya bendahara: CRUD
    Route::middleware(EnsureRole::class . ':bendahara')->group(function () {
        Route::resource('mahasiswa', MahasiswaController::class)
            ->except('show')->parameters(['mahasiswa' => 'mahasiswa']);

        Route::resource('periode', PeriodeKasController::class)
            ->except('show')->parameters(['periode' => 'periode']);

        Route::resource('pembayaran', PembayaranController::class)
            ->except(['index', 'show'])->parameters(['pembayaran' => 'pembayaran']);
        Route::post('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])
            ->name('pembayaran.verifikasi');

        // Kirim tagihan Bounty ke grup WhatsApp
        Route::post('/bounty/tagih', [StatusController::class, 'tagih'])->name('bounty.tagih');

        Route::resource('transaksi', TransaksiKasController::class)
            ->except(['index', 'show'])->parameters(['transaksi' => 'transaksi']);
    });

    // Hanya mahasiswa: mengajukan pembayaran
    Route::middleware(EnsureRole::class . ':mahasiswa')->group(function () {
        Route::get('/ajukan', [AjukanPembayaranController::class, 'create'])->name('ajukan.create');
        Route::post('/ajukan', [AjukanPembayaranController::class, 'store'])->name('ajukan.store');
    });

    //Berita CIvora
    Route::get('/berita', [BeritaController::class, 'berita'])->name('berita');
});
