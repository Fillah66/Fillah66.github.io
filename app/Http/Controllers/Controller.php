<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class Controller
{
    protected function catatLog($aksi, $detail)
    {
        try {
            // Ambil ID Admin. Jika sistem gagal membaca session, paksa gunakan angka 1 (Admin Utama)
            $userId = Auth::id() ?? 1; 

            DB::table('log_aktivitas')->insert([
                'user_id'    => $userId, 
                'aksi'       => $aksi,
                'detail'     => $detail,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Exception $e) {
            // Biarkan lewat jika tabel belum terbuat, agar tidak membuat aplikasi crash
        }
    }
}
