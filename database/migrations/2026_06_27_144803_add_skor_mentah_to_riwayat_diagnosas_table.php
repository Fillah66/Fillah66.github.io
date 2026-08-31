<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_diagnosas', function (Blueprint $table) {
            // Menambahkan kolom tipe JSON setelah kolom usia
            $table->json('skor_mentah')->nullable()->after('usia');
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_diagnosas', function (Blueprint $table) {
            $table->dropColumn('skor_mentah');
        });
    }
};