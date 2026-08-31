<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AturanFuzzy extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel yang terhubung dengan model.
     * (Bisa diaktifkan jika nama tabel di database Anda jamak/plural)
     */
    protected $table = 'aturan_fuzzies';

    /**
     * Menggunakan guarded kosong [] sebagai pengganti fillable.
     * Ini menyelaraskan dengan SolusiFuzzy dan mengizinkan Laravel memproses data Soft Deletes 
     * serta log deleted_at secara mass-assignment tanpa blokir keamanan.
     */
    protected $guarded = [];

    /**
     * FITUR UTAMA SINKRONISASI AI:
     * Otomatis mengonversi string JSON 'kondisi_if' dari database MySQL 
     * menjadi Array murni saat dipanggil di Controller, dan sebaliknya saat disimpan.
     */
    protected $casts = [
        'kondisi_if' => 'array',
    ];
}