<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel solusi_fuzzies.
     */
    public function up(): void
    {
        Schema::create('solusi_fuzzies', function (Blueprint $table) {
            $table->id();
            $table->string('nama_keputusan'); 
            
            // Menggunakan decimal(5,2) agar presisi angka pecahan Fuzzy akurat maksimal 100.00
            $table->decimal('batas_minimal', 5, 2); 
            $table->decimal('batas_maksimal', 5, 2);
            
            // Warna untuk UI/UX (Contoh: 'emerald', 'yellow', 'orange', 'red')
            $table->string('warna_alert', 50); 
            
            // Rekomendasi tindakan medis dari pakar
            $table->text('rek_klinis'); 
            
            // Rekomendasi tindakan mandiri untuk pasien
            $table->text('rek_mandiri'); 
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('solusi_fuzzies');
    }
};