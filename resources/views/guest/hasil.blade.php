<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Hasil Evaluasi Medis - {{ $riwayat->nama_anonim }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-blob { background-image: radial-gradient(circle at 15% 50%, rgba(37, 99, 235, 0.05), transparent 25%), radial-gradient(circle at 85% 30%, rgba(16, 185, 129, 0.05), transparent 25%); }
        .text-gradient { background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        @media print {
            @page { margin: 1cm; size: A4 portrait; }
            body { background: white !important; padding: 0 !important; margin: 0 !important; }
            .print-hidden { display: none !important; }
            .print-shadow-none { box-shadow: none !important; }
            .print-border { border: 1px solid #e2e8f0 !important; }
            .print-exact-color { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .print-break-inside-avoid { break-inside: avoid; }
            .print-text-black { color: #1e293b !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased bg-blob min-h-screen flex flex-col relative print:bg-white pb-24 md:pb-12">

    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-blue-500 rounded-full blur-[100px] opacity-10 pointer-events-none z-0 print-hidden"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-emerald-500 rounded-full blur-[100px] opacity-10 pointer-events-none z-0 print-hidden"></div>

    <nav class="w-full z-40 top-0 bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm fixed print-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="{{ url('/') }}" class="flex items-center gap-2 md:gap-3 group">
                    <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md transform group-hover:scale-105 transition">
                        <i class="fa-solid fa-notes-medical text-lg md:text-xl"></i>
                    </div>
                    <span class="font-extrabold text-xl md:text-2xl tracking-tight text-slate-900">Check<span class="text-blue-600">Ginjal</span></span>
                </a>
                <a href="{{ route('diagnosa.cariRiwayat') }}" class="text-xs md:text-sm font-bold text-slate-500 hover:text-blue-600 transition flex items-center gap-1 md:gap-2 bg-slate-100 hover:bg-blue-50 px-3 py-1.5 md:px-4 md:py-2 rounded-full">
                    <i class="fa-solid fa-magnifying-glass"></i> <span class="hidden sm:inline">Cek Riwayat Lain</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex flex-col items-center pt-24 pb-12 px-4 md:px-6 relative z-10 print:pt-0 print:px-0">
        
        <div class="max-w-4xl w-full mb-6 print-hidden" data-aos="fade-down" data-aos-duration="600">
            <div class="bg-emerald-100 border border-emerald-200 p-4 md:p-5 rounded-2xl flex items-start gap-3 md:gap-4 shadow-sm relative overflow-hidden">
                <div class="bg-amber-100 text-amber-600 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-thumbtack text-sm md:text-base"></i>
                </div>
                <div class="flex items-center gap-2 mt-1">
    <p class="text-[11px] md:text-xs text-black-100 leading-relaxed">Catat atau ingat Nomor ID Anda:</p>
    <span id="idRekamMedis" class="font-mono font-black text-amber-900 bg-amber-200 px-2 py-0.5 rounded text-sm tracking-wider">#RM-{{ str_pad($riwayat->id, 5, '0', STR_PAD_LEFT) }}</span>
    
    <button onclick="copyID()" class="text-amber-700 hover:text-amber-900 bg-amber-200 hover:bg-amber-300 px-2 py-1 rounded text-xs font-bold transition duration-200" title="Salin ID">
        <i class="fa-regular fa-copy"></i> Salin
    </button>
</div>

<script>
    function copyID() {
        var idText = document.getElementById("idRekamMedis").innerText;
        navigator.clipboard.writeText(idText).then(function() {
            alert("ID Rekam Medis (" + idText + ") berhasil disalin!");
        });
    }
</script>
            </div>
        </div>

        <div class="w-full max-w-4xl bg-white rounded-[2rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden print-shadow-none print-border print:rounded-none relative" data-aos="zoom-in" data-aos-duration="800">
            
            <div class="absolute inset-0 flex items-center justify-center opacity-[0.02] pointer-events-none select-none z-0">
                <i class="fa-solid fa-staff-snake text-[15rem] md:text-[25rem]"></i>
            </div>

            <div class="bg-gradient-to-r from-blue-700 to-slate-800 p-6 md:p-10 text-white flex flex-col md:flex-row justify-between items-start md:items-center relative z-10 print-exact-color">
                <div class="flex items-center gap-4 mb-5 md:mb-0">
                    <div class="bg-white p-3 md:p-4 rounded-2xl text-blue-700 shadow-md">
                        <i class="fa-solid fa-file-waveform text-3xl md:text-4xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-3xl font-black uppercase tracking-widest text-white">Laporan Evaluasi Medis</h1>
                        <p class="text-xs md:text-sm text-blue-200 font-medium tracking-wide mt-1">Evaluasi Awal Risiko Ginjal</p>
                    </div>
                </div>
                
                <div class="w-full md:w-auto text-left md:text-right bg-black/20 px-4 md:px-5 py-3 rounded-xl border border-white/10 backdrop-blur-sm">
                    <p class="text-[10px] md:text-xs font-bold uppercase text-blue-200 mb-1">No. Dokumen / RM</p>
                    <p class="text-sm md:text-base font-mono font-black text-white tracking-wider">DOC-{{ date('ymd') }}-{{ str_pad($riwayat->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-[9px] md:text-[10px] text-blue-300 mt-1"><i class="fa-regular fa-calendar-check mr-1"></i> {{ $riwayat->created_at->format('d F Y - H:i') }} WIB</p>
                </div>
            </div>

            <div class="p-6 md:p-10 relative z-10 bg-white/80 backdrop-blur-sm print-exact-color print:p-6">
                
                <div class="mb-8 md:mb-10">
                    <h2 class="text-xs md:text-sm font-black text-black-100 uppercase tracking-widest mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-id-card-clip"></i> Identitas Subjek
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5 bg-slate-100 p-5 md:p-6 rounded-2xl border border-slate-200 shadow-inner print-exact-color">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-200 text-blue-700 flex items-center justify-center shrink-0 shadow-sm border border-blue-300">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-black-100 font-bold uppercase mb-0.5">Nama</p>
                                <p class="font-black text-sm md:text-base text-slate-800 print-text-black">{{ $riwayat->nama_anonim }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 shadow-sm border border-emerald-300">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-black-100 font-bold uppercase mb-0.5">Usia</p>
                                <p class="font-black text-sm md:text-base text-slate-800 print-text-black">{{ $riwayat->usia }} Tahun</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-200 text-indigo-700 flex items-center justify-center shrink-0 shadow-sm border border-indigo-300">
                                <i class="fa-solid fa-hashtag"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-black-100 font-bold uppercase mb-0.5">No. Rekam Medis</p>
                                <p class="font-mono font-black text-sm md:text-base text-indigo-800 print-text-black">#RM-{{ str_pad($riwayat->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-teal-200 text-teal-700 flex items-center justify-center shrink-0 shadow-sm border border-teal-300">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-black-100 font-bold uppercase mb-0.5">Status Enkripsi</p>
                                <p class="font-bold text-xs md:text-sm text-teal-700 print-text-black">Terjaga (Anonim)</p>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $bg_color = 'bg-emerald-50'; 
                    $text_color = 'text-emerald-700'; 
                    $border_color = 'border-emerald-200'; 
                    $icon = 'fa-shield-heart'; 
                    $bar_color = 'bg-emerald-500';
                    $icon_bg = 'bg-emerald-100 text-emerald-600';
                    
                    if($hasilAkhir['warna_alert'] == 'rose') {
                        $bg_color = 'bg-rose-50'; $text_color = 'text-rose-700'; $border_color = 'border-rose-200'; $icon = 'fa-triangle-exclamation'; $bar_color = 'bg-rose-600'; $icon_bg = 'bg-rose-100 text-rose-600';
                    } elseif($hasilAkhir['warna_alert'] == 'red') {
                        $bg_color = 'bg-red-50'; $text_color = 'text-red-700'; $border_color = 'border-red-200'; $icon = 'fa-circle-exclamation'; $bar_color = 'bg-red-500'; $icon_bg = 'bg-red-100 text-red-600';
                    } elseif($hasilAkhir['warna_alert'] == 'orange') {
                        $bg_color = 'bg-orange-50'; $text_color = 'text-orange-700'; $border_color = 'border-orange-200'; $icon = 'fa-bell'; $bar_color = 'bg-orange-500'; $icon_bg = 'bg-orange-100 text-orange-600';
                    } elseif($hasilAkhir['warna_alert'] == 'yellow') {
                        $bg_color = 'bg-amber-50'; $text_color = 'text-amber-700'; $border_color = 'border-amber-200'; $icon = 'fa-exclamation'; $bar_color = 'bg-amber-500'; $icon_bg = 'bg-amber-100 text-amber-600';
                    }
                @endphp

                <div class="mb-8 md:mb-10 text-center p-6 md:p-10 rounded-[2rem] border-2 {{ $bg_color }} {{ $border_color }} shadow-sm relative overflow-hidden print-exact-color print-break-inside-avoid">
                    <i class="fa-solid {{ $icon }} absolute -right-4 -bottom-4 text-9xl opacity-5 transform -rotate-12"></i>

                    <div class="inline-flex items-center justify-center w-14 h-14 md:w-16 md:h-16 rounded-full {{ $icon_bg }} shadow-sm border border-white/50 text-xl md:text-2xl mb-4 relative z-10">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>
                    
                    <h3 class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-black-100 mb-1 md:mb-2 relative z-10">Kesimpulan Tingkat Risiko Gejala</h3>
                    <h2 class="text-2xl md:text-4xl font-black {{ $text_color }} uppercase tracking-wide mb-4 relative z-10 print-text-black">
                        {{ $hasilAkhir['status'] }}
                    </h2>
                    
                    <div class="max-w-md mx-auto relative z-10 mt-6 bg-white p-4 md:p-5 rounded-2xl border {{ $border_color }} shadow-sm">
                        <p class="text-[10px] md:text-xs font-bold text-black-100 mb-2 uppercase tracking-wider">Skor Probabilitas Gejala: <span class="{{ $text_color }} font-black text-sm">{{ $hasilAkhir['nilai'] }} / 100</span></p>
                        
                        <div class="w-full bg-slate-100 rounded-full h-3 md:h-4 relative overflow-hidden flex border border-slate-200">
                            <div class="bg-emerald-400/80 h-full w-[45%]"></div>
                            <div class="bg-amber-400/80 h-full w-[30%]"></div>
                            <div class="bg-rose-500/80 h-full w-[25%]"></div>
                            
                            <div class="absolute top-0 h-full w-1.5 md:w-2 {{ $bar_color }} shadow-md border border-white rounded-full z-10 transition-all duration-1000 ease-out" style="left: calc({{ $hasilAkhir['nilai'] }}% - 4px);"></div>
                        </div>
                        
                        <div class="flex justify-between text-[9px] md:text-[10px] font-bold text-black-10 mt-2 px-1">
                            <span>0 (Aman)</span>
                            <span>45 (Waspada)</span>
                            <span>75 (Bahaya)</span>
                        </div>
                    </div>
                </div>

                @php
                    $riwayatJawaban = is_string($riwayat->jawaban_detail) ? json_decode($riwayat->jawaban_detail, true) : ($riwayat->jawaban_detail ?? []);
                @endphp
                <div class="mb-8 md:mb-10 print-break-inside-avoid">
                    <h2 class="text-xs md:text-sm font-black text-black-100 uppercase tracking-widest mb-4 border-b border-slate-100 pb-2 flex items-center gap-2">
                        <i class="fa-solid fa-head-side-cough"></i> Gejala Klinis yang Dirasakan (Dijawab "YA")
                    </h2>
                    
                    <div class="bg-emerald-50/50 p-4 md:p-6 rounded-2xl border border-emerald-100 print-exact-color">
                        @if(!empty($riwayatJawaban) && count($riwayatJawaban) > 0)
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($riwayatJawaban as $keluhan)
                                    <li class="flex items-start gap-3 p-3 rounded-xl bg-white border border-emerald-200 shadow-sm print-border">
                                        <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
                                        <span class="text-sm font-medium text-slate-700 print-text-black">{{ $keluhan }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="flex items-center justify-center gap-3 text-emerald-600 bg-emerald-50 p-4 rounded-xl border border-emerald-100 shadow-sm print-border">
                                <i class="fa-solid fa-shield-check text-xl"></i>
                                <p class="text-sm font-bold print-text-black">Tidak ada indikasi keluhan klinis yang signifikan.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mb-8 mt-4">
                    <div class="bg-blue-50 border-2 border-blue-200 p-6 md:p-8 rounded-3xl shadow-sm print-break-inside-avoid print-exact-color">
                        <h3 class="text-sm md:text-base font-black text-blue-900 uppercase tracking-widest mb-4 flex items-center gap-3 border-b-2 border-blue-200 pb-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-lg shadow-md"><i class="fa-solid fa-user-doctor"></i></div>
                            Tindakan Medis Lanjutan
                        </h3>
                        <p class="text-base md:text-lg font-bold text-blue-950 leading-relaxed text-justify print-text-black">
                            {{ $hasilAkhir['rek_klinis'] }}
                        </p>
                    </div>

                    <div class="bg-emerald-50 border-2 border-emerald-200 p-6 md:p-8 rounded-3xl shadow-sm print-break-inside-avoid print-exact-color">
                        <h3 class="text-sm md:text-base font-black text-emerald-900 uppercase tracking-widest mb-4 flex items-center gap-3 border-b-2 border-emerald-200 pb-4">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-md"><i class="fa-solid fa-house-medical"></i></div>
                            Perawatan Mandiri
                        </h3>
                        <p class="text-base md:text-lg font-bold text-emerald-950 leading-relaxed text-justify print-text-black">
                            {{ $hasilAkhir['rek_mandiri'] }}
                        </p>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t-2 border-dashed border-slate-200 print-break-inside-avoid">
                    <div class="inline-flex items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-100 print-exact-color w-full sm:w-auto">
                        <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center text-slate-400 border border-slate-200 shrink-0">
                            <i class="fa-solid fa-qrcode text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-[9px] md:text-[10px] font-bold text-slate-500 uppercase">Verifikasi Sistem Evaluasi</p>
                            <p class="text-[10px] md:text-xs font-mono font-bold text-slate-700 tracking-tight">AUTH-{{ substr(md5($riwayat->id . $riwayat->created_at), 0, 12) }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 print-break-inside-avoid">
                    <p class="text-[9px] md:text-[10px] text-black-100 leading-relaxed text-justify md:text-left italic print-text-black">
                        <strong>*Pernyataan Medis Legal (Disclaimer):</strong> Dokumen ini dicetak melalui komputasi algoritma sistem pakar murni sebagai instrumen peringatan dini (Skrining Kesehatan Dasar), dan <strong>BUKAN merupakan hasil diagnosis medis yang sah secara hukum</strong>. Dokumen ini tidak divalidasi secara langsung oleh dokter. Keputusan medis akhir dan pemberian resep obat hanya dapat dikeluarkan oleh Dokter Spesialis melalui uji laboratorium fisik dan konsultasi di Fasilitas Pelayanan Kesehatan.
                    </p>
                </div>

            </div>
        </div>

        <div class="w-full max-w-4xl mt-6 md:mt-10 flex flex-col sm:flex-row justify-center items-center gap-3 md:gap-4 print-hidden px-4 md:px-0 relative z-20">
            <button onclick="window.print()" class="w-full sm:w-auto bg-slate-800 hover:bg-slate-900 text-white font-bold py-3.5 md:py-4 px-6 md:px-8 rounded-xl md:rounded-2xl shadow-xl shadow-slate-200 transition transform hover:-translate-y-1 flex items-center justify-center gap-2 border border-slate-700 text-sm md:text-base">
                <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
            </button>
            <a href="{{ route('diagnosa.index') }}" class="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-700 hover:to-emerald-600 text-white font-bold py-3.5 md:py-4 px-6 md:px-8 rounded-xl md:rounded-2xl shadow-xl shadow-emerald-200/50 transition transform hover:-translate-y-1 flex items-center justify-center gap-2 text-sm md:text-base">
                <i class="fa-solid fa-rotate-right"></i> Skrining Baru
            </a>
        </div>
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 20, duration: 600 });
        document.addEventListener('keydown', function(event) {
            if((event.ctrlKey || event.metaKey) && event.key === 'p') {
                // Biarkan browser handle
            }
        });
    </script>
</body>
</html>