<?php

namespace App\Http\Controllers;

use App\Models\TransaksiKas;
use Illuminate\Http\Request;

class TransaksiKasController extends Controller
{
    /** Transparansi pemasukan, pengeluaran, dan saldo - dapat dilihat semua role. */
    public function index(Request $request)
    {
        $filter = $request->only(['jenis', 'dari', 'sampai']);

        $daftar = TransaksiKas::with('user')
            ->when($filter['jenis'] ?? null, fn ($q, $v) => $q->where('jenis_transaksi', $v))
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->orderByDesc('tanggal')->orderByDesc('id_transaksi')
            ->paginate(15)->withQueryString();

        $ringkasan = TransaksiKas::ringkasan();

        return view('transaksi.index', compact('daftar', 'ringkasan', 'filter'));
    }

    public function create()
    {
        return view('transaksi.form', ['transaksi' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($pesan = $this->cekSaldo($data)) {
            return back()->withInput()->withErrors(['jumlah' => $pesan]);
        }

        TransaksiKas::create($data + ['id_user' => auth()->id()]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function edit(TransaksiKas $transaksi)
    {
        if ($transaksi->id_pembayaran) {
            return redirect()->route('transaksi.index')
                ->with('error', 'Pemasukan dari pembayaran mahasiswa diubah lewat menu Pembayaran.');
        }

        return view('transaksi.form', compact('transaksi'));
    }

    public function update(Request $request, TransaksiKas $transaksi)
    {
        if ($transaksi->id_pembayaran) {
            return redirect()->route('transaksi.index')
                ->with('error', 'Pemasukan dari pembayaran mahasiswa diubah lewat menu Pembayaran.');
        }

        $data = $this->validated($request);

        if ($pesan = $this->cekSaldo($data, $transaksi->id_transaksi)) {
            return back()->withInput()->withErrors(['jumlah' => $pesan]);
        }

        $transaksi->update($data);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroy(TransaksiKas $transaksi)
    {
        if ($transaksi->id_pembayaran) {
            return back()->with('error', 'Pemasukan dari pembayaran mahasiswa dihapus lewat menu Pembayaran.');
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi kas berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tanggal' => 'required|date',
            'jenis_transaksi' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:500',
            'jumlah' => 'required|numeric|gt:0|max:9999999999',
        ]);
    }

    /** Pengeluaran tidak boleh melebihi saldo kas. */
    private function cekSaldo(array $data, ?int $kecualiId = null): ?string
    {
        if ($data['jenis_transaksi'] !== 'pengeluaran') {
            return null;
        }

        $saldo = TransaksiKas::ringkasan($kecualiId)['saldo'];

        return $data['jumlah'] > $saldo
            ? 'Pengeluaran melebihi saldo kas saat ini (Rp ' . number_format($saldo, 0, ',', '.') . ').'
            : null;
    }
}
