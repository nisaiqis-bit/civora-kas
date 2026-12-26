<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeKas extends Model
{
    protected $table = 'periode_kas';
    protected $primaryKey = 'id_periode';
    protected $fillable = ['bulan', 'tahun', 'nominal_kas', 'status_periode'];

    public const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_periode', 'id_periode');
    }

    public function getLabelAttribute(): string
    {
        return self::BULAN[$this->bulan] . ' ' . $this->tahun;
    }

    public function scopeAktif($query)
    {
        return $query->where('status_periode', 'aktif')->orderByDesc('tahun')->orderByDesc('bulan');
    }

    /**
     * "Belum bayar" = mahasiswa yang belum punya data pembayaran pada periode ini
     * (sesuai aturan bisnis di dokumen). Dipakai fitur Bounty Belum Bayar.
     */
    public function mahasiswaBelumBayar()
    {
        return Mahasiswa::with('user')
            ->whereDoesntHave('pembayaran', fn ($q) => $q->where('id_periode', $this->id_periode))
            ->orderBy('nim');
    }
}
