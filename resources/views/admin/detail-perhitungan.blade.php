<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl md:text-2xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-3 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                    <i class="fa-solid fa-file-waveform text-base md:text-lg"></i>
                </div>
                {{ __('Dokumen Rekam Medis Detail') }}
            </h2>
            <a href="{{ route('admin.riwayat.index') }}" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold px-4 py-2 rounded-xl transition shadow-sm flex items-center gap-2 text-sm">
                <i class="fa-solid fa-arrow-left"></i> <span class="hidden sm:inline">Kembali</span>
            </a>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .dashboard-bg {
            background-color: #f1f5f9;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    @php
        $gejalas = $gejalas ?? \App\Models\GejalaVariabel::with('pertanyaans')->get();
        $skorMentah = is_string($riwayat->skor_mentah) ? json_decode($riwayat->skor_mentah, true) : ($riwayat->skor_mentah ?? []);
        $fuzzifikasi = $fuzzifikasi ?? []; 
        $riwayatJawaban = is_string($riwayat->jawaban_detail) ? json_decode($riwayat->jawaban_detail, true) : ($riwayat->jawaban_detail ?? []);
    @endphp

    <div class="py-8 md:py-12 dashboard-bg min-h-screen font-jakarta overflow-x-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 md:space-y-8">
            
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-blue-500 border-x border-b border-slate-100 flex flex-col md:flex-row gap-6 md:gap-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>

                <div class="w-full md:w-1/2 space-y-4 relative z-10">
                    <h3 class="text-base font-black text-black-100 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-id-card-clip text-blue-500"></i> Identitas Subjek
                    </h3>
                    
                    <div class="bg-blue-50/80 border border-blue-100 p-4 rounded-xl flex items-center gap-4 shadow-sm">
                        <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center text-xl shrink-0 shadow-md">
                            <i class="fa-solid fa-user-injured"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-blue-500 uppercase tracking-wider mb-0.5">Nama / Inisial</p>
                            <p class="font-black text-lg text-blue-950">{{ $riwayat->nama_anonim }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-100 border border-blue-50 p-4 rounded-xl shadow-inner">
                            <p class="text-[10px] font-bold text-black-100 uppercase tracking-wider mb-0.5">Usia Biologis</p>
                            <p class="font-black text-base text-black-100">{{ $riwayat->usia }} <span class="text-xs font-medium text-black-100">Tahun</span></p>
                        </div>
                        <div class="bg-blue-100 border border-blue-50 p-4 rounded-xl shadow-inner">
                            <p class="text-[10px] font-bold text-black-100 uppercase tracking-wider mb-0.5">No. Dokumen</p>
                            <p class="font-mono font-black text-base text-black-100">#RM-{{ str_pad($riwayat->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-blue-100 border border-blue-100 p-3 rounded-xl flex justify-between items-center shadow-inner">
                        <span class="text-xs font-bold text-black-100"><i class="fa-regular fa-clock mr-1"></i> Waktu Skrining:</span>
                        <span class="text-xs font-black text-black-100">{{ $riwayat->created_at->format('d F Y, H:i') }} WIB</span>
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex flex-col justify-center relative z-10">
                    @php
                        $alertColor = 'red';
                        $iconStatus = 'fa-microscope';
                        if($riwayat->status_risiko == 'Risiko Tinggi') { $alertColor = 'rose'; $iconStatus = 'fa-triangle-exclamation'; }
                        elseif($riwayat->status_risiko == 'Risiko Sedang') { $alertColor = 'amber'; $iconStatus = 'fa-circle-exclamation'; }
                        elseif($riwayat->status_risiko == 'Risiko Rendah') { $alertColor = 'emerald'; $iconStatus = 'fa-shield-heart'; }
                    @endphp

                    <div class="bg-{{ $alertColor }}-50 border-2 border-{{ $alertColor }}-200 p-6 rounded-[2rem] text-center shadow-sm h-full flex flex-col justify-center items-center relative overflow-hidden">
                        <i class="fa-solid {{ $iconStatus }} absolute -right-6 -bottom-6 text-9xl text-{{ $alertColor }}-500 opacity-5 transform -rotate-12"></i>
                        
                        <div class="bg-white text-{{ $alertColor }}-500 w-16 h-16 rounded-full flex items-center justify-center text-3xl shadow-md border border-{{ $alertColor }}-100 mb-4 relative z-10">
                            <i class="fa-solid {{ $iconStatus }}"></i>
                        </div>
                        <h4 class="text-xs font-bold text-{{ $alertColor }}-600 uppercase tracking-widest mb-1 relative z-10">Tingkat Risiko (Sugeno)</h4>
                        <h2 class="text-3xl font-black text-{{ $alertColor }}-700 uppercase tracking-wide mb-3 relative z-10">{{ $riwayat->status_risiko ?? 'BELUM DIATUR' }}</h2>
                        
                        <div class="inline-flex items-center gap-2 bg-white px-5 py-2 rounded-full border border-{{ $alertColor }}-200 shadow-sm relative z-10">
                            <span class="text-xs font-bold text-slate-500">Skor Akhir (WA):</span>
                            <span class="text-lg font-black text-{{ $alertColor }}-600">{{ $riwayat->hasil_defuzzifikasi ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-amber-500 border-x border-b border-slate-100 overflow-hidden relative">
                <div class="p-6 md:p-8 border-b border-slate-100 bg-amber-50/30">
                    <h3 class="font-black text-lg md:text-xl text-amber-900 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center text-sm shadow-sm">
                            <i class="fa-solid fa-head-side-cough"></i>
                        </div>
                        Ringkasan Keluhan Klinis Pasien
                    </h3>
                    <p class="text-sm text-amber-700/70 mt-1 ml-10">Rekaman historis dari gejala-gejala yang diindikasikan (dijawab YA) oleh pasien saat pengisian form skrining.</p>
                </div>
                
                <div class="p-6 md:p-8 bg-white">
                    @if(!empty($riwayatJawaban) && count($riwayatJawaban) > 0)
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($riwayatJawaban as $keluhan)
                                <li class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition">
                                    <i class="fa-solid fa-circle-check text-amber-500 mt-1"></i>
                                    <span class="text-sm font-medium text-slate-700">{{ $keluhan }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl flex items-center gap-3 text-emerald-700">
                            <i class="fa-solid fa-check-circle text-2xl"></i>
                            <div>
                                <p class="font-bold">Tidak Ada Keluhan Signifikan</p>
                                <p class="text-xs">Pasien tidak mengindikasikan keluhan klinis (Semua kuesioner dijawab TIDAK).</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @php
                $solusi = \App\Models\SolusiFuzzy::where('nama_keputusan', $riwayat->status_risiko)->first();
                $rek_klinis = $solusi ? $solusi->rek_klinis : 'Belum ada rekomendasi klinis yang diatur untuk status ini.';
                $rek_mandiri = $solusi ? $solusi->rek_mandiri : 'Belum ada rekomendasi mandiri yang diatur untuk status ini.';
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mt-4">
                <div class="bg-blue-50 border-2 border-blue-200 p-6 md:p-8 rounded-3xl shadow-sm print-break-inside-avoid print-exact-color">
                    <h3 class="text-sm md:text-base font-black text-blue-900 uppercase tracking-widest mb-4 flex items-center gap-3 border-b-2 border-blue-200 pb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-lg shadow-md"><i class="fa-solid fa-user-doctor"></i></div>
                        Intervensi Medis
                    </h3>
                    <p class="text-base md:text-lg font-bold text-blue-950 leading-relaxed text-justify print-text-black">
                        {{ $rek_klinis }}
                    </p>
                </div>

                <div class="bg-emerald-50 border-2 border-emerald-200 p-6 md:p-8 rounded-3xl shadow-sm print-break-inside-avoid print-exact-color">
                    <h3 class="text-sm md:text-base font-black text-emerald-900 uppercase tracking-widest mb-4 flex items-center gap-3 border-b-2 border-emerald-200 pb-4">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-md"><i class="fa-solid fa-house-medical"></i></div>
                        Perawatan Mandiri
                    </h3>
                    <p class="text-base md:text-lg font-bold text-emerald-950 leading-relaxed text-justify print-text-black">
                        {{ $rek_mandiri }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-emerald-500 border-x border-b border-slate-100 overflow-hidden relative">
                <div class="p-6 md:p-8 border-b border-slate-100 bg-emerald-50/30">
                    <h3 class="font-black text-lg md:text-xl text-emerald-900 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-emerald-500"></i> Detail Kalkulasi Parameter
                    </h3>
                    <p class="text-sm text-emerald-700/70 mt-1">Rincian perhitungan poin bobot dari setiap parameter evaluasi berdasarkan jawaban pasien.</p>
                </div>

                <div class="p-6 md:p-8 space-y-8 bg-white">
                    @foreach($gejalas as $kategori)
                        @php
                            $rawDataKategori = $skorMentah[$kategori->kode_gejala] ?? 0;
                            $totalPoinKategori = is_numeric($rawDataKategori) ? $rawDataKategori : 0;
                        @endphp

                        <div class="border border-slate-200 rounded-[1.5rem] overflow-hidden shadow-sm hover:shadow-md transition">
                            <div class="bg-slate-800 p-4 md:p-5 flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <span class="bg-white/20 text-white text-xs font-black px-2.5 py-1 rounded shadow-inner">{{ $kategori->kode_gejala }}</span>
                                    <h4 class="font-black text-white text-sm md:text-base">{{ $kategori->nama_gejala }}</h4>
                                </div>
                                <div class="bg-slate-900 text-slate-300 text-[10px] md:text-xs font-bold px-3 py-1.5 rounded-lg border border-slate-700">
                                    Skor Total: <span class="text-emerald-400 font-black ml-1">{{ $totalPoinKategori }}</span>
                                </div>
                            </div>

                            <div class="p-4 md:p-6 space-y-4 bg-slate-50/30">
                                @foreach($kategori->pertanyaans as $p)
                                    @php
                                        $dijawabYa = in_array($p->teks_pertanyaan, $riwayatJawaban);
                                        $jawabanPoin = $dijawabYa ? $p->bobot_nilai : 0;
                                    @endphp

                                    <div class="flex flex-col md:flex-row gap-4 justify-between items-start md:items-center p-4 rounded-xl border {{ $dijawabYa ? 'bg-emerald-50/60 border-emerald-200 shadow-sm' : 'bg-slate-50 border-slate-200 shadow-inner' }} transition">
                                        <div class="w-full md:w-3/4 flex gap-3">
                                            <div class="mt-0.5 shrink-0 text-slate-400">
                                                <i class="fa-solid fa-circle-dot text-[10px]"></i>
                                            </div>
                                            <p class="text-sm font-medium {{ $dijawabYa ? 'text-slate-800' : 'text-slate-500' }} leading-relaxed text-justify">
                                                {{ $p->teks_pertanyaan }}
                                            </p>
                                        </div>

                                        <div class="w-full md:w-auto shrink-0 flex justify-end">
                                            @if($dijawabYa)
                                                <div class="bg-emerald-100 border border-emerald-300 text-emerald-700 px-4 py-2 rounded-lg flex items-center gap-2 shadow-sm w-full md:w-auto justify-center">
                                                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                                    <div>
                                                        <span class="font-black text-sm block leading-none">YA</span>
                                                        <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-600">+{{ $jawabanPoin }} Poin</span>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="bg-slate-100 border border-slate-200 text-slate-500 px-4 py-2 rounded-lg flex items-center gap-2 shadow-inner w-full md:w-auto justify-center opacity-80">
                                                    <i class="fa-solid fa-minus text-slate-400"></i>
                                                    <div>
                                                        <span class="font-bold text-sm block leading-none">TIDAK</span>
                                                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">0 Poin</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-indigo-500 border-x border-b border-slate-100 overflow-hidden relative mb-8">
                <div class="p-6 md:p-8 border-b border-slate-100 bg-indigo-50/30">
                    <h3 class="font-black text-lg md:text-xl text-indigo-900 flex items-center gap-2">
                        <i class="fa-solid fa-microchip text-indigo-500"></i> Proses Fuzzifikasi (Derajat Keanggotaan)
                    </h3>
                    <p class="text-sm text-indigo-700/70 mt-1">Pemetaan skor input kuesioner ke dalam variabel linguistik (μ) berdasarkan batas kurva Fuzzy.</p>
                </div>

                <div class="p-6 md:p-8 bg-white">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($gejalas as $gejala)
                            @php 
                                $kode = $gejala->kode_gejala;
                                $rawDataFuzzy = $skorMentah[$kode] ?? 0;
                                $skorGejala = is_numeric($rawDataFuzzy) ? $rawDataFuzzy : 0;
                                $hasilFuzzy = $fuzzifikasi[$kode] ?? ['Rendah' => 0, 'Sedang' => 0, 'Tinggi' => 0];
                            @endphp

                            <div class="border border-indigo-100 bg-indigo-50/10 rounded-[1.5rem] shadow-sm hover:shadow-md transition overflow-hidden">
                                <div class="bg-indigo-50 border-b border-indigo-100 p-4 flex justify-between items-center">
                                    <div class="flex flex-col">
                                        <span class="bg-indigo-600 text-white text-[10px] font-black px-2 py-1 rounded w-fit mb-1">{{ $kode }}</span>
                                        <span class="font-bold text-indigo-900 text-xs truncate max-w-[120px]">{{ $gejala->nama_gejala }}</span>
                                    </div>
                                    <div class="bg-white px-3 py-1.5 rounded-xl shadow-sm border border-indigo-100 text-center shrink-0">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Skor Input</span>
                                        <span class="font-black text-indigo-600 text-lg leading-none">{{ $skorGejala }}</span>
                                    </div>
                                </div>

                                <div class="p-4 grid grid-cols-3 gap-2 bg-white h-full">
                                    @php $valRendah = $hasilFuzzy['Rendah'] ?? 0; $isRendah = $valRendah > 0; @endphp
                                    <div class="rounded-xl border flex flex-col items-center justify-center p-2 text-center transition-all duration-300 {{ $isRendah ? 'bg-emerald-50 border-emerald-300 shadow-sm' : 'bg-slate-50 border-slate-100 opacity-60' }}">
                                        <p class="text-[10px] font-black uppercase tracking-wider mb-1 {{ $isRendah ? 'text-emerald-600' : 'text-slate-400' }}">Rendah</p>
                                        <p class="font-mono font-black text-sm {{ $isRendah ? 'text-emerald-800' : 'text-slate-300' }}">μ: {{ rtrim(rtrim(number_format($valRendah, 2), '0'), '.') ?: '0' }}</p>
                                    </div>

                                    @php $valSedang = $hasilFuzzy['Sedang'] ?? 0; $isSedang = $valSedang > 0; @endphp
                                    <div class="rounded-xl border flex flex-col items-center justify-center p-2 text-center transition-all duration-300 {{ $isSedang ? 'bg-amber-50 border-amber-300 shadow-sm' : 'bg-slate-50 border-slate-100 opacity-60' }}">
                                        <p class="text-[10px] font-black uppercase tracking-wider mb-1 {{ $isSedang ? 'text-amber-600' : 'text-slate-400' }}">Sedang</p>
                                        <p class="font-mono font-black text-sm {{ $isSedang ? 'text-amber-800' : 'text-slate-300' }}">μ: {{ rtrim(rtrim(number_format($valSedang, 2), '0'), '.') ?: '0' }}</p>
                                    </div>

                                    @php $valTinggi = $hasilFuzzy['Tinggi'] ?? 0; $isTinggi = $valTinggi > 0; @endphp
                                    <div class="rounded-xl border flex flex-col items-center justify-center p-2 text-center transition-all duration-300 {{ $isTinggi ? 'bg-rose-50 border-rose-300 shadow-sm' : 'bg-slate-50 border-slate-100 opacity-60' }}">
                                        <p class="text-[10px] font-black uppercase tracking-wider mb-1 {{ $isTinggi ? 'text-rose-600' : 'text-slate-400' }}">Tinggi</p>
                                        <p class="font-mono font-black text-sm {{ $isTinggi ? 'text-rose-800' : 'text-slate-300' }}">μ: {{ rtrim(rtrim(number_format($valTinggi, 2), '0'), '.') ?: '0' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>