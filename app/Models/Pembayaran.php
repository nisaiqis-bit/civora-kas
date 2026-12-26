<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = [
        'id_mahasiswa', 'id_periode', 'tanggal_bayar', 'jumlah_bayar',
        'status', 'metode_bayar', 'bukti_bayar', 'keterangan',
    ];
    protected $casts = ['tanggal_bayar' => 'date'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeKas::class, 'id_periode', 'id_periode');
    }

    public function transaksi()
    {
        return $this->hasOne(TransaksiKas::class, 'id_pembayaran', 'id_pembayaran');
    }

    /**
     * Jaga konsistensi saldo: pembayaran berstatus "lunas" otomatis punya
     * satu transaksi pemasukan; status lain tidak punya.
     */
    public function syncTransaksi(int $idUser): void
    {
        if ($this->status === 'lunas') {
            $this->loadMissing('mahasiswa.user', 'periode');
            TransaksiKas::updateOrCreate(
                ['id_pembayaran' => $this->id_pembayaran],
                [
                    'id_user' => $idUser,
                    'tanggal' => $this->tanggal_bayar,
                    'jenis_transaksi' => 'pemasukan',
                    'keterangan' => 'Kas ' . $this->periode->label . ' - ' . $this->mahasiswa->user->nama,
                    'jumlah' => $this->jumlah_bayar,
                ]
            );
        } else {
            TransaksiKas::where('id_pembayaran', $this->id_pembayaran)->delete();
        }
    }
}
