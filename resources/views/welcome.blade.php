<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>CheckGinjal.id - Cek Risiko Ginjal Sejak Dini</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .bg-blob {
            background-image: radial-gradient(circle at 15% 50%, rgba(37, 99, 235, 0.05), transparent 25%), 
                              radial-gradient(circle at 85% 30%, rgba(16, 185, 129, 0.05), transparent 25%);
        }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Custom Scrollbar Global */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; } /* dark track */
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        
        /* Modal Scrollbar */
        .modal-scroll::-webkit-scrollbar { width: 6px; }
        .modal-scroll::-webkit-scrollbar-track { background: #f8fafc; }
        .modal-scroll::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 10px; }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-900 antialiased selection:bg-emerald-500/30 selection:text-emerald-200 overflow-x-hidden">

    <!-- NAVBAR SETTING (ULTRA DARK PREMIUM) -->
    <nav class="fixed w-full z-50 top-0 transition-all duration-300 bg-slate-950/80 backdrop-blur-xl border-b border-white/5 shadow-2xl" data-aos="fade-down" data-aos-duration="800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo -->
                <div class="flex items-center gap-2 md:gap-3 group cursor-pointer">
                    <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-500/20 transform group-hover:scale-105 transition">
                        <i class="fa-solid fa-notes-medical text-lg md:text-xl"></i>
                    </div>
                    <span class="font-extrabold text-xl md:text-2xl tracking-tight text-white">Check<span class="text-emerald-400">Ginjal</span></span>
                </div>
                
                <!-- Menu Kanan (Desktop) -->
                <!-- Menyesuaikan warna text-slate-200 agar sangat kontras di Navbar Hitam -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#cara-kerja" class="text-sm font-bold text-slate-200 hover:text-emerald-400 transition">Cara Kerja</a>
                    <a href="#edukasi" class="text-sm font-bold text-slate-200 hover:text-emerald-400 transition">Pustaka Kesehatan</a>
                    <a href="{{ route('diagnosa.cek_riwayat') }}" class="text-sm font-bold text-slate-200 hover:text-emerald-400 transition flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari Riwayat
                    </a>
                    
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="bg-white hover:bg-slate-200 text-slate-900 text-sm font-black px-6 py-2.5 rounded-full transition shadow-md flex items-center gap-2">
                            <i class="fa-solid fa-chart-pie text-blue-600"></i> Dasbor Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/30 px-6 py-2.5 rounded-full transition">
                            Login Admin
                        </a>
                    @endauth
                </div>

                <!-- Tombol Menu Hamburger (Mobile) -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-slate-200 hover:text-emerald-400 focus:outline-none p-2">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Dropdown (Mobile Dark) -->
        <div id="mobile-menu" class="hidden md:hidden bg-slate-950 border-t border-slate-800 absolute w-full left-0 shadow-2xl pb-4 pt-2 px-4 flex flex-col space-y-3 origin-top transform transition-all duration-300">
            <a href="#cara-kerja" class="block px-4 py-3 rounded-xl bg-slate-900 text-slate-200 font-bold hover:bg-slate-800 hover:text-emerald-400 transition border border-slate-800">Cara Kerja</a>
            <a href="#edukasi" class="block px-4 py-3 rounded-xl bg-slate-900 text-slate-200 font-bold hover:bg-slate-800 hover:text-emerald-400 transition border border-slate-800">Pustaka Kesehatan</a>
            <a href="{{ route('diagnosa.cek_riwayat') }}" class="block px-4 py-3 rounded-xl bg-slate-900 text-slate-200 font-bold hover:bg-slate-800 hover:text-emerald-400 transition border border-slate-800">
                <i class="fa-solid fa-magnifying-glass mr-2"></i> Cari Riwayat
            </a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-center rounded-xl bg-white text-slate-900 font-black transition mt-2">Dasbor Admin</a>
            @else
                <a href="{{ route('login') }}" class="block px-4 py-3 text-center rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-black transition mt-2">Login Admin</a>
            @endauth
        </div>
    </nav>

    <!-- HERO SECTION (DARK MODE - KONTRAST TINGGI) -->
    <section class="relative pt-28 pb-16 md:pt-40 md:pb-28 overflow-hidden bg-slate-900">
        <!-- Efek Glow Belakang -->
        <div class="absolute top-1/4 left-0 w-[500px] h-[500px] bg-blue-600 rounded-full blur-[150px] opacity-20 pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-emerald-600 rounded-full blur-[150px] opacity-20 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-12 items-center">
                
                <!-- Teks Kiri -->
                <div class="max-w-2xl text-center md:text-left mx-auto md:mx-0" data-aos="fade-right" data-aos-duration="1000">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 rounded-full bg-slate-800/80 border border-slate-700 text-emerald-400 text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 md:mb-6 shadow-sm backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Sistem Pakar Ginjal
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-4 md:mb-6">
                        Jangan Tunggu Gejala <span class="bg-gradient-to-r from-blue-400 to-emerald-400 text-gradient block md:inline">Kritis Muncul.</span>
                    </h1>
                    
                    <!-- Font diterangkan menjadi text-slate-200 agar sangat terbaca -->
                    <p class="text-sm sm:text-base md:text-lg text-slate-200 mb-8 md:mb-10 leading-relaxed md:text-justify px-2 md:px-0 font-medium">
                        Penyakit ginjal beroperasi dalam senyap dan sering tidak menunjukkan gejala awal. Deteksi sejak dini seberapa besar risiko klinis Anda dengan menjawab instrumen evaluasi pintar kami.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center md:justify-start">
                        <a href="{{ route('diagnosa.index') }}" class="bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-700 hover:to-emerald-600 text-white text-center font-black px-6 py-3.5 md:px-8 md:py-4 rounded-xl md:rounded-2xl shadow-lg shadow-emerald-500/25 transition transform hover:-translate-y-1 flex items-center justify-center gap-3 text-sm md:text-lg">
                            Mulai Skrining <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="#edukasi" class="bg-slate-800 hover:bg-slate-700 text-slate-100 border border-slate-600 text-center font-bold px-6 py-3.5 md:px-8 md:py-4 rounded-xl md:rounded-2xl shadow-sm transition flex items-center justify-center gap-3 text-sm md:text-lg">
                            <i class="fa-solid fa-book-open text-slate-400"></i> Pustaka Medis
                        </a>
                    </div>
                </div>

                <!-- WIDGET INTERAKTIF (WARNA & KONTRAS DIPERBARUI) -->
                <div class="relative w-full max-w-md mx-auto lg:max-w-none mt-8 lg:mt-0" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                    <div class="absolute inset-0 bg-gradient-to-tr from-blue-500/20 to-emerald-500/20 rounded-[2.5rem] blur-xl opacity-50"></div>
                    
                    <!-- Perubahan Tema: Bergradasi Biru Gelap dan Garis Emerald -->
                    <div class="relative bg-gradient-to-br from-slate-800 to-blue-900/40 backdrop-blur-xl p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] shadow-2xl border-t-4 border-emerald-500 border-x border-b border-slate-700/50">
                        
                        <div class="flex items-center gap-3 md:gap-4 mb-5 md:mb-6 border-b border-slate-700/50 pb-4">
                            <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-900/80 rounded-xl flex items-center justify-center text-emerald-400 text-lg md:text-xl shrink-0 shadow-inner border border-slate-700">
                                <i class="fa-solid fa-weight-scale"></i>
                            </div>
                            <div>
                                <h3 class="font-black text-white text-base md:text-lg leading-tight">Cek Ideal Berat Badan</h3>
                                <p class="text-[10px] md:text-[11px] font-bold text-blue-200 uppercase tracking-wider mt-0.5">Faktor pemicu kerusakan ginjal</p>
                            </div>
                        </div>

                        <!-- Teks Keterangan Dibuat Lebih Kontras (text-slate-200) -->
                        <p class="text-xs text-slate-200 mb-5 leading-relaxed text-justify font-medium">
                            Tumpukan lemak berlebih di perut dapat memaksa ginjal bekerja lebih keras dari batas normalnya. Mari cek apakah berat badan Anda saat ini tergolong aman:
                        </p>

                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="w-1/2">
                                    <label class="block text-xs font-bold text-blue-200 mb-1.5 ml-1">Tinggi (cm)</label>
                                    <input type="number" id="bmi-height" class="w-full bg-slate-900/80 border border-blue-500/30 text-white placeholder-slate-400 px-4 py-3 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="170">
                                </div>
                                <div class="w-1/2">
                                    <label class="block text-xs font-bold text-blue-200 mb-1.5 ml-1">Berat (kg)</label>
                                    <input type="number" id="bmi-weight" class="w-full bg-slate-900/80 border border-blue-500/30 text-white placeholder-slate-400 px-4 py-3 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="65">
                                </div>
                            </div>
                            <button onclick="calculateBMI()" class="w-full bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold py-3.5 rounded-xl transition shadow-md flex items-center justify-center gap-2">
                                <i class="fa-solid fa-calculator"></i> Hitung Indeks Massa
                            </button>
                        </div>

                        <div id="bmi-result" class="mt-5 p-4 rounded-xl hidden transition-all duration-300 border bg-slate-900/80 backdrop-blur-sm"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- GEJALA FISIK (LIGHT THEME) -->
    <section class="py-12 md:py-20 bg-slate-50 border-b border-slate-200 overflow-hidden relative rounded-t-[2.5rem] md:rounded-t-[4rem] -mt-8 z-20 shadow-[0_-15px_30px_rgba(0,0,0,0.1)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-10 md:gap-16">
                <div class="lg:w-1/2" data-aos="fade-right">
                    <span class="text-blue-600 font-bold tracking-widest text-[10px] md:text-xs uppercase mb-2 block">Peringatan Medis</span>
                    <h2 class="text-2xl md:text-4xl font-black text-slate-900 mb-4 text-center md:text-left leading-tight">Tanda Bahaya yang Sering Diabaikan</h2>
                    <!-- Text dihitamkan menjadi text-slate-600 untuk area Putih -->
                    <p class="text-sm md:text-base text-slate-600 mb-6 md:mb-8 leading-relaxed text-justify md:text-left font-medium">Di tahap awal, kerusakan ginjal hampir tidak terasa sakit. Segera waspada dan jadwalkan pemeriksaan jika Anda mulai sering mengalami keluhan di bawah ini:</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                        <!-- Kotak Informasi -->
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-slate-200 hover:border-blue-300 hover:shadow-lg transition duration-300 group shadow-sm">
                            <div class="bg-blue-50 text-blue-600 w-10 h-10 flex items-center justify-center rounded-xl group-hover:scale-110 transition shrink-0"><i class="fa-solid fa-toilet"></i></div>
                            <div>
                                <span class="font-black text-slate-900 block text-sm">Urin Berbusa</span>
                                <span class="text-[11px] text-slate-600 mt-0.5 block leading-tight font-medium">Tanda ada protein berguna yang bocor.</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-slate-200 hover:border-emerald-300 hover:shadow-lg transition duration-300 group shadow-sm">
                            <div class="bg-emerald-50 text-emerald-600 w-10 h-10 flex items-center justify-center rounded-xl group-hover:scale-110 transition shrink-0"><i class="fa-solid fa-shoe-prints"></i></div>
                            <div>
                                <span class="font-black text-slate-900 block text-sm">Kaki Bengkak</span>
                                <span class="text-[11px] text-slate-600 mt-0.5 block leading-tight font-medium">Ginjal tak mampu membuang timbunan cairan.</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-slate-200 hover:border-rose-300 hover:shadow-lg transition duration-300 group shadow-sm">
                            <div class="bg-rose-50 text-rose-600 w-10 h-10 flex items-center justify-center rounded-xl group-hover:scale-110 transition shrink-0"><i class="fa-solid fa-bed-pulse"></i></div>
                            <div>
                                <span class="font-black text-slate-900 block text-sm">Mudah Lelah</span>
                                <span class="text-[11px] text-slate-600 mt-0.5 block leading-tight font-medium">Darah kotor membuat tubuh sangat lemas.</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-slate-200 hover:border-amber-300 hover:shadow-lg transition duration-300 group shadow-sm">
                            <div class="bg-amber-50 text-amber-600 w-10 h-10 flex items-center justify-center rounded-xl group-hover:scale-110 transition shrink-0"><i class="fa-solid fa-moon"></i></div>
                            <div>
                                <span class="font-black text-slate-900 block text-sm">Sering Kencing</span>
                                <span class="text-[11px] text-slate-600 mt-0.5 block leading-tight font-medium">Terbangun >3 kali semalam untuk ke toilet.</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2 bg-blue-600 p-8 md:p-10 rounded-3xl md:rounded-[2.5rem] shadow-2xl shadow-blue-600/30 text-white relative overflow-hidden" data-aos="fade-left" data-aos-delay="200">
                    <i class="fa-solid fa-quote-right absolute -right-6 -bottom-6 text-9xl text-blue-500 opacity-30 transform -rotate-12"></i>
                    
                    <div class="relative z-10">
                        <i class="fa-solid fa-quote-left text-3xl md:text-4xl text-emerald-400 mb-4 md:mb-6"></i>
                        <p class="text-base md:text-xl font-medium leading-relaxed mb-6 md:mb-8 text-justify italic">"Lebih dari 60% penderita gangguan ginjal baru menyadari penyakitnya saat ginjal sudah hampir rusak total. Mengecek sejak dini adalah satu-satunya cara terbaik untuk mencegah agar tidak sampai pada tahap cuci darah rutin."</p>
                        <div class="flex items-center gap-4 border-t border-blue-500/50 pt-6">
                            <div class="w-12 h-12 bg-white text-blue-600 rounded-full flex items-center justify-center text-xl shrink-0 shadow-md"><i class="fa-solid fa-user-doctor"></i></div>
                            <div>
                                <p class="font-black text-white text-sm md:text-base tracking-wide">Pesan Kesadaran Medis</p>
                                <p class="text-[10px] md:text-xs text-blue-100 font-bold uppercase tracking-widest mt-0.5">Departemen Penyakit Dalam</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- EDUKASI PENYAKIT (CAROUSEL TANPA UJUNG - DARK THEME) -->
    <section id="edukasi" class="py-16 md:py-24 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 md:w-80 h-64 md:h-80 bg-blue-600 rounded-full blur-[100px] opacity-30"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-64 md:w-80 h-64 md:h-80 bg-emerald-600 rounded-full blur-[100px] opacity-30"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-10 md:mb-16" data-aos="fade-up">
                <span class="text-emerald-400 font-bold tracking-widest text-[10px] md:text-xs uppercase mb-2 md:mb-3 block">Info Kesehatan Ringkas</span>
                <h2 class="text-2xl md:text-4xl font-black mb-4 md:mb-6">Penyakit & Kebiasaan Pemicu Kerusakan Ginjal</h2>
                <!-- Text diterangkan ke text-slate-300 -->
                <p class="text-slate-300 font-medium text-sm md:text-lg leading-relaxed px-2">Ginjal sering kali rusak karena komplikasi dari penyakit lain atau kebiasaan buruk. Geser kotak di bawah ini untuk melihat penyebabnya.</p>
            </div>

            <!-- CAROUSEL WRAPPER -->
            <div class="relative group" data-aos="fade-up" data-aos-delay="200">
                
                <button id="btn-scroll-left" class="absolute -left-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 md:w-14 md:h-14 bg-slate-800 border border-slate-700 rounded-full items-center justify-center text-slate-300 hover:text-white hover:bg-slate-700 shadow-2xl transition opacity-0 group-hover:opacity-100 hidden md:flex">
                    <i class="fa-solid fa-chevron-left text-lg md:text-xl"></i>
                </button>

                <!-- Kontainer Scroll Horizontal -->
                <div id="komorbid-carousel" class="flex gap-4 md:gap-6 overflow-x-auto hide-scrollbar pb-8 pt-4 px-4 -mx-4 scroll-smooth snap-x snap-mandatory">
                    
                    <div class="carousel-track flex gap-4 md:gap-6">
                        <!-- 1. Diabetes -->
                        <button onclick="openModal('modal-diabetes')" class="snap-center flex-none w-[80vw] sm:w-[300px] md:w-[350px] text-left bg-slate-800/80 backdrop-blur-md p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] border border-slate-700 hover:bg-slate-700 hover:border-emerald-500 transition duration-300 flex flex-col min-h-[320px] md:min-h-[380px] shadow-lg">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-emerald-500/20 text-emerald-400 rounded-xl md:rounded-2xl flex items-center justify-center text-xl md:text-2xl mb-4 md:mb-6 shrink-0"><i class="fa-solid fa-cubes-stacked"></i></div>
                            <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3 text-white">Penyakit Gula (Diabetes)</h3>
                            <p class="text-slate-300 font-medium text-xs md:text-sm leading-relaxed mb-4 md:mb-6 text-justify">Kadar gula darah yang tinggi lama-lama akan merusak saringan kecil di dalam ginjal sehingga kotoran sulit dibuang.</p>
                            <div class="mt-auto inline-flex items-center gap-2 text-xs md:text-sm font-bold text-emerald-400">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </button>

                        <!-- 2. Hipertensi -->
                        <button onclick="openModal('modal-hipertensi')" class="snap-center flex-none w-[80vw] sm:w-[300px] md:w-[350px] text-left bg-slate-800/80 backdrop-blur-md p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] border border-slate-700 hover:bg-slate-700 hover:border-blue-500 transition duration-300 flex flex-col min-h-[320px] md:min-h-[380px] shadow-lg">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-blue-500/20 text-blue-400 rounded-xl md:rounded-2xl flex items-center justify-center text-xl md:text-2xl mb-4 md:mb-6 shrink-0"><i class="fa-solid fa-heart-pulse"></i></div>
                            <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3 text-white">Darah Tinggi (Hipertensi)</h3>
                            <p class="text-slate-300 font-medium text-xs md:text-sm leading-relaxed mb-4 md:mb-6 text-justify">Tekanan darah yang terlalu kuat memicu pembuluh darah ginjal menjadi kaku, menyempit, dan akhirnya rusak.</p>
                            <div class="mt-auto inline-flex items-center gap-2 text-xs md:text-sm font-bold text-blue-400">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </button>

                        <!-- 3. Toksisitas Obat -->
                        <button onclick="openModal('modal-obat')" class="snap-center flex-none w-[80vw] sm:w-[300px] md:w-[350px] text-left bg-slate-800/80 backdrop-blur-md p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] border border-slate-700 hover:bg-slate-700 hover:border-purple-500 transition duration-300 flex flex-col min-h-[320px] md:min-h-[380px] shadow-lg">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-purple-500/20 text-purple-400 rounded-xl md:rounded-2xl flex items-center justify-center text-xl md:text-2xl mb-4 md:mb-6 shrink-0"><i class="fa-solid fa-pills"></i></div>
                            <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3 text-white">Efek Obat & Jamu</h3>
                            <p class="text-slate-300 font-medium text-xs md:text-sm leading-relaxed mb-4 md:mb-6 text-justify">Sering minum obat pereda nyeri, jamu tanpa BPOM, atau minuman berenergi bisa meracuni ginjal Anda.</p>
                            <div class="mt-auto inline-flex items-center gap-2 text-xs md:text-sm font-bold text-purple-400">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </button>

                        <!-- 4. Batu Ginjal -->
                        <button onclick="openModal('modal-batu')" class="snap-center flex-none w-[80vw] sm:w-[300px] md:w-[350px] text-left bg-slate-800/80 backdrop-blur-md p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] border border-slate-700 hover:bg-slate-700 hover:border-yellow-500 transition duration-300 flex flex-col min-h-[320px] md:min-h-[380px] shadow-lg">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-yellow-500/20 text-yellow-400 rounded-xl md:rounded-2xl flex items-center justify-center text-xl md:text-2xl mb-4 md:mb-6 shrink-0"><i class="fa-solid fa-glass-water"></i></div>
                            <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3 text-white">Batu Ginjal</h3>
                            <p class="text-slate-300 font-medium text-xs md:text-sm leading-relaxed mb-4 md:mb-6 text-justify">Kurang minum air putih membuat kotoran mengendap menjadi batu yang menyumbat dan melukai saluran ginjal.</p>
                            <div class="mt-auto inline-flex items-center gap-2 text-xs md:text-sm font-bold text-yellow-400">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </button>

                        <!-- 5. Kolesterol -->
                        <button onclick="openModal('modal-kolesterol')" class="snap-center flex-none w-[80vw] sm:w-[300px] md:w-[350px] text-left bg-slate-800/80 backdrop-blur-md p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] border border-slate-700 hover:bg-slate-700 hover:border-rose-500 transition duration-300 flex flex-col min-h-[320px] md:min-h-[380px] shadow-lg">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-rose-500/20 text-rose-400 rounded-xl md:rounded-2xl flex items-center justify-center text-xl md:text-2xl mb-4 md:mb-6 shrink-0"><i class="fa-solid fa-burger"></i></div>
                            <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-3 text-white">Kolesterol Tinggi</h3>
                            <p class="text-slate-300 font-medium text-xs md:text-sm leading-relaxed mb-4 md:mb-6 text-justify">Tumpukan lemak jahat bisa menyumbat aliran darah, membuat ginjal 'kelaparan' oksigen hingga mengecil.</p>
                            <div class="mt-auto inline-flex items-center gap-2 text-xs md:text-sm font-bold text-rose-400">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </button>
                    </div>
                </div>

                <button id="btn-scroll-right" class="absolute -right-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 md:w-14 md:h-14 bg-slate-800 border border-slate-700 rounded-full items-center justify-center text-slate-300 hover:text-white hover:bg-slate-700 shadow-2xl transition opacity-0 group-hover:opacity-100 hidden md:flex">
                    <i class="fa-solid fa-chevron-right text-lg md:text-xl"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- CARA KERJA SISTEM (LIGHT THEME) -->
    <section id="cara-kerja" class="py-16 md:py-24 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 md:mb-16" data-aos="fade-up">
                <span class="text-blue-600 font-bold tracking-widest text-[10px] md:text-xs uppercase mb-2 block">Alur Sistem Terkomputerisasi</span>
                <h2 class="text-2xl md:text-4xl font-black text-slate-900 mb-3 md:mb-4">Bagaimana Sistem Ini Bekerja?</h2>
                <!-- Text dipertebal warnanya -->
                <p class="text-sm md:text-base text-slate-600 font-medium px-2 leading-relaxed">Sistem ini meniru cara berpikir dokter. Kami menggabungkan panduan medis dengan perhitungan AI terstruktur untuk mengalkulasi risiko kesehatan Anda dengan presisi tinggi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                <div class="bg-slate-50 p-6 md:p-10 rounded-[2rem] border border-slate-200 hover:shadow-xl hover:border-blue-300 transition duration-300 text-center md:text-left shadow-sm" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-white shadow-sm border border-slate-200 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-6 mx-auto md:mx-0"><i class="fa-solid fa-list-check"></i></div>
                    <h3 class="text-lg md:text-xl font-black text-slate-900 mb-3">1. Evaluasi Klinis</h3>
                    <p class="text-slate-600 text-sm leading-relaxed text-justify md:text-left font-medium">Cukup jawab 12 pertanyaan spesifik seputar keluhan fisik dan kebiasaan yang dirancang khusus untuk mendeteksi dini masalah pada organ ginjal.</p>
                </div>

                <div class="bg-slate-50 p-6 md:p-10 rounded-[2rem] border border-slate-200 hover:shadow-xl hover:border-emerald-300 transition duration-300 text-center md:text-left shadow-sm" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-white shadow-sm border border-slate-200 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl mb-6 mx-auto md:mx-0"><i class="fa-solid fa-microchip"></i></div>
                    <h3 class="text-lg md:text-xl font-black text-slate-900 mb-3">2. Perhitungan Fuzzy</h3>
                    <p class="text-slate-600 text-sm leading-relaxed text-justify md:text-left font-medium">Jawaban Anda dihitung menggunakan matematika cerdas (Logika Fuzzy Sugeno) yang akan memetakan bobot keparahan dari input data Anda secara akurat.</p>
                </div>

                <div class="bg-slate-50 p-6 md:p-10 rounded-[2rem] border border-slate-200 hover:shadow-xl hover:border-purple-300 transition duration-300 text-center md:text-left shadow-sm" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-white shadow-sm border border-slate-200 text-purple-600 rounded-2xl flex items-center justify-center text-2xl mb-6 mx-auto md:mx-0"><i class="fa-solid fa-file-prescription"></i></div>
                    <h3 class="text-lg md:text-xl font-black text-slate-900 mb-3">3. Triase & Rekomendasi</h3>
                    <p class="text-slate-600 text-sm leading-relaxed text-justify md:text-left font-medium">Dapatkan kesimpulan level risiko Anda beserta saran kesehatan resmi yang bisa langsung dicetak (PDF) untuk dibawa saat berobat ke fasilitas kesehatan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION (CTA) - Premium Gradient -->
    <section class="py-12 md:py-16 bg-slate-900 px-4 border-y border-slate-800">
        <div class="max-w-5xl mx-auto">
            <div class="bg-gradient-to-r from-blue-600 to-emerald-600 rounded-[2.5rem] p-8 md:p-14 text-center shadow-2xl relative overflow-hidden" data-aos="zoom-in">
                <div class="absolute inset-0 bg-black/10"></div>
                <i class="fa-solid fa-heart-crack absolute -right-6 -bottom-6 md:-right-10 md:-bottom-10 text-7xl md:text-9xl text-white opacity-10 transform -rotate-12"></i>
                
                <h2 class="text-2xl md:text-4xl font-black text-white mb-3 md:mb-4 relative z-10">Mencegah Lebih Baik Daripada Mengobati</h2>
                <p class="text-blue-50 text-sm md:text-lg mb-8 md:mb-10 max-w-2xl mx-auto relative z-10 px-2 font-medium">Luangkan waktu 1 menit hari ini untuk masa depan tubuh Anda. Tidak perlu mendaftar, data medis dijamin aman dan anonim.</p>
                
                <a href="{{ route('diagnosa.index') }}" class="inline-block bg-slate-900 text-white font-black px-8 py-3.5 md:px-10 md:py-4 rounded-full shadow-2xl hover:bg-slate-800 hover:scale-105 transition duration-300 relative z-10 text-sm md:text-lg w-full sm:w-auto border border-slate-700">
                    <i class="fa-solid fa-stethoscope text-emerald-400 mr-2"></i> Mulai Skrining
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 py-10 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2 text-white">
                <div class="bg-blue-600/20 p-2 rounded-lg text-blue-500">
                    <i class="fa-solid fa-notes-medical text-xl md:text-2xl"></i>
                </div>
                <span class="font-extrabold text-lg md:text-xl tracking-tight">Check<span class="text-emerald-500">Ginjal</span></span>
            </div>
            <p class="text-slate-400 text-xs md:text-sm text-center md:text-left px-4 md:px-0 font-medium">
                &copy; {{ date('Y') }} Sistem Diagnosa Ginjal.<br>
                <!-- Lebih tebal dari sblmnya -->
                <span class="text-[10px] md:text-[11px] text-slate-500 block mt-1">Catatan Legal: Aplikasi ini adalah instrumen pencegahan awal, BUKAN pengganti diagnosis resmi dari laboratorium atau Dokter Spesialis.</span>
            </p>
        </div>
    </footer>

    <!-- ========================================== -->
    <!-- MODAL ARTIKEL KLINIS (MOBILE OPTIMIZED)    -->
    <!-- ========================================== -->

    <!-- Template Modal (Contoh Diabetes) -->
    <div id="modal-diabetes" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-2xl max-h-[85vh] rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            <div class="bg-emerald-600 p-4 md:p-6 text-white flex justify-between items-center flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center"><i class="fa-solid fa-cubes-stacked text-base md:text-xl"></i></div>
                    <h3 class="font-bold text-base md:text-xl">Info: Penyakit Gula</h3>
                </div>
                <button onclick="closeModal('modal-diabetes')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white text-white hover:text-emerald-700 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-5 md:p-8 overflow-y-auto modal-scroll text-slate-700 space-y-5 md:space-y-6">
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1 md:mb-2">Penjelasan Singkat</h4>
                    <p class="leading-relaxed text-sm md:text-base text-justify font-medium">Penyakit Gula (Diabetes) adalah kondisi di mana kadar gula di dalam darah Anda terlalu tinggi. Gula darah yang dibiarkan terus tinggi adalah penyebab nomor satu orang harus menjalani cuci darah.</p>
                </div>
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1 md:mb-2">Kenapa Gula Merusak Ginjal?</h4>
                    <p class="leading-relaxed text-sm md:text-base text-justify font-medium">Bayangkan ginjal Anda sebagai saringan yang sangat halus. Saat darah Anda penuh gula, darah menjadi kental dan lengket. Akibatnya:</p>
                    <ul class="list-disc pl-5 mt-2 space-y-1 text-sm text-justify font-bold">
                        <li><strong>Ginjal Kelelahan:</strong> Dipaksa bekerja keras menyaring darah kental.</li>
                        <li><strong>Saringan Jebol:</strong> Saringan halus ginjal akhirnya robek dan bocor.</li>
                        <li><strong>Protein Terbuang:</strong> Zat berguna bocor dan terbuang lewat kencing.</li>
                    </ul>
                </div>
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl">
                    <h4 class="font-bold text-emerald-800 mb-1 text-sm md:text-base"><i class="fa-solid fa-triangle-exclamation"></i> Tanda Awal Kebocoran</h4>
                    <p class="text-xs md:text-sm text-emerald-700 text-justify font-medium">Tanda paling awal yang bisa Anda lihat adalah <b>air kencing yang berbusa lebat seperti sabun</b>, dan kadang mata tampak bengkak saat bangun tidur.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hipertensi -->
    <div id="modal-hipertensi" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-2xl max-h-[85vh] rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            <div class="bg-blue-600 p-4 md:p-6 text-white flex justify-between items-center flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center"><i class="fa-solid fa-heart-pulse text-base md:text-xl"></i></div>
                    <h3 class="font-bold text-base md:text-xl">Info: Darah Tinggi</h3>
                </div>
                <button onclick="closeModal('modal-hipertensi')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white text-white hover:text-blue-700 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-5 md:p-8 overflow-y-auto modal-scroll text-slate-700 space-y-5 md:space-y-6">
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1">Penjelasan Singkat</h4>
                    <p class="leading-relaxed text-sm md:text-base text-justify font-medium">Darah Tinggi (Hipertensi) terjadi ketika darah mengalir dengan tekanan terlalu kencang. Ini adalah penyebab tertinggi kedua ginjal rusak.</p>
                </div>
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1">Bagaimana Merusak Ginjal?</h4>
                    <ul class="list-disc pl-5 mt-2 space-y-1 text-sm text-justify font-bold">
                        <li><strong>Urat Nadi Menegang:</strong> Urat nadi ginjal menebal untuk menahan tekanan.</li>
                        <li><strong>Aliran Mampet:</strong> Lubang urat nadi menyempit, ginjal kurang oksigen.</li>
                        <li><strong>Ginjal Menciut:</strong> Ginjal perlahan mati dan mengecil.</li>
                    </ul>
                </div>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl">
                    <h4 class="font-bold text-blue-800 mb-1 text-sm md:text-base"><i class="fa-solid fa-arrows-spin"></i> Lingkaran Setan</h4>
                    <p class="text-xs md:text-sm text-blue-700 text-justify font-medium">Darah tinggi merusak ginjal. Parahnya, ginjal yang rusak akan memproduksi hormon yang <b>memaksa tekanan darah naik lebih tinggi lagi</b>.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Obat -->
    <div id="modal-obat" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-2xl max-h-[85vh] rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            <div class="bg-purple-600 p-4 md:p-6 text-white flex justify-between items-center flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center"><i class="fa-solid fa-pills text-base md:text-xl"></i></div>
                    <h3 class="font-bold text-base md:text-xl">Info: Bahaya Obat</h3>
                </div>
                <button onclick="closeModal('modal-obat')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white text-white hover:text-purple-700 transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-5 md:p-8 overflow-y-auto modal-scroll text-slate-700 space-y-5 md:space-y-6">
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1">Kebiasaan Merusak</h4>
                    <ul class="list-disc pl-5 mt-2 space-y-2 text-sm text-justify font-bold">
                        <li><strong>Obat Pereda Nyeri:</strong> Obat warung (Ibuprofen, Asam Mefenamat) yang diminum tiap hari sangat berbahaya karena menyumbat aliran darah sehat ke ginjal.</li>
                        <li><strong>Jamu Tak Jelas:</strong> Jamu pegal linu tanpa izin BPOM sering dicampur zat kimia dosis tinggi perusak ginjal.</li>
                    </ul>
                </div>
                <div class="bg-purple-50 border-l-4 border-purple-500 p-4 rounded-r-xl">
                    <h4 class="font-bold text-purple-800 mb-1 text-sm md:text-base"><i class="fa-solid fa-hand-holding-medical"></i> Solusi Aman</h4>
                    <p class="text-xs md:text-sm text-purple-700 text-justify font-medium">Jika hanya pusing/pegal biasa, berkonsultasilah pada dokter. Umumnya, obat jenis <b>Paracetamol</b> jauh lebih aman untuk lambung dan ginjal Anda jika dikonsumsi sesuai dosis.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Batu Ginjal -->
    <div id="modal-batu" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-2xl max-h-[85vh] rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            <div class="bg-yellow-500 p-4 md:p-6 text-white flex justify-between items-center flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center"><i class="fa-solid fa-glass-water text-base md:text-xl"></i></div>
                    <h3 class="font-bold text-base md:text-xl">Info: Batu Ginjal</h3>
                </div>
                <button onclick="closeModal('modal-batu')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white text-white hover:text-yellow-700 transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-5 md:p-8 overflow-y-auto modal-scroll text-slate-700 space-y-5 md:space-y-6">
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1">Bagaimana Batu Merusak?</h4>
                    <p class="leading-relaxed text-sm md:text-base text-justify font-medium">Kurang minum memicu terbentuknya batu keras dari endapan kalsium/asam urat. Jika batu menyumbat saluran kencing, air akan menumpuk dan menekan ginjal dari dalam hingga sel ginjal pecah dan mati.</p>
                </div>
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-xl">
                    <h4 class="font-bold text-yellow-800 mb-1 text-sm md:text-base"><i class="fa-solid fa-triangle-exclamation"></i> Tanda Bahaya</h4>
                    <p class="text-xs md:text-sm text-yellow-700 text-justify font-medium">Batu yang bergeser memicu <b>nyeri tajam luar biasa</b> di pinggang belakang yang bisa tembus ke perut, dan sering disertai kencing berdarah.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Kolesterol -->
    <div id="modal-kolesterol" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-2xl max-h-[85vh] rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            <div class="bg-rose-600 p-4 md:p-6 text-white flex justify-between items-center flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center"><i class="fa-solid fa-burger text-base md:text-xl"></i></div>
                    <h3 class="font-bold text-base md:text-xl">Info: Kolesterol Tinggi</h3>
                </div>
                <button onclick="closeModal('modal-kolesterol')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white text-white hover:text-rose-700 transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-5 md:p-8 overflow-y-auto modal-scroll text-slate-700 space-y-5 md:space-y-6">
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1">Mekanisme Kerusakan</h4>
                    <p class="leading-relaxed text-sm md:text-base text-justify font-medium">Sama seperti pada jantung, plak lemak jahat (Kolesterol) yang tebal bisa menyumbat urat nadi utama yang mengalir ke ginjal. Akibatnya aliran darah mampat, ginjal "kelaparan" akan nutrisi dan oksigen, kemudian menyusut, dan akhirnya berhenti berfungsi.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Gaya Hidup -->
    <div id="modal-gaya-hidup" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-2xl max-h-[85vh] rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            <div class="bg-orange-500 p-4 md:p-6 text-white flex justify-between items-center flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center"><i class="fa-solid fa-couch text-base md:text-xl"></i></div>
                    <h3 class="font-bold text-base md:text-xl">Info: Gaya Hidup & Stres</h3>
                </div>
                <button onclick="closeModal('modal-gaya-hidup')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white text-white hover:text-orange-700 transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-5 md:p-8 overflow-y-auto modal-scroll text-slate-700 space-y-5 md:space-y-6">
                <div>
                    <h4 class="font-black text-slate-900 text-lg md:text-xl mb-1">Kebiasaan Perusak</h4>
                    <ul class="list-disc pl-5 mt-2 space-y-2 text-sm text-justify font-bold">
                        <li><strong>Begadang & Stres:</strong> Kurang tidur dan stres kronis memicu hormon kortisol yang menyebabkan lonjakan tekanan darah ekstrem secara mendadak.</li>
                        <li><strong>Malas Gerak (Sedentary):</strong> Membuat penumpukan kalori menjadi lemak viseral yang memicu resistensi insulin (cikal bakal Diabetes).</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <!-- ========================================== -->
    <!-- WIDGET CHATBOT AI (MOBILE OPTIMIZED)       -->
    <!-- ========================================== -->
    <button id="chatbot-toggle" class="fixed bottom-4 right-4 md:bottom-6 md:right-6 bg-slate-800 hover:bg-slate-700 border border-slate-600 text-emerald-400 w-12 h-12 md:w-14 md:h-14 rounded-full shadow-2xl flex items-center justify-center text-xl md:text-2xl z-40 transition transform hover:scale-110">
        <i class="fa-solid fa-user-doctor"></i>
        <span class="absolute top-0 right-0 h-3 w-3 md:h-4 md:w-4 bg-emerald-500 border-2 border-slate-800 rounded-full animate-pulse"></span>
    </button>

    <!-- Chat Window di HP ukurannya disesuaikan hampir full screen width -->
    <div id="chatbot-window" class="fixed bottom-20 right-4 md:bottom-24 md:right-6 w-[90vw] md:w-[22rem] max-w-[360px] bg-white rounded-2xl shadow-2xl border border-slate-200 z-40 flex flex-col hidden transform transition-all duration-300 origin-bottom-right scale-95 opacity-0 overflow-hidden">
        <div class="bg-slate-900 text-white p-3 md:p-4 border-b border-slate-800 flex justify-between items-center">
            <div class="flex items-center gap-2 md:gap-3">
                <div class="bg-emerald-500/20 text-emerald-400 p-1.5 md:p-2 rounded-full h-8 w-8 md:h-10 md:w-10 flex items-center justify-center border border-emerald-500/30"><i class="fa-solid fa-robot text-base md:text-xl"></i></div>
                <div>
                    <h4 class="font-bold text-xs md:text-sm">Asisten Medis Virtual</h4>
                    <p class="text-[9px] md:text-[10px] text-slate-400"><i class="fa-solid fa-circle text-[6px] md:text-[8px] text-emerald-500 animate-pulse mr-1"></i> Siap Membantu</p>
                </div>
            </div>
            <button id="chatbot-close" class="text-slate-400 hover:text-white transition p-1"><i class="fa-solid fa-times"></i></button>
        </div>

        <div id="chat-body" class="p-3 md:p-4 h-64 md:h-72 overflow-y-auto bg-slate-50 flex flex-col gap-3">
            <div class="flex gap-2 items-end">
                <div class="w-7 h-7 md:w-8 md:h-8 rounded-full bg-slate-800 text-emerald-400 flex items-center justify-center shrink-0 text-xs md:text-sm"><i class="fa-solid fa-robot"></i></div>
                <div class="bg-white border border-slate-200 p-2.5 md:p-3 rounded-2xl rounded-bl-none shadow-sm max-w-[85%] text-xs md:text-sm text-slate-700 font-medium text-justify">
                    Halo! Saya asisten virtual di platform ini. Ada informasi kesehatan yang bisa saya bantu jelaskan? Pilih menu di bawah ya!
                </div>
            </div>
        </div>

        <div class="p-3 bg-white border-t border-slate-100">
            <div class="flex flex-wrap gap-2">
                <button onclick="sendUserMessage('Aplikasi apa ini?')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[10px] md:text-[11px] px-3 py-1.5 rounded-md border border-slate-200 transition">Aplikasi apa ini?</button>
                <button onclick="sendUserMessage('Kenapa ginjal rusak tidak terasa?')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[10px] md:text-[11px] px-3 py-1.5 rounded-md border border-slate-200 transition">Kenapa ginjal rusak tidak terasa?</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init AOS Animation
        AOS.init({ once: true, offset: 30, duration: 600 });

        // --- Logika Menu HP ---
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // --- Logika Horizontal Scroll Carousel Tanpa Ujung (Infinite Loop) ---
        const carousel = document.getElementById('komorbid-carousel');
        if(carousel){
            const track = carousel.querySelector('.carousel-track');
            const btnLeft = document.getElementById('btn-scroll-left');
            const btnRight = document.getElementById('btn-scroll-right');

            const originalCards = Array.from(track.children);
            originalCards.forEach(card => { track.appendChild(card.cloneNode(true)); });
            originalCards.forEach(card => { track.appendChild(card.cloneNode(true)); });

            if(btnLeft && btnRight) {
                btnRight.addEventListener('click', () => {
                    carousel.scrollBy({ left: 350, behavior: 'smooth' });
                    setTimeout(() => { if (carousel.scrollLeft >= carousel.scrollWidth * 0.6) carousel.scrollLeft = carousel.scrollWidth / 3; }, 400);
                });
                btnLeft.addEventListener('click', () => {
                    carousel.scrollBy({ left: -350, behavior: 'smooth' });
                    setTimeout(() => { if (carousel.scrollLeft <= 50) carousel.scrollLeft = carousel.scrollWidth / 3; }, 400);
                });
            }
        }

        // --- Logika Kalkulator IMT (DARK MODE ADAPTED) ---
        function calculateBMI() {
            let weight = parseFloat(document.getElementById('bmi-weight').value);
            let height = parseFloat(document.getElementById('bmi-height').value) / 100;
            let resultDiv = document.getElementById('bmi-result');
            
            if(weight > 0 && height > 0) {
                let bmi = (weight / (height * height)).toFixed(1);
                let text = ''; let color = ''; let bg = '';
                
                if(bmi < 18.5) { text = 'Kurus'; color = 'text-amber-400'; bg = 'bg-amber-500/10 border-amber-500/30'; }
                else if(bmi >= 18.5 && bmi <= 24.9) { text = 'Ideal (Aman)'; color = 'text-emerald-400'; bg = 'bg-emerald-500/10 border-emerald-500/30'; }
                else if(bmi >= 25 && bmi <= 29.9) { text = 'Berlebih (Waspada)'; color = 'text-amber-400'; bg = 'bg-amber-500/10 border-amber-500/30'; }
                else { text = 'Obesitas (Bahaya)'; color = 'text-rose-400'; bg = 'bg-rose-500/10 border-rose-500/30'; }
                
                resultDiv.className = `mt-4 md:mt-5 p-3 md:p-4 rounded-xl transition-all duration-300 border ${bg}`;
                resultDiv.innerHTML = `
                    <p class="font-black text-base md:text-lg ${color}">Angka Indeks Anda: ${bmi}</p>
                    <p class="font-bold text-xs md:text-sm ${color} mb-1">${text}</p>
                `;
                resultDiv.classList.remove('hidden');
            }
        }

        // --- Logika Modal Berita Kesehatan ---
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('hidden');
            setTimeout(() => { modal.classList.remove('opacity-0'); modal.querySelector('div').classList.remove('scale-95'); }, 10);
            document.body.style.overflow = 'hidden';
        }
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('opacity-0'); modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); document.body.style.overflow = 'auto'; }, 300);
        }

        // --- Logika Chatbot Pintar ---
        const chatToggle = document.getElementById('chatbot-toggle');
        const chatWindow = document.getElementById('chatbot-window');
        const chatBody = document.getElementById('chat-body');

        chatToggle.addEventListener('click', () => {
            chatWindow.classList.toggle('hidden');
            setTimeout(() => { chatWindow.classList.toggle('scale-95'); chatWindow.classList.toggle('opacity-0'); }, 10);
            chatToggle.querySelector('.bg-emerald-500').classList.add('hidden'); 
        });

        document.getElementById('chatbot-close').addEventListener('click', () => {
            chatWindow.classList.add('scale-95', 'opacity-0');
            setTimeout(() => chatWindow.classList.add('hidden'), 300);
        });

        const faqDatabase = {
            'Aplikasi apa ini?': 'Ini adalah aplikasi cerdas (Sistem Pakar) yang membantu Anda menebak seberapa besar risiko ginjal Anda bermasalah dari kebiasaan Anda.',
            'Kenapa ginjal rusak tidak terasa?': 'Saat ginjal rusak 10%, ia tidak akan protes karena organ ini sangat kuat beradaptasi. Namun ketika ginjal sudah rusak 80%, barulah tubuh Anda ambruk. Pencegahan dini itu sangat penting!'
        };

        function sendUserMessage(question) {
            chatBody.insertAdjacentHTML('beforeend', `<div class="flex gap-2 items-end justify-end mt-2"><div class="bg-slate-800 text-white p-2.5 md:p-3 rounded-2xl rounded-br-none shadow-sm max-w-[85%] text-xs md:text-sm font-medium border border-slate-700">${question}</div></div>`);
            chatBody.scrollTop = chatBody.scrollHeight;
            chatBody.insertAdjacentHTML('beforeend', `<div id="typing-indicator" class="flex gap-2 items-end mt-2"><div class="w-7 h-7 md:w-8 md:h-8 rounded-full bg-slate-800 text-emerald-400 flex items-center justify-center shrink-0 text-xs"><i class="fa-solid fa-robot"></i></div><div class="bg-white border border-slate-200 p-2.5 md:p-3 rounded-2xl rounded-bl-none shadow-sm flex gap-1 items-center"><span class="w-1.5 h-1.5 md:w-2 md:h-2 bg-slate-400 rounded-full animate-bounce"></span><span class="w-1.5 h-1.5 md:w-2 md:h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></span><span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span></div></div>`);
            chatBody.scrollTop = chatBody.scrollHeight;

            setTimeout(() => {
                document.getElementById('typing-indicator').remove();
                chatBody.insertAdjacentHTML('beforeend', `<div class="flex gap-2 items-end mt-2"><div class="w-7 h-7 md:w-8 md:h-8 rounded-full bg-slate-800 text-emerald-400 flex items-center justify-center shrink-0 text-xs md:text-sm"><i class="fa-solid fa-robot"></i></div><div class="bg-white border border-slate-200 p-2.5 md:p-3 rounded-2xl rounded-bl-none shadow-sm max-w-[85%] text-xs md:text-sm text-slate-700 font-medium leading-relaxed text-justify">${faqDatabase[question]}</div></div>`);
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 1000);
        }
    </script>
</body>
</html>