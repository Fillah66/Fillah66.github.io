<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GejalaVariabel extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi
    protected $fillable = ['kode_gejala', 'nama_gejala', 'satuan'];

    // Jembatan Relasi 1: Satu Gejala (G01/G02/G03) memiliki BANYAK Pertanyaan
    public function pertanyaans()
    {
        return $this->hasMany(Pertanyaan::class, 'gejala_id');
    }

    // Jembatan Relasi 2: Satu Gejala (G01/G02/G03) memiliki BANYAK Himpunan Fuzzy (Batas Kurva)
    public function himpunanFuzzies()
    {
        return $this->hasMany(HimpunanFuzzy::class, 'gejala_id');
    }
}