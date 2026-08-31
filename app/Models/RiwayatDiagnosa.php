<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatDiagnosa extends Model
{
    use HasFactory;
    
    // Membuka segel Mass Assignment agar semua kolom bisa diisi
    protected $guarded = ['id'];

    // Memastikan skor mentah diubah menjadi bentuk array (JSON) secara otomatis
    protected $casts = [
        'skor_mentah' => 'array',
        'jawaban_detail' => 'array',
    ];

    public static function bersihkanKadaluarsa()
    {
        // Menghapus seluruh data yang dibuat lebih dari 24 jam yang lalu
        self::where('created_at', '<', now()->subHours(24))->delete();
    }
}