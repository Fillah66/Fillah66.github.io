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
        Schema::create('riwayat_diagnosas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_anonim');
            $table->integer('usia');
            $table->float('hasil_defuzzifikasi')->nullable();
            $table->string('status_risiko')->nullable();
            $table->timestamps();
            $table->string('pin_privasi', 4)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_diagnosas');
    }
};
