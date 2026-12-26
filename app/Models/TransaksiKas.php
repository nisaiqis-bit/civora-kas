<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKas extends Model
{
    protected $table = 'transaksi_kas';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = ['id_user', 'id_pembayaran', 'tanggal', 'jenis_transaksi', 'keterangan', 'jumlah'];
    protected $casts = ['tanggal' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }

    /** Saldo tidak disimpan, selalu dihitung: pemasukan - pengeluaran. */
    public static function ringkasan(?int $kecualiId = null): array
    {
        $base = fn () => static::query()->when($kecualiId, fn ($q) => $q->where('id_transaksi', '!=', $kecualiId));

        $masuk = (float) $base()->where('jenis_transaksi', 'pemasukan')->sum('jumlah');
        $keluar = (float) $base()->where('jenis_transaksi', 'pengeluaran')->sum('jumlah');

        return ['pemasukan' => $masuk, 'pengeluaran' => $keluar, 'saldo' => $masuk - $keluar];
    }
}
