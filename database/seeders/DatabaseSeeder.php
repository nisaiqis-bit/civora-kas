<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Pembayaran;
use App\Models\PeriodeKas;
use App\Models\TransaksiKas;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password semua akun contoh: "password"
        $bendahara = User::updateOrCreate(
            ['username' => 'bendahara'],
            [
                'nama' => 'Bendahara Kelas',
                'password' => 'password',
                'role' => 'bendahara',
            ]
        );

        User::updateOrCreate(
            ['username' => 'dosen'],
            [
                'nama' => 'Rahmat Irsyada, M.Pd',
                'password' => 'password',
                'role' => 'dosen',
            ]
        );

        // Contoh mahasiswa (kelompok 1 pada dokumen). Login memakai NIM.
        $daftar = [
            ['Adnan Maulana', '10112006'],
            ['Al Dinho Akbar N', '10112009'],
            ['Alisha Mutia Sholihah', '10112012'],
            ['Arlinda Dwi Ragindiani', '10112015'],
            ['Bilqis Khaerunisa', '10112018'],
            ['Citra Firda Kirani', '10112021'],
            ['Della Ramadhani Putri', '10112024'],
            ['Egaku Dasya Fidastyawan', '10112027'],
            ['Fania Aurel', '10112030'],
            ['Fina Amelia Sukowati', '10112033'],
            ['Hafizan Zikri Ramdani', '10112036'],
            ['Indy Amalia Nur Sofyan', '10112039'],
            ['Muhamad Fikri', '10112045'],
            ['Muhammad Nazriel Fadhillah', '10112048'],
            ['Nadine Sanrilia Martin', '10112051'],
            ['Nayla Rafa Aulia', '10112054'],
            ['Nindi Anindia', '10112057'],
            ['Raffi Saputra', '10112063'],
            ['Rayhan Alif Abiyyu', '10112066'],
            ['Riefky Nugraha Rosdimana', '10112069'],
            ['Shahibul Fadhilah', '10112072'],
            ['Sudrajat Maulana', '10112075'],
            ['Syifa Zakiyah Az Zahra', '10112078'],
            ['Yanuar Faturrahman', '10112081'],
            ['Zakiyyah Putri Kusumawati', '10112084'],
        ];

        $mhs = collect($daftar)->map(function ($d, $i) {
            $user = User::updateOrCreate(
                ['username' => $d[1]],
                [
                    'nama' => $d[0],
                    'password' => 'password',
                    'role' => 'mahasiswa',
                ]
            );

            return Mahasiswa::updateOrCreate(
                ['nim' => $d[1]],
                [
                    'id_user' => $user->id_user,
                    'kelas' => 'SI C',
                    'phone' => '08123456' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                ]
            );
        });

        // Periode: bulan lalu (nonaktif) dan bulan ini (aktif)
        $lalu = now()->subMonthNoOverflow();
        $periodeLalu = PeriodeKas::updateOrCreate(
            ['bulan' => $lalu->month, 'tahun' => $lalu->year],
            [
                'nominal_kas' => 10000,
                'status_periode' => 'nonaktif',
            ]
        );
        $periodeIni = PeriodeKas::updateOrCreate(
            ['bulan' => now()->month, 'tahun' => now()->year],
            [
                'nominal_kas' => 10000,
                'status_periode' => 'aktif',
            ]
        );

        // Bulan lalu: semua lunas
        foreach ($mhs as $m) {
            $p = Pembayaran::updateOrCreate(
                [
                    'id_mahasiswa' => $m->id_mahasiswa,
                    'id_periode' => $periodeLalu->id_periode,
                ],
                [
                    'tanggal_bayar' => $lalu->copy()->day(10),
                    'jumlah_bayar' => 10000,
                    'status' => 'lunas',
                    'metode_bayar' => 'tunai',
                ]
            );
            $p->syncTransaksi($bendahara->id_user);
        }

        // Bulan ini: 2 lunas, 1 menunggu verifikasi, sisanya belum bayar
        foreach ($mhs->take(2) as $m) {
            $p = Pembayaran::updateOrCreate(
                [
                    'id_mahasiswa' => $m->id_mahasiswa,
                    'id_periode' => $periodeIni->id_periode,
                ],
                [
                    'tanggal_bayar' => now(),
                    'jumlah_bayar' => 10000,
                    'status' => 'lunas',
                    'metode_bayar' => 'tunai',
                ]
            );
            $p->syncTransaksi($bendahara->id_user);
        }

        Pembayaran::updateOrCreate(
            [
                'id_mahasiswa' => $mhs[2]->id_mahasiswa,
                'id_periode' => $periodeIni->id_periode,
            ],
            [
                'tanggal_bayar' => now(),
                'jumlah_bayar' => 10000,
                'status' => 'menunggu',
                'metode_bayar' => 'transfer',
                'keterangan' => 'Transfer via bank',
            ]
        );

        TransaksiKas::updateOrCreate(
            [
                'id_user' => $bendahara->id_user,
                'keterangan' => 'Beli spidol dan penghapus papan tulis',
            ],
            [
                'tanggal' => now()->subDays(5),
                'jenis_transaksi' => 'pengeluaran',
                'jumlah' => 25000,
            ]
        );
    }
}