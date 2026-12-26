<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Pembayaran;
use App\Models\PeriodeKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    /** Riwayat pembayaran - dapat dilihat semua role. */
    public function index(Request $request)
    {
        $filter = $request->only(['id_periode', 'status', 'q']);

        $daftar = Pembayaran::with('mahasiswa.user', 'periode')
            ->when($filter['id_periode'] ?? null, fn ($q, $v) => $q->where('id_periode', $v))
            ->when($filter['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filter['q'] ?? null, fn ($q, $v) => $q->whereHas('mahasiswa', fn ($m) => $m
                ->where('nim', 'like', "%{$v}%")
                ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$v}%"))))
            ->orderByDesc('tanggal_bayar')->orderByDesc('id_pembayaran')
            ->paginate(15)->withQueryString();

        $periodeList = PeriodeKas::orderByDesc('tahun')->orderByDesc('bulan')->get();

        return view('pembayaran.index', compact('daftar', 'periodeList', 'filter'));
    }

    public function create()
    {
        return view('pembayaran.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            if ($request->hasFile('bukti_bayar')) {
                $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti', 'public');
            }
            $pembayaran = Pembayaran::create($data);
            $pembayaran->syncTransaksi(auth()->id());
        });

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('pembayaran.form', $this->formData($pembayaran));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $this->validated($request, $pembayaran);

        DB::transaction(function () use ($request, $data, $pembayaran) {
            if ($request->hasFile('bukti_bayar')) {
                if ($pembayaran->bukti_bayar) {
                    Storage::disk('public')->delete($pembayaran->bukti_bayar);
                }
                $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti', 'public');
            }
            $pembayaran->update($data);
            $pembayaran->syncTransaksi(auth()->id());
        });

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        // transaksi pemasukan terkait ikut terhapus (ON DELETE CASCADE) agar saldo tetap benar
        if ($pembayaran->bukti_bayar) {
            Storage::disk('public')->delete($pembayaran->bukti_bayar);
        }
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dihapus.');
    }

    /** Terima (lunas) atau tolak pengajuan mahasiswa. */
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate(['status' => 'required|in:lunas,ditolak']);

        DB::transaction(function () use ($data, $pembayaran) {
            $pembayaran->update(['status' => $data['status']]);
            $pembayaran->syncTransaksi(auth()->id());
        });

        return back()->with('success', $data['status'] === 'lunas'
            ? 'Pembayaran diterima dan masuk ke kas.'
            : 'Pembayaran ditolak.');
    }

    private function formData(?Pembayaran $pembayaran): array
    {
        return [
            'pembayaran' => $pembayaran,
            'mahasiswaList' => Mahasiswa::with('user')->orderBy('nim')->get(),
            'periodeList' => PeriodeKas::orderByDesc('tahun')->orderByDesc('bulan')->get(),
            'periodeAktif' => PeriodeKas::aktif()->first(),
        ];
    }

    private function validated(Request $request, ?Pembayaran $pembayaran = null): array
    {
        return $request->validate([
            'id_mahasiswa' => 'required|exists:mahasiswa,id_mahasiswa',
            'id_periode' => ['required', 'exists:periode_kas,id_periode',
                Rule::unique('pembayaran', 'id_periode')
                    ->where('id_mahasiswa', $request->input('id_mahasiswa'))
                    ->ignore($pembayaran?->id_pembayaran, 'id_pembayaran')],
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|gt:0|max:9999999999',
            'status' => 'required|in:menunggu,lunas,ditolak',
            'metode_bayar' => 'required|in:tunai,transfer,qris',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'id_periode.unique' => 'Mahasiswa ini sudah memiliki data pembayaran untuk periode tersebut.',
        ]);
    }
}
