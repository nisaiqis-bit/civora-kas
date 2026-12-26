<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Helper WhatsApp untuk penagihan kas.
 *
 * - chatLink(): link wa.me untuk chat pribadi (tanpa gateway, langsung buka WhatsApp).
 * - kirimKeGrup(): kirim pesan otomatis ke grup lewat gateway Fonnte (butuh token & ID grup di .env).
 */
class WhatsApp
{
    /** Ubah nomor lokal (08xx / +62 / 62) menjadi format internasional 62xxx. Null bila tidak valid. */
    public static function normalisasiNomor(?string $nomor): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);

        if ($angka === '') {
            return null;
        }
        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '62' . $angka;
        }

        // Nomor HP Indonesia: 62 + 9–13 digit
        return preg_match('/^62\d{9,13}$/', $angka) ? $angka : null;
    }

    /** Link chat langsung ke satu nomor dengan pesan yang sudah terisi. */
    public static function chatLink(?string $nomor, string $pesan): ?string
    {
        $nomor = self::normalisasiNomor($nomor);

        return $nomor ? 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan) : null;
    }

    /** Link bagikan tanpa nomor tujuan: WhatsApp akan meminta memilih chat/grup. */
    public static function shareLink(string $pesan): string
    {
        return 'https://wa.me/?text=' . rawurlencode($pesan);
    }

    public static function grupSiap(): bool
    {
        return filled(config('services.whatsapp.token')) && filled(config('services.whatsapp.group_id'));
    }

    /**
     * Kirim pesan ke grup WhatsApp lewat Fonnte.
     *
     * @return array{ok: bool, pesan: string}
     */
    public static function kirimKeGrup(string $pesan): array
    {
        if (! self::grupSiap()) {
            return ['ok' => false, 'pesan' => 'Gateway WhatsApp belum diatur (WA_FONNTE_TOKEN / WA_GROUP_ID di .env).'];
        }

        try {
            $res = Http::timeout(20)
                ->withHeaders(['Authorization' => config('services.whatsapp.token')])
                ->asForm()
                ->post(config('services.whatsapp.endpoint'), [
                    'target' => config('services.whatsapp.group_id'),
                    'message' => $pesan,
                ]);
        } catch (Throwable $e) {
            report($e);

            return ['ok' => false, 'pesan' => 'Tidak bisa menghubungi gateway WhatsApp: ' . $e->getMessage()];
        }

        $body = $res->json() ?? [];
        if ($res->successful() && ($body['status'] ?? false)) {
            return ['ok' => true, 'pesan' => 'Tagihan terkirim ke grup WhatsApp.'];
        }

        return ['ok' => false, 'pesan' => 'Gateway menolak pesan: ' . ($body['reason'] ?? $body['detail'] ?? 'HTTP ' . $res->status())];
    }
}
