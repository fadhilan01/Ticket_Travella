<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemesanan_tiket', function (Blueprint $table) {
            $table->bigIncrements('id_pemesanan_tiket');
            $table->string('id_user');
            $table->string('id_jadwal');
            $table->string('id_titik_jemput_turun');
            $table->integer('jumlah_tiket_dipesan');
            $table->string('nomor_kursi_dipilih');
            $table->string('kode_booking');
            $table->decimal('total_harga', 10, 2);
            $table->string('nama_penumpang');
            $table->enum('status', ['pending','lunas','expired','batal'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan_tiket');
    }
};
