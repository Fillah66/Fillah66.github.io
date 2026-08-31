<?php

namespace App\Http\Controllers;

use App\Models\RiwayatDiagnosa;
use App\Models\GejalaVariabel;
use App\Models\AturanFuzzy;
use App\Models\Pertanyaan;
use App\Models\SolusiFuzzy;
use Illuminate\Http\Request;

class FuzzyController extends Controller
{
    /**
     * Menampilkan halaman kuesioner utama (Guest)
     */
    public function index()
    {
        $gejalas = GejalaVariabel::with('pertanyaans')->get();
        return view('guest.diagnosa', compact('gejalas'));
    }

    // ====================================================================
    // 1. PEMROSESAN SKRINING DAN PENYIMPANAN DATA
    // ====================================================================
    
    public function hitung(Request $request)
    {
        // 1. Validasi Input Kuesioner & Data Diri (Termasuk PIN Privasi)
        $request->validate([
            'nama'            => 'required|string|max:255',
            'usia'            => 'required|integer|min:1|max:120',
            'pin_privasi'     => 'required|numeric|digits_between:2,4', 
            'jawaban_dipilih' => 'nullable|array' 
        ]);

        $jawabanDipilih = $request->jawaban_dipilih ?? [];
        $pertanyaans = Pertanyaan::whereIn('id', $jawabanDipilih)->with('gejala')->get();

        $skorMentahTerkumpul = []; 
        $detailJawaban = []; 

        // 2. Akumulasi Skor Mentah dari Jawaban Pengguna
        foreach ($pertanyaans as $p) {
            $kodeGejala = $p->gejala->kode_gejala;
            $skorMentahTerkumpul[$kodeGejala] = ($skorMentahTerkumpul[$kodeGejala] ?? 0) + $p->bobot_nilai;
            $detailJawaban[] = $p->teks_pertanyaan; 
        }

        // 3. Normalisasi Dinamis Proporsional (Skala 0-100)
        $inputData = []; 
        $semuaGejala = GejalaVariabel::with('pertanyaans')->get();
        
        foreach ($semuaGejala as $kategori) {
            $kode = $kategori->kode_gejala;
            $skorDidapat = $skorMentahTerkumpul[$kode] ?? 0;
            
            $totalMaksimalDiDatabase = $kategori->pertanyaans->sum('bobot_nilai');
            
            if ($totalMaksimalDiDatabase > 0) {
                $inputData[$kode] = round(($skorDidapat / $totalMaksimalDiDatabase) * 100, 2);
            } else {
                $inputData[$kode] = 0;
            }
        }

        // 4. Eksekusi Mesin Algoritma Fuzzy Sugeno
        $fuzzifikasi = $this->prosesFuzzifikasi($inputData);
        $inferensi   = $this->prosesInferensi($fuzzifikasi);
        $hasilAkhir  = $this->prosesDefuzzifikasi($inferensi);
        $nilaiWA     = $hasilAkhir['nilai'];

        // 5. Penentuan Keputusan Medis berdasarkan Nilai Z (Defuzzifikasi)
        $keputusan = $this->dapatkanKeputusanMedis($nilaiWA);

        // 6. Simpan Riwayat ke Database (Termasuk PIN Privasi)
        $riwayat = RiwayatDiagnosa::create([
            'nama_anonim'         => $request->nama,
            'usia'                => $request->usia,
            'pin_privasi'         => $request->pin_privasi, 
            'skor_mentah'         => $inputData, 
            'jawaban_detail'      => $detailJawaban, 
            'hasil_defuzzifikasi' => $nilaiWA,
            'status_risiko'       => $keputusan->nama_keputusan
        ]);

        return redirect()->route('diagnosa.hasil', $riwayat->id)->with('success', 'Skrining berhasil diproses!');
    }

    /**
     * Menampilkan halaman hasil diagnosis akhir
     */
    public function hasil($id)
    {
        $riwayat = RiwayatDiagnosa::findOrFail($id);
        $keputusan = $this->dapatkanKeputusanMedis($riwayat->hasil_defuzzifikasi);

        $hasilAkhir = [
            'nilai'       => $riwayat->hasil_defuzzifikasi,
            'status'      => $keputusan->nama_keputusan,
            'rek_klinis'  => $keputusan->rek_klinis,
            'rek_mandiri' => $keputusan->rek_mandiri,
            'warna_alert' => $keputusan->warna_alert
        ];

        return view('guest.hasil', compact('hasilAkhir', 'riwayat'));
    }

    /**
     * Cetak dokumen PDF hasil skrining
     */
    public function cetakPdf($id)
    {
        $riwayat = RiwayatDiagnosa::findOrFail($id);
        $keputusan = $this->dapatkanKeputusanMedis($riwayat->hasil_defuzzifikasi);

        $hasilAkhir = [
            'nilai'       => $riwayat->hasil_defuzzifikasi,
            'status'      => $keputusan->nama_keputusan,
            'rek_klinis'  => $keputusan->rek_klinis,
            'rek_mandiri' => $keputusan->rek_mandiri,
        ];
        
        return view('guest.cetak-pdf', compact('riwayat', 'hasilAkhir'));
    }
    
    // ====================================================================
    // 2. FITUR PENCARIAN RIWAYAT DENGAN VERIFIKASI PIN
    // ====================================================================
    
    public function cariRiwayat() 
    { 
        // Pemicu Pembersihan Terpusat: Hapus otomatis data >24 jam saat halaman diakses
        RiwayatDiagnosa::bersihkanKadaluarsa();

        $daftar_riwayat = null;

        // Jika ada flash session 'keyword_pencarian' (User baru saja mengklik tombol cari)
        if (session()->has('keyword_pencarian')) {
            $keyword = session('keyword_pencarian');
            $cleanId = str_ireplace('rm-', '', trim($keyword));

            $query = RiwayatDiagnosa::where('nama_anonim', 'LIKE', '%' . $keyword . '%');

            if (is_numeric($cleanId)) {
                $query->orWhere('id', $cleanId);
            }

            // Jalankan query secara langsung pada halaman GET agar formatnya 100% Object/Collection
            $daftar_riwayat = $query->orderBy('created_at', 'DESC')->get();

            // Set pesan error/sukses secara real-time di halaman saat ini
            if ($daftar_riwayat->count() > 0) {
                session()->now('success', 'Data ditemukan. Silakan pilih riwayat Anda.');
            } else {
                session()->now('error', 'Data dengan Nama atau ID tersebut tidak ditemukan atau telah kadaluarsa (>24 jam).');
            }
        }

        return view('guest.cari-riwayat', compact('daftar_riwayat')); 
    }

    public function prosesCariRiwayat(Request $request)
    {
        // Pemicu Pembersihan Terpusat: Hapus otomatis data >24 jam sebelum pencarian/verifikasi dieksekusi
        RiwayatDiagnosa::bersihkanKadaluarsa();

        // SKENARIO 1: PENGGUNA MENGIRIMKAN VERIFIKASI PIN DARI POP-UP MODAL
        if ($request->has('riwayat_id') && $request->has('pin_privasi')) {
            $request->validate([
                'riwayat_id'  => 'required',
                'pin_privasi' => 'required',
            ]);

            $riwayat = RiwayatDiagnosa::find($request->riwayat_id);

            // Jika data sudah kadaluarsa & terhapus saat hendak dibuka
            if (!$riwayat) {
                return redirect()->route('diagnosa.cariRiwayat')
                    ->with('error', 'Dokumen medis ini telah kadaluarsa (>24 jam) dan dihapus otomatis demi privasi.');
            }

            // Verifikasi PIN
            if ((string)trim($riwayat->pin_privasi) === (string)trim($request->pin_privasi)) {
                return redirect()->route('diagnosa.hasil', $riwayat->id);
            } else {
                return redirect()->back()->with('error', 'PIN Privasi yang Anda masukkan SALAH. Akses ditolak!');
            }
        }

        // SKENARIO 2: PENCARIAN CERDAS BERDASARKAN NAMA ATAU ID RM
        $request->validate([
            'keyword_pencarian' => 'required|string|min:1', 
        ]);

        // PRG SEJATI: Jangan simpan data hasilnya, cukup simpan "Kata Kuncinya" saja
        return redirect()->back()->with('keyword_pencarian', $request->keyword_pencarian);
    }

    // ====================================================================
    // 3. LOGIKA MATEMATIKA FUZZY SUGENO (CORE ENGINE)
    // ====================================================================

    /**
     * Tahap 1: Fuzzifikasi (Mengubah nilai tegas/crisp menjadi himpunan fuzzy)
     * Kurva yang digunakan: Bahu Kiri (Rendah), Segitiga (Sedang), Bahu Kanan (Tinggi)
     */
    public function prosesFuzzifikasi($inputData)
    {
        $derajatKeanggotaan = [];
        $semuaGejala = GejalaVariabel::all();

        foreach ($semuaGejala as $gejala) {
            $kode = $gejala->kode_gejala;
            $x = (float) ($inputData[$kode] ?? 0); 
            
            $rendah = 0; $sedang = 0; $tinggi = 0;

            // Kurva Bahu Kiri (Rendah) - Rentang 0 s/d 50
            if ($x <= 0) { $rendah = 1; }
            elseif ($x > 0 && $x < 50) { $rendah = (50 - $x) / 50; }

            // Kurva Segitiga (Sedang) - Rentang 0, 50, 100
            if ($x > 0 && $x <= 50) { $sedang = $x / 50; }
            elseif ($x > 50 && $x < 100) { $sedang = (100 - $x) / 50; }
            elseif ($x == 50) { $sedang = 1; }

            // Kurva Bahu Kanan (Tinggi) - Rentang 50 s/d 100
            if ($x > 50 && $x < 100) { $tinggi = ($x - 50) / 50; }
            elseif ($x >= 100) { $tinggi = 1; }

            $derajatKeanggotaan[$kode] = [
                'Rendah' => round($rendah, 4),
                'Sedang' => round($sedang, 4),
                'Tinggi' => round($tinggi, 4)
            ];
        }

        return $derajatKeanggotaan;
    }

    /**
     * Tahap 2: Inferensi (Mengevaluasi aturan pakar / Rule Base)
     * Menggunakan operasi MIN untuk operator AND
     */
    public function prosesInferensi($fuzzifikasi)
    {
        $alphaPredikat = [];
        $aturanFuzzy = AturanFuzzy::all();

        foreach ($aturanFuzzy as $aturan) {
            $kondisi = is_string($aturan->kondisi_if) ? json_decode($aturan->kondisi_if, true) : $aturan->kondisi_if;
            $nilaiKondisi = [];

            if (is_array($kondisi)) {
                foreach ($kondisi as $kodeGejala => $kategori) {
                    $nilaiKondisi[] = $fuzzifikasi[$kodeGejala][$kategori] ?? 0;
                }
            }

            if (!empty($nilaiKondisi)) {
                // Operasi AND (Ambil nilai minimum dari kondisi/premis)
                $alpha = min($nilaiKondisi);
                
                // Hanya simpan rule yang memiliki pengaruh (alpha > 0)
                if ($alpha > 0) {
                    $alphaPredikat[] = [
                        'alpha'   => $alpha, 
                        'nilai_z' => $aturan->hasil_sugeno
                    ];
                }
            }
        }
        return $alphaPredikat;
    }

    /**
     * Tahap 3: Defuzzifikasi (Menghitung nilai Weighted Average)
     * Mengubah himpunan fuzzy kembali menjadi nilai tunggal (crisp output)
     */
    public function prosesDefuzzifikasi($alphaPredikat)
    {
        $pembilang = 0; 
        $penyebut  = 0;

        // Rumus Sugeno WA (Weighted Average) = Σ(Alpha * Z) / Σ(Alpha)
        foreach ($alphaPredikat as $rule) {
            $pembilang += ($rule['alpha'] * $rule['nilai_z']);
            $penyebut  += $rule['alpha'];
        }

        // Cegah pembagian dengan nol (Division by Zero)
        if ($penyebut == 0) { 
            return ['nilai' => 0]; 
        }
        
        return ['nilai' => round($pembilang / $penyebut, 2)];
    }

    /**
     * Fungsi Helper: Mencocokkan nilai akhir dengan kategori Solusi/Output
     */
    private function dapatkanKeputusanMedis($nilaiWA)
    {
        $solusi = SolusiFuzzy::where('batas_minimal', '<=', $nilaiWA)
                    ->where('batas_maksimal', '>=', $nilaiWA)
                    ->first();

        // Fallback jika tidak ada data solusi yang cocok di database
        if (!$solusi) {
            return (object) [
                'nama_keputusan' => 'Tidak Terdefinisi', 
                'warna_alert'    => 'slate', 
                'rek_klinis'     => 'Nilai di luar jangkauan admin.', 
                'rek_mandiri'    => '-'
            ];
        }
        
        return $solusi;
    }
}