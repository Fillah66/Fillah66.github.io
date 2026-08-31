<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FuzzyController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ==============================================================================
// 1. RUTE HALAMAN UTAMA (LANDING PAGE)
// ==============================================================================
Route::get('/', function () {
    return view('welcome');
});


// ==============================================================================
// 2. RUTE GUEST / PASIEN (TIDAK PERLU LOGIN)
// ==============================================================================
// Akses Kuesioner
Route::get('/diagnosa', [FuzzyController::class, 'index'])->name('diagnosa.index');

/**
 * IMPLEMENTASI KEAMANAN: Rate Limiting (Throttle)
 * Membatasi akses pengiriman formulir kuesioner maksimal 3 kali dalam 1 menit per IP.
 * Langkah ini efektif memblokir serangan spam bot yang berpotensi membanjiri database.
 */
Route::post('/diagnosa/hitung', [FuzzyController::class, 'hitung'])
    ->name('diagnosa.hitung')
    ->middleware('throttle:3,1');

// Lihat Hasil Akhir
Route::get('/hasil/{id}', [FuzzyController::class, 'hasil'])->name('diagnosa.hasil');


// ==============================================================================
// BUG FIX & SECURITY: RUTE PENCARIAN RIWAYAT (MENDUKUNG THROTTLE ANTI-BRUTEFORCE)
// ==============================================================================
// Rute untuk mengakomodasi tombol di welcome.blade.php (Landing Page) & form lama
Route::get('/cek-riwayat', [FuzzyController::class, 'cariRiwayat'])->name('diagnosa.cek_riwayat');
Route::post('/cek-riwayat', [FuzzyController::class, 'prosesCariRiwayat'])
    ->name('diagnosa.proses_cek')
    ->middleware('throttle:5,1'); // Proteksi tebakan ID rekam medis secara acak

// Rute untuk mengakomodasi tombol di hasil.blade.php yang baru
Route::get('/cari-riwayat', [FuzzyController::class, 'cariRiwayat'])->name('diagnosa.cariRiwayat');
Route::post('/cari-riwayat', [FuzzyController::class, 'prosesCariRiwayat'])
    ->name('diagnosa.prosesCariRiwayat')
    ->middleware('throttle:5,1');
// ==============================================================================


// ==============================================================================
// 3. RUTE ADMIN (WAJIB AUTENTIKASI)
// ==============================================================================
Route::middleware(['auth'])->group(function () {
    
    // A. DASBOR UTAMA
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // B. MANAJEMEN PENGETAHUAN (KUESIONER & PARAMETER)
    Route::get('/admin/kuesioner', [AdminController::class, 'kelolaKuesioner'])->name('admin.kuesioner.index');
    Route::post('/admin/kuesioner/tambah', [AdminController::class, 'tambahPertanyaan'])->name('admin.kuesioner.store');
    Route::post('/admin/kuesioner/update-massal', [AdminController::class, 'updateMassalKuesioner'])->name('admin.kuesioner.update_massal');
    Route::put('/admin/kuesioner/update/{id}', [AdminController::class, 'updatePertanyaan'])->name('admin.kuesioner.update');
    Route::delete('/admin/kuesioner/hapus/{id}', [AdminController::class, 'hapusPertanyaan'])->name('admin.kuesioner.destroy');

    /**
     * C. MANAJEMEN ATURAN LOGIKA (RULE BASE FUZZY)
     * Tetap mempertahankan fungsi penuh CRUD untuk memberikan fleksibilitas ekspansi 
     * aturan logika pakar di atas 27 kombinasi serta pemulihan data jika terjadi human error.
     */
    Route::get('/admin/aturan', [AdminController::class, 'aturanIndex'])->name('admin.aturan.index');
    Route::post('/admin/aturan/tambah', [AdminController::class, 'aturanStore'])->name('admin.aturan.store');
    Route::put('/admin/aturan/update/{id}', [AdminController::class, 'aturanUpdate'])->name('admin.aturan.update');
    Route::delete('/admin/aturan/hapus/{id}', [AdminController::class, 'aturanDestroy'])->name('admin.aturan.destroy');

    // D. MANAJEMEN SOLUSI & OUTPUT KLINIS
    Route::get('/admin/solusi', [AdminController::class, 'solusiIndex'])->name('admin.solusi.index');
    Route::post('/admin/solusi', [AdminController::class, 'solusiStore'])->name('admin.solusi.store');
    Route::put('/admin/solusi/{id}', [AdminController::class, 'solusiUpdate'])->name('admin.solusi.update');
    Route::delete('/admin/solusi/{id}', [AdminController::class, 'solusiDestroy'])->name('admin.solusi.destroy');

    // E. MANAJEMEN DATABASE RIWAYAT PASIEN
    Route::get('/admin/riwayat', [AdminController::class, 'riwayatPasien'])->name('admin.riwayat.index');
    Route::delete('/admin/riwayat/kosongkan-semua', [AdminController::class, 'hapusSemuaRiwayat'])->name('admin.riwayat.destroy_all');
    Route::get('/admin/riwayat/{id}/detail', [AdminController::class, 'detailPerhitungan'])->name('admin.riwayat.detail');
    Route::delete('/admin/riwayat/{id}', [AdminController::class, 'hapusRiwayat'])->name('admin.riwayat.destroy');

    // F. MANAJEMEN PROFIL AKUN (BAWAAN LARAVEL BREEZE)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Mengimpor Rute Autentikasi Bawaan Breeze (Login, Lupa Password, dll)
require __DIR__.'/auth.php';