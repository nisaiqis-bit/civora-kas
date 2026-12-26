<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PeriodeKas;
use Illuminate\Http\Request;

class AjukanPembayaranController extends Controller
{
    public function create()
    {
        $periode = PeriodeKas::aktif()->first();
        $mahasiswa = auth()->user()->mahasiswa;
        $existing = ($periode && $mahasiswa)
            ? Pembayaran::where('id_periode', $periode->id_periode)
                ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)->first()
            : null;

        return view('pembayaran.ajukan', compact('periode', 'mahasiswa', 'existing'));
    }

    public function store(Request $request)
    {
        $periode = PeriodeKas::aktif()->first();
        $mahasiswa = auth()->user()->mahasiswa;

        if (! $periode) {
            return back()->with('error', 'Belum ada periode kas yang aktif.');
        }
        if (! $mahasiswa) {
            return back()->with('error', 'Akun Anda belum terhubung dengan data mahasiswa.');
        }

        $data = $request->validate([
            'metode_bayar' => 'required|in:tunai,transfer,qris',
            'bukti_bayar' => 'nullable|required_unless:metode_bayar,tunai|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'bukti_bayar.required_unless' => 'Unggah bukti pembayaran untuk metode transfer atau QRIS.',
        ]);

        $existing = Pembayaran::where('id_periode', $periode->id_periode)
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)->first();

        // Satu mahasiswa hanya punya satu data per periode; hanya yang ditolak boleh diajukan ulang.
        if ($existing && $existing->status !== 'ditolak') {
            return back()->with('error', 'Anda sudah mengajukan pembayaran untuk periode ini.');
        }

        $payload = [
            'tanggal_bayar' => now()->toDateString(),
            'jumlah_bayar' => $periode->nominal_kas, // nominal ditentukan periode, bukan input mahasiswa
            'status' => 'menunggu',
            'metode_bayar' => $data['metode_bayar'],
            'keterangan' => $data['keterangan'] ?? null,
        ];
        if ($request->hasFile('bukti_bayar')) {
            $payload['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti', 'public');
        }

        if ($existing) {
            $existing->update($payload);
        } else {
            Pembayaran::create($payload + [
                'id_mahasiswa' => $mahasiswa->id_mahasiswa,
                'id_periode' => $periode->id_periode,
            ]);
        }

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pengajuan terkirim. Menunggu verifikasi bendahara.');
    }
}
