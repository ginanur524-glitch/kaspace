<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('pemasukan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_siswa');              // Nama siswa
            $table->integer('jumlah');                 // Jumlah uang yang dibayarkan
            $table->string('metode_pembayaran');       // Metode pembayaran (tunai, transfer, dll)
            $table->date('tanggal');                   // Tanggal pemasukan
            $table->string('bukti')->nullable();       // Bukti pembayaran (opsional, misalnya foto/struk)
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukan');
    }
};
