<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id('id_mahasiswa');
            $table->foreignId('id_user')->unique()->constrained('user', 'id_user')->restrictOnDelete();
            $table->string('nim', 20)->unique();
            $table->string('kelas', 20);
            $table->string('phone', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('periode_kas', function (Blueprint $table) {
            $table->id('id_periode');
            $table->unsignedTinyInteger('bulan');
            $table->year('tahun');
            $table->decimal('nominal_kas', 12, 2);
            $table->enum('status_periode', ['aktif', 'nonaktif'])->default('nonaktif');
            $table->timestamps();
            $table->unique(['tahun', 'bulan']);
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_mahasiswa')->constrained('mahasiswa', 'id_mahasiswa')->restrictOnDelete();
            $table->foreignId('id_periode')->constrained('periode_kas', 'id_periode')->restrictOnDelete();
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->enum('status', ['menunggu', 'lunas', 'ditolak'])->default('menunggu');
            $table->enum('metode_bayar', ['tunai', 'transfer', 'qris'])->default('tunai');
            $table->string('bukti_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            // satu mahasiswa hanya punya satu data pembayaran per periode
            $table->unique(['id_mahasiswa', 'id_periode']);
        });

        Schema::create('transaksi_kas', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_user')->constrained('user', 'id_user')->restrictOnDelete();
            // terisi hanya untuk pemasukan yang berasal dari pembayaran mahasiswa
            $table->foreignId('id_pembayaran')->nullable()->unique()
                ->constrained('pembayaran', 'id_pembayaran')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis_transaksi', ['pemasukan', 'pengeluaran']);
            $table->text('keterangan');
            $table->decimal('jumlah', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_kas');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('periode_kas');
        Schema::dropIfExists('mahasiswa');
    }
};
