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
        Schema::create('titik_jemput_turun', function (Blueprint $table) {
            $table->bigIncrements('id_titik_jemput_turun');
            $table->string('id_rute');
            $table->string('nama_titik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titik_jemput_turun');
    }
};
