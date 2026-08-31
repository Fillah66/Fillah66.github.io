<?php

namespace App\Http\Controllers;

use App\Models\GejalaVariabel;
use App\Models\Pertanyaan;
use App\Models\AturanFuzzy; 
use App\Models\RiwayatDiagnosa; 
use App\Models\SolusiFuzzy; 
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ========================================================
    // 1. MANAJEMEN KUESIONER (PERTANYAAN GEJALA)
    // ========================================================
    
    public function kelolaKuesioner()
    {
        $gejalas = GejalaVariabel::with('pertanyaans')->get();
        return view('admin.gejala', compact('gejalas'));
    }

    public function tambahPertanyaan(Request $request)
    {
        $request->validate([
            'gejala_id' => 'required|exists:gejala_variabels,id',
            'teks_pertanyaan' => 'required|string|max:255',
            'bobot_nilai' => 'required|numeric|min:1', 
        ]);

        Pertanyaan::create([
            'gejala_id' => $request->gejala_id,
            'teks_pertanyaan' => $request->teks_pertanyaan,
            'bobot_nilai' => $request->bobot_nilai, 
        ]);

        return redirect()->back()->with('success', 'Pertanyaan baru berhasil ditambahkan!');
    }

    public function updatePertanyaan(Request $request, $id)
    {
        $request->validate([
            'teks_pertanyaan' => 'required|string|max:255',
            'bobot_nilai' => 'required|numeric|min:1', 
        ]);

        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->update([
            'teks_pertanyaan' => $request->teks_pertanyaan,
            'bobot_nilai' => $request->bobot_nilai, 
        ]);

        return redirect()->back()->with('success', 'Pertanyaan berhasil diperbarui!');
    }

    public function updateMassalKuesioner(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|array',
            'pertanyaan.*.teks_pertanyaan' => 'required|string|max:255',
            'pertanyaan.*.bobot_nilai' => 'required|numeric|min:1',
        ]);

        foreach ($request->pertanyaan as $id => $data) {
            Pertanyaan::where('id', $id)->update([
                'teks_pertanyaan' => $data['teks_pertanyaan'],
                'bobot_nilai'     => $data['bobot_nilai'],
            ]);
        }

        return redirect()->back()->with('success', 'Semua perubahan pertanyaan & bobot berhasil disimpan sekaligus!');
    }

    public function hapusPertanyaan($id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->delete();

        return redirect()->back()->with('success', 'Pertanyaan berhasil dihapus secara permanen.');
    }

    // ========================================================
    // 2. MANAJEMEN ATURAN FUZZY (RULE BASE) - ANTI DUPLIKAT
    // ========================================================

    public function aturanIndex()
    {
        $aturans = AturanFuzzy::all();
        $kriterias = GejalaVariabel::all(); 
        return view('admin.aturan', compact('aturans', 'kriterias'));
    }

    public function aturanStore(Request $request)
    {
        $request->validate([
            'kondisi' => 'required|array',
            'hasil_sugeno' => 'required|numeric'
        ]);

        $kondisiInput = $request->kondisi;
        ksort($kondisiInput); 

        $semuaAturan = AturanFuzzy::all();
        foreach ($semuaAturan as $aturan) {
            $kondisiDB = is_string($aturan->kondisi_if) ? json_decode($aturan->kondisi_if, true) : $aturan->kondisi_if;
            
            if (is_array($kondisiDB)) {
                ksort($kondisiDB); 
                
                if ($kondisiDB === $kondisiInput) {
                    return redirect()->back()->with('error', 'GAGAL! Kombinasi aturan tersebut sudah ada (Lihat Rule #'.$aturan->id.'). Sistem menolak aturan ganda agar perhitungan Fuzzy tidak error.');
                }
            }
        }

        AturanFuzzy::create([
            'kondisi_if' => json_encode($kondisiInput),
            'hasil_sugeno' => $request->hasil_sugeno,
        ]);

        return redirect()->back()->with('success', 'Aturan Fuzzy baru berhasil ditambahkan!');
    }

    public function aturanUpdate(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'required|array',
            'hasil_sugeno' => 'required|numeric'
        ]);

        $aturanTarget = AturanFuzzy::findOrFail($id);
        $kondisiInput = $request->kondisi;
        ksort($kondisiInput); 

        $semuaAturan = AturanFuzzy::where('id', '!=', $id)->get();
        foreach ($semuaAturan as $aturan) {
            $kondisiDB = is_string($aturan->kondisi_if) ? json_decode($aturan->kondisi_if, true) : $aturan->kondisi_if;
            
            if (is_array($kondisiDB)) {
                ksort($kondisiDB);
                
                if ($kondisiDB === $kondisiInput) {
                    return redirect()->back()->with('error', 'GAGAL UPDATE! Kombinasi aturan yang Anda ubah bentrok / duplikat dengan Rule #'.$aturan->id.'.');
                }
            }
        }

        $aturanTarget->update([
            'kondisi_if' => json_encode($kondisiInput),
            'hasil_sugeno' => $request->hasil_sugeno
        ]);

        return redirect()->route('admin.aturan.index')->with('success', 'Kondisi dan Keputusan Aturan berhasil diperbarui!');
    }

    public function aturanDestroy($id)
    {
        $aturan = AturanFuzzy::findOrFail($id);
        $aturan->delete();

        return redirect()->back()->with('success', 'Aturan berhasil dihapus!');
    }

    // ========================================================
    // 3. MANAJEMEN RIWAYAT PASIEN (REKAM MEDIS)
    // ========================================================
    
    public function riwayatPasien()
    {
        // PERBAIKAN: Memanggil Helper Sentral dari Model untuk Auto-Cleanup
        RiwayatDiagnosa::bersihkanKadaluarsa();
        
        $riwayats = RiwayatDiagnosa::latest()->paginate(15);
        return view('admin.riwayat', compact('riwayats'));
    }

    public function detailPerhitungan($id)
    {
        $riwayat = RiwayatDiagnosa::findOrFail($id);
        $skorMentah = $riwayat->skor_mentah;

        if (!$skorMentah) {
            return redirect()->back()->with('error', 'Data riwayat lama ini tidak memiliki rekam jejak perhitungan detail.');
        }

        $fuzzyController = new FuzzyController();
        $fuzzifikasi = $fuzzyController->prosesFuzzifikasi($skorMentah);
        $gejalas = GejalaVariabel::all();

        return view('admin.detail-perhitungan', compact('riwayat', 'skorMentah', 'fuzzifikasi', 'gejalas'));
    }

    public function hapusRiwayat($id)
    {
        $riwayat = RiwayatDiagnosa::findOrFail($id);
        $riwayat->delete();

        return redirect()->route('admin.riwayat.index')->with('success', 'Riwayat rekam medis pasien berhasil dihapus!');
    }
    
    public function hapusSemuaRiwayat()
    {
        RiwayatDiagnosa::truncate();
        return redirect()->route('admin.riwayat.index')->with('success', 'Seluruh riwayat berhasil dikosongkan!');
    }

    // ==========================================
    // 4. MANAJEMEN OUTPUT / SOLUSI FUZZY
    // ==========================================
    
    public function solusiIndex()
    {
        $solusis = SolusiFuzzy::orderBy('batas_minimal', 'desc')->get();
        return view('admin.solusi', compact('solusis'));
    }

    public function solusiStore(Request $request)
    {
        $request->validate([
            'nama_keputusan' => 'required',
            'batas_minimal'  => 'required|numeric|min:0',
            'batas_maksimal' => 'required|numeric|gt:batas_minimal|max:100', 
            'warna_alert'    => 'required',
            'rek_klinis'     => 'required',
            'rek_mandiri'    => 'required',
        ], [
            'batas_maksimal.gt' => 'Nilai Maksimal harus lebih besar dari Nilai Minimal!'
        ]);

        SolusiFuzzy::create($request->all());
        return redirect()->back()->with('success', 'Output/Solusi baru berhasil ditambahkan!');
    }

    public function solusiUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_keputusan' => 'required',
            'batas_minimal'  => 'required|numeric|min:0',
            'batas_maksimal' => 'required|numeric|gt:batas_minimal|max:100',
            'warna_alert'    => 'required',
            'rek_klinis'     => 'required',
            'rek_mandiri'    => 'required',
        ]);

        $solusi = \App\Models\SolusiFuzzy::findOrFail($id);
        $solusi->update($request->all());
        return redirect()->back()->with('success', 'Output/Solusi berhasil diperbarui!');
    }

    public function solusiDestroy($id)
    {
        $solusi = SolusiFuzzy::findOrFail($id);
        $solusi->delete();
        return redirect()->back()->with('success', 'Output/Solusi berhasil dihapus!');
    }
}