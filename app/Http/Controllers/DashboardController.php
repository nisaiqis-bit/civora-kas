<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Pembayaran;
use App\Models\PeriodeKas;
use App\Models\TransaksiKas;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $periode = PeriodeKas::aktif()->first();
        $ringkasan = TransaksiKas::ringkasan();

        $totalMahasiswa = Mahasiswa::count();
        $lunas = $menunggu = $belum = 0;
        $saya = null;

        if ($periode) {
            $perStatus = Pembayaran::where('id_periode', $periode->id_periode)
                ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
            $lunas = (int) ($perStatus['lunas'] ?? 0);
            $menunggu = (int) ($perStatus['menunggu'] ?? 0);
            $belum = $periode->mahasiswaBelumBayar()->count();

            if ($user->role === 'mahasiswa' && $user->mahasiswa) {
                $saya = Pembayaran::where('id_periode', $periode->id_periode)
                    ->where('id_mahasiswa', $user->mahasiswa->id_mahasiswa)->first();
            }
        }

        $terakhir = TransaksiKas::orderByDesc('tanggal')->orderByDesc('id_transaksi')->limit(6)->get();

        return view('dashboard', compact(
            'periode', 'ringkasan', 'totalMahasiswa', 'lunas', 'menunggu', 'belum', 'saya', 'terakhir'
        ));
    }
}
