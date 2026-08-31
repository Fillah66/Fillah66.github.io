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
        Schema::create('himpunan_fuzzies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gejala_id')->constrained('gejala_variabels')->onDelete('cascade');
            $table->string('kategori');
            $table->float('batas_bawah');
            $table->float('batas_tengah');
            $table->float('batas_atas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('himpunan_fuzzies');
    }
};
