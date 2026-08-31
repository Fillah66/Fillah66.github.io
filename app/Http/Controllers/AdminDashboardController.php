<?php

namespace App\Http\Controllers;

use App\Models\AturanFuzzy;
use App\Models\Pertanyaan;
use App\Models\RiwayatDiagnosa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- TAMBAHKAN INI UNTUK LOG AKTIVITAS

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ========================================================
        // FITUR BARU: AUTO-DELETE LOG AKTIVITAS (LEBIH DARI 7 HARI)
        // ========================================================
        // Setiap kali dasbor dimuat, sistem akan otomatis menghapus 
        // log aktivitas yang usianya sudah lebih dari 7 hari ke belakang.
        DB::table('log_aktivitas')
            ->where('created_at', '<', now()->subDays(7))
            ->delete();

        // ========================================================
        // MENGAMBIL DATA UNTUK DITAMPILKAN DI DASBOR
        // ========================================================
        $totalPasien = RiwayatDiagnosa::count();
        $jumlahRendah = RiwayatDiagnosa::where('status_risiko', 'Rendah')->count();
        $jumlahSedang = RiwayatDiagnosa::where('status_risiko', 'Sedang')->count();
        $jumlahTinggi = RiwayatDiagnosa::where('status_risiko', 'Tinggi')->count();

        $totalPertanyaan = Pertanyaan::count();
        $totalAturan = AturanFuzzy::count();
        $riwayatTerakhir = RiwayatDiagnosa::latest()->take(5)->get();

        // Mengambil 15 data log aktivitas terbaru (setelah yang kadaluarsa dibersihkan)
        // Kita hubungkan (join) dengan tabel users untuk mengambil nama adminnya
        $logAktivitas = DB::table('log_aktivitas')
            ->join('users', 'log_aktivitas.user_id', '=', 'users.id')
            ->select('log_aktivitas.*', 'users.name as nama_admin')
            ->orderBy('log_aktivitas.created_at', 'desc')
            ->limit(15)
            ->get();

        return view('admin.dashboard', compact(
            'totalPasien', 'jumlahRendah', 'jumlahSedang', 'jumlahTinggi',
            'totalPertanyaan', 'totalAturan', 'riwayatTerakhir', 'logAktivitas'
        ));
    }
}