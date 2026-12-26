<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\PeriodeKas;
use App\Services\WhatsApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StatusController extends Controller
{
    /** Status pembayaran setiap mahasiswa pada satu periode (sudah / belum bayar). */
    public function status(Request $request)
    {
        $periodeList = PeriodeKas::orderByDesc('tahun')->orderByDesc('bulan')->get();
        $periode = $request->filled('id_periode')
            ? $periodeList->firstWhere('id_periode', (int) $request->id_periode)
            : (PeriodeKas::aktif()->first() ?? $periodeList->first());

        $baris = collect();
        if ($periode) {
            $baris = Mahasiswa::with(['user', 'pembayaran' => fn ($q) => $q->where('id_periode', $periode->id_periode)])
                ->orderBy('nim')->get()
                ->map(fn ($m) => (object) [
                    'mahasiswa' => $m,
                    'pembayaran' => $m->pembayaran->first(), // null = belum bayar
                ]);
        }

        $hitung = [
            'lunas' => $baris->filter(fn ($b) => $b->pembayaran?->status === 'lunas')->count(),
            'menunggu' => $baris->filter(fn ($b) => $b->pembayaran?->status === 'menunggu')->count(),
            'ditolak' => $baris->filter(fn ($b) => $b->pembayaran?->status === 'ditolak')->count(),
            'belum' => $baris->filter(fn ($b) => $b->pembayaran === null)->count(),
        ];

        // Filter status & pencarian; angka ringkasan tetap menghitung semua mahasiswa
        $statusList = ['lunas' => 'Lunas', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak', 'belum' => 'Belum bayar'];
        $status = array_key_exists((string) $request->query('status'), $statusList) ? $request->query('status') : null;
        $q = trim((string) $request->query('q'));

        $baris = $baris
            ->when($status, fn ($c, $s) => $c->filter(fn ($b) => ($b->pembayaran?->status ?? 'belum') === $s))
            ->when($q !== '', fn ($c) => $c->filter(fn ($b) => mb_stripos($b->mahasiswa->user->nama, $q) !== false
                || mb_stripos($b->mahasiswa->nim, $q) !== false))
            ->values();

        return view('status', compact('periodeList', 'periode', 'baris', 'hitung', 'statusList', 'status', 'q'));
    }

    /** Bounty Belum Bayar + teks penagihan otomatis + link chat WhatsApp. */
    public function bounty()
    {
        $periode = PeriodeKas::aktif()->first();
        $belum = $periode ? $periode->mahasiswaBelumBayar()->get() : collect();
        $teks = $this->teksTagihan($periode, $belum);

        // Link chat pribadi per mahasiswa (null bila nomor HP kosong / tidak valid)
        $nominal = $periode ? $this->rupiah($periode->nominal_kas) : null;
        $belum->each(function ($m) use ($periode, $nominal) {
            $m->wa_link = WhatsApp::chatLink($m->phone,
                "Halo {$m->user->nama} ({$m->nim}),\n"
                . "Pengingat uang kas periode {$periode->label} sebesar {$nominal} belum tercatat.\n"
                . "Mohon segera dibayarkan ke bendahara atau lewat sistem kas kelas. Terima kasih.");
        });

        $grupSiap = WhatsApp::grupSiap();
        $shareLink = $teks ? WhatsApp::shareLink($teks) : null;
        $terakhirTagih = Cache::get(self::CACHE_TAGIH);

        return view('bounty', compact('periode', 'belum', 'teks', 'grupSiap', 'shareLink', 'terakhirTagih'));
    }

    /** Tombol "Tagih": kirim teks penagihan langsung ke grup WhatsApp kelas. */
    public function tagih()
    {
        $periode = PeriodeKas::aktif()->first();
        $teks = $this->teksTagihan($periode, $periode ? $periode->mahasiswaBelumBayar()->get() : collect());

        if (! $teks) {
            return back()->with('error', 'Tidak ada mahasiswa yang perlu ditagih.');
        }

        $jeda = config('services.whatsapp.jeda_menit', 5);
        $terakhir = Cache::get(self::CACHE_TAGIH);
        if ($terakhir && now()->diffInMinutes($terakhir, true) < $jeda) {
            return back()->with('error', "Tagihan baru saja dikirim. Tunggu {$jeda} menit sebelum menagih lagi.");
        }

        $hasil = WhatsApp::kirimKeGrup($teks);
        if (! $hasil['ok']) {
            return back()->with('error', $hasil['pesan']);
        }

        Cache::forever(self::CACHE_TAGIH, now());

        return back()->with('success', $hasil['pesan']);
    }

    private const CACHE_TAGIH = 'bounty.terakhir_tagih_wa';

    private function teksTagihan(?PeriodeKas $periode, $belum): ?string
    {
        if (! $periode || $belum->isEmpty()) {
            return null;
        }

        $nominal = $this->rupiah($periode->nominal_kas);
        $baris = $belum->values()->map(fn ($m, $i) => ($i + 1) . '. ' . $m->user->nama . ' (' . $m->nim . ')');

        return "Halo teman-teman,\n"
            . "Pengingat uang kas periode {$periode->label} sebesar {$nominal}.\n\n"
            . "Yang belum bayar:\n"
            . $baris->implode("\n")
            . "\n\nMohon segera dibayarkan ke bendahara atau lewat sistem kas kelas. Terima kasih.";
    }

    private function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}
