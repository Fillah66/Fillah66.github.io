<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GejalaVariabel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FuzzySeeder extends Seeder
{
    public function run()
    {
        // ==========================================================
        // 1. BERSIHKAN DATA LAMA
        // ==========================================================
        DB::table('pertanyaans')->delete();
        DB::table('aturan_fuzzies')->delete();
        DB::table('himpunan_fuzzies')->delete();
        DB::table('gejala_variabels')->delete();
        
        if (Schema::hasTable('solusi_fuzzies')) {
            DB::table('solusi_fuzzies')->delete();
        }

        // ==========================================================
        // 2. SUNTIK DATA KRITERIA UTAMA
        // ==========================================================
        $g01 = GejalaVariabel::create(['kode_gejala' => 'G01', 'nama_gejala' => 'Riwayat Medis (Faktor Risiko Utama)', 'satuan' => 'Skor']);
        $g02 = GejalaVariabel::create(['kode_gejala' => 'G02', 'nama_gejala' => 'Gejala Spesifik Ginjal (Nefropati)', 'satuan' => 'Skor']);
        $g03 = GejalaVariabel::create(['kode_gejala' => 'G03', 'nama_gejala' => 'Pola Hidup & Keluhan Penyerta', 'satuan' => 'Skor']);

        // ==========================================================
        // 3. SUNTIK DATA 12 PERTANYAAN KLINIS (BOBOT: 40, 35, 15, 10)
        // ==========================================================
        
        // --- Kategori G01 (Riwayat Medis DM & HT) ---
        DB::table('pertanyaans')->insert([
            ['gejala_id' => $g01->id, 'ikon_visual' => 'fa-stethoscope', 'bobot_nilai' => 40, 'teks_pertanyaan' => 'Apakah tekanan darah Anda sering terukur di atas 140/90 mmHg secara menetap, atau Anda rutin mengonsumsi obat penurun tensi?', 'created_at' => now()],
            ['gejala_id' => $g01->id, 'ikon_visual' => 'fa-vial', 'bobot_nilai' => 35, 'teks_pertanyaan' => 'Apakah Anda menderita Diabetes, ATAU kadar Gula Darah Anda sering terukur di atas 200 mg/dl dalam beberapa bulan terakhir?', 'created_at' => now()],
            ['gejala_id' => $g01->id, 'ikon_visual' => 'fa-dna', 'bobot_nilai' => 15, 'teks_pertanyaan' => 'Apakah Anda memiliki orang tua/saudara kandung dengan riwayat Penyakit Ginjal Kronis atau Cuci Darah?', 'created_at' => now()],
            ['gejala_id' => $g01->id, 'ikon_visual' => 'fa-pills', 'bobot_nilai' => 10, 'teks_pertanyaan' => 'Apakah Anda rutin mengonsumsi obat pereda nyeri (seperti Asam Mefenamat) tanpa resep dokter lebih dari 3 bulan?', 'created_at' => now()],
        ]);

        // --- Kategori G02 (Gejala Spesifik Kerusakan Ginjal / Nefropati) ---
        DB::table('pertanyaans')->insert([
            ['gejala_id' => $g02->id, 'ikon_visual' => 'fa-toilet', 'bobot_nilai' => 40, 'teks_pertanyaan' => 'Apakah air kencing Anda selalu terlihat berbusa tebal dan busanya tidak mudah hilang meskipun sudah disiram air?', 'created_at' => now()],
            ['gejala_id' => $g02->id, 'ikon_visual' => 'fa-shoe-prints', 'bobot_nilai' => 35, 'teks_pertanyaan' => 'Apakah Anda mengalami pembengkakan (edema) yang sulit kempis pada punggung kaki atau kelopak mata saat bangun pagi?', 'created_at' => now()],
            ['gejala_id' => $g02->id, 'ikon_visual' => 'fa-droplet-slash', 'bobot_nilai' => 15, 'teks_pertanyaan' => 'Apakah volume atau jumlah air kencing Anda menurun drastis dibandingkan saat Anda sehat?', 'created_at' => now()],
            ['gejala_id' => $g02->id, 'ikon_visual' => 'fa-moon', 'bobot_nilai' => 10, 'teks_pertanyaan' => 'Apakah Anda sering terbangun lebih dari 3 kali setiap malam hanya untuk buang air kecil, ATAU warna kencing kemerahan?', 'created_at' => now()],
        ]);

        // --- Kategori G03 (Pola Hidup Buruk & Keluhan Penyerta) ---
        DB::table('pertanyaans')->insert([
            ['gejala_id' => $g03->id, 'ikon_visual' => 'fa-burger', 'bobot_nilai' => 40, 'teks_pertanyaan' => 'Apakah Anda hampir setiap hari mengonsumsi minuman tinggi gula (sirup) DAN makanan tinggi garam (makanan instan)?', 'created_at' => now()],
            ['gejala_id' => $g03->id, 'ikon_visual' => 'fa-person-walking', 'bobot_nilai' => 35, 'teks_pertanyaan' => 'Apakah aktivitas fisik Anda kurang, yaitu jarang berolahraga hingga berkeringat?', 'created_at' => now()],
            ['gejala_id' => $g03->id, 'ikon_visual' => 'fa-smoking', 'bobot_nilai' => 15, 'teks_pertanyaan' => 'Apakah Anda perokok aktif, ATAU sering mengalami mati rasa/kebas pada ujung telapak kaki?', 'created_at' => now()],
            ['gejala_id' => $g03->id, 'ikon_visual' => 'fa-head-side-cough', 'bobot_nilai' => 10, 'teks_pertanyaan' => 'Apakah Anda sering merasa kelelahan ekstrim yang tidak hilang meskipun sudah tidur cukup?', 'created_at' => now()],
        ]);

        // ==========================================================
        // 4. SUNTIK BATAS KURVA HIMPUNAN FUZZY (0, 50, 100)
        // ==========================================================
        $himpunanData = [];
        $kriterias = [$g01->id, $g02->id, $g03->id];
        foreach ($kriterias as $kriteriaId) {
            $himpunanData[] = ['gejala_id' => $kriteriaId, 'kategori' => 'Rendah', 'batas_bawah' => 0, 'batas_tengah' => 0, 'batas_atas' => 50];
            $himpunanData[] = ['gejala_id' => $kriteriaId, 'kategori' => 'Sedang', 'batas_bawah' => 0, 'batas_tengah' => 50, 'batas_atas' => 100];
            $himpunanData[] = ['gejala_id' => $kriteriaId, 'kategori' => 'Tinggi', 'batas_bawah' => 50, 'batas_tengah' => 100, 'batas_atas' => 100];
        }
        DB::table('himpunan_fuzzies')->insert($himpunanData);

        // ==========================================================
        // 5. SUNTIK 27 ATURAN FUZZY (RULE BASE) SUGENO 
        // ==========================================================
        $aturanData = [];
        $tingkat = ['Rendah', 'Sedang', 'Tinggi'];
        
        foreach ($tingkat as $t1) { 
            foreach ($tingkat as $t2) { 
                foreach ($tingkat as $t3) { 
                    
                    $z = 20; 
                    
                    if ($t1 == 'Tinggi') {
                        $z = 100;
                    } elseif ($t2 == 'Tinggi') {
                        $z = 100;
                    } elseif ($t1 == 'Sedang' && $t2 == 'Sedang') {
                        $z = 100;
                    } elseif ($t1 == 'Sedang' || $t2 == 'Sedang' || $t3 == 'Tinggi') {
                        $z = 50; 
                    }

                    $kondisi_if = json_encode([
                        'G01' => $t1,
                        'G02' => $t2,
                        'G03' => $t3
                    ]);

                    $aturanData[] = [
                        'kondisi_if' => $kondisi_if,
                        'hasil_sugeno' => $z,
                        'created_at' => now()
                    ];
                }
            }
        }
        DB::table('aturan_fuzzies')->insert($aturanData);

        // ==========================================================
        // 6. SUNTIK OUTPUT SOLUSI MEDIS (5 SUB-REKOMENDASI LENGKAP DENGAN MAX)
        // ==========================================================
        if (Schema::hasTable('solusi_fuzzies')) {
            DB::table('solusi_fuzzies')->insert([
                [
                    'nama_keputusan' => 'Risiko Tinggi (Kritis)',
                    'batas_minimal'  => 75.00,
                    'batas_maksimal' => 100.00, // <--- Sudah dilengkapi
                    'warna_alert'    => 'rose', 
                    'rek_klinis'     => 'Pasien berada pada tingkat risiko gagal ginjal akut/kronis. Dibutuhkan intervensi medis segera (evaluasi Hemodialisis).',
                    'rek_mandiri'    => 'Kondisi DARURAT MEDIS. Segera kunjungi Instalasi Gawat Darurat (IGD) atau temui dokter spesialis ginjal Anda.',
                    'created_at'     => now(), 'updated_at' => now(),
                ],
                [
                    'nama_keputusan' => 'Risiko Sedang (Waspada Tinggi)',
                    'batas_minimal'  => 65.00,
                    'batas_maksimal' => 74.99, // <--- Sudah dilengkapi
                    'warna_alert'    => 'red', 
                    'rek_klinis'     => 'Kondisi fungsi ginjal mendekati batas kritis. Segera rujuk pasien ke dokter spesialis penyakit dalam (Nefrologi).',
                    'rek_mandiri'    => 'Segera konsultasikan kondisi Anda ke fasilitas kesehatan. Patuhi diet rendah kalium dan fosfor secara ketat.',
                    'created_at'     => now(), 'updated_at' => now(),
                ],
                [
                    'nama_keputusan' => 'Risiko Sedang (Pemantauan)',
                    'batas_minimal'  => 55.00,
                    'batas_maksimal' => 64.99, // <--- Sudah dilengkapi
                    'warna_alert'    => 'orange',
                    'rek_klinis'     => 'Indikasi penurunan laju filtrasi glomerulus. Pasien perlu menjadwalkan tes darah (Kreatinin & Ureum) dan urinalisis.',
                    'rek_mandiri'    => 'Batasi asupan protein hewani berlebihan, hindari obat pereda nyeri (NSAID) tanpa resep dokter, dan pantau gula darah.',
                    'created_at'     => now(), 'updated_at' => now(),
                ],
                [
                    'nama_keputusan' => 'Risiko Sedang (Gejala Awal)',
                    'batas_minimal'  => 45.00,
                    'batas_maksimal' => 54.99, // <--- Sudah dilengkapi
                    'warna_alert'    => 'yellow',
                    'rek_klinis'     => 'Terdeteksi akumulasi faktor risiko awal. Sistem merekomendasikan observasi gaya hidup dan pemeriksaan faskes tingkat pertama.',
                    'rek_mandiri'    => 'Anggap hasil ini sebagai alarm. Mulai kurangi makanan tinggi natrium/garam, hindari minuman bersoda, dan jaga tekanan darah.',
                    'created_at'     => now(), 'updated_at' => now(),
                ],
                [
                    'nama_keputusan' => 'Risiko Rendah (Aman)',
                    'batas_minimal'  => 0.00,
                    'batas_maksimal' => 44.99, // <--- Sudah dilengkapi
                    'warna_alert'    => 'emerald',
                    'rek_klinis'     => 'Hasil skrining awal menunjukkan parameter fungsi ginjal dalam batas fisiologis normal. Tidak ditemukan indikasi gangguan metabolik.',
                    'rek_mandiri'    => 'Pertahankan gaya hidup sehat, konsumsi air putih minimal 2 liter per hari, dan hindari konsumsi garam berlebih.',
                    'created_at'     => now(), 'updated_at' => now(),
                ]
            ]);
        }
    }
}