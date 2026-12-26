<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PeriodeKas;
use App\Models\TransaksiKas;
use App\Models\User;

/**
 * Landing page publik (sebelum login).
 * Hanya menampilkan data ringkas: tidak ada nomor HP / NIM yang dibuka ke publik.
 */
class LandingController extends Controller
{
    public function index()
    {
        $periode = PeriodeKas::aktif()->first();
        $ringkasan = TransaksiKas::ringkasan();

        // Pemasukan & pengeluaran pada bulan berjalan
        $bulanIni = fn (string $jenis) => (float) TransaksiKas::where('jenis_transaksi', $jenis)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');

        $pemasukanBulanIni = $bulanIni('pemasukan');
        $pengeluaranBulanIni = $bulanIni('pengeluaran');
        $jumlahPengeluaranBulanIni = TransaksiKas::where('jenis_transaksi', 'pengeluaran')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();

        // Status pembayaran tiap mahasiswa pada periode aktif
        $baris = collect();
        if ($periode) {
            $baris = Mahasiswa::with(['user', 'pembayaran' => fn ($q) => $q->where('id_periode', $periode->id_periode)])
                ->orderBy('nim')->get()
                ->map(fn ($m) => (object) [
                    'nama' => $m->user->nama,
                    'foto' => $m->user->foto,
                    'status' => $m->pembayaran->first()?->status ?? 'belum', // belum | menunggu | lunas | ditolak
                ]);
        }

        $hitung = [
            'lunas' => $baris->where('status', 'lunas')->count(),
            'menunggu' => $baris->where('status', 'menunggu')->count(),
            'ditolak' => $baris->where('status', 'ditolak')->count(),
            'belum' => $baris->where('status', 'belum')->count(),
        ];

        // Buronan = belum punya data pembayaran di periode aktif (aturan yang sama dengan /bounty)
        $buronan = $periode
            ? $periode->mahasiswaBelumBayar()->get()
            : collect();

        $pengeluaranTerakhir = TransaksiKas::where('jenis_transaksi', 'pengeluaran')
            ->orderByDesc('tanggal')->orderByDesc('id_transaksi')
            ->limit(3)->get();

        return view('landing', [
            'periode' => $periode,
            'ringkasan' => $ringkasan,
            'pemasukanBulanIni' => $pemasukanBulanIni,
            'pengeluaranBulanIni' => $pengeluaranBulanIni,
            'jumlahPengeluaranBulanIni' => $jumlahPengeluaranBulanIni,
            'totalMahasiswa' => Mahasiswa::count(),
            'totalDosen' => User::where('role', 'dosen')->count(),
            'baris' => $baris,
            'hitung' => $hitung,
            'buronan' => $buronan,
            'pengeluaranTerakhir' => $pengeluaranTerakhir,
        ]);
    }
}
