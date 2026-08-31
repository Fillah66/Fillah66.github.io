<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Skrining Medis Ginjal - CheckGinjal</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Tema Latar Belakang Cerah */
        .bg-blob {
            background-color: #f8fafc;
            background-image: radial-gradient(circle at 15% 50%, rgba(37, 99, 235, 0.08), transparent 25%), 
                              radial-gradient(circle at 85% 30%, rgba(16, 185, 129, 0.08), transparent 25%);
        }
        
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Radio Button Modern Vibrant */
        input[type="radio"]:checked + div {
            background-image: linear-gradient(to right, #2563eb, #4f46e5); /* blue-600 to indigo-600 */
            color: white;
            border-color: transparent;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.2), 0 4px 6px -2px rgba(79, 70, 229, 0.1);
            transform: translateY(-2px);
        }
        input[type="radio"]:checked + div .check-icon {
            opacity: 1;
            transform: scale(1);
        }
        input[type="radio"]:checked + div .uncheck-icon {
            display: none;
        }
        
        /* Kartu yang sudah dijawab (Lebih lembut tapi jelas) */
        .answered-card {
            background-color: #f1f5f9 !important; /* slate-100 */
            border-color: #cbd5e1 !important;
            box-shadow: none !important;
            opacity: 0.85;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased bg-blob min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-400 rounded-full blur-[120px] opacity-20 pointer-events-none z-0"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-emerald-400 rounded-full blur-[120px] opacity-20 pointer-events-none z-0"></div>

    <nav class="w-full z-40 top-0 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm fixed">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="{{ url('/') }}" class="flex items-center gap-2 md:gap-3 group">
                    <div class="bg-gradient-to-tr from-blue-600 to-indigo-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md transform group-hover:scale-105 transition">
                        <i class="fa-solid fa-notes-medical text-lg md:text-xl"></i>
                    </div>
                    <span class="font-extrabold text-xl md:text-2xl tracking-tight text-slate-900">Check<span class="text-blue-600">Ginjal</span></span>
                </a>
                <a href="{{ url('/') }}" class="text-xs md:text-sm font-bold text-slate-600 hover:text-blue-700 transition flex items-center gap-1 md:gap-2 bg-slate-100 border border-slate-200 hover:bg-blue-50 px-3 py-1.5 md:px-4 md:py-2 rounded-full">
                    <i class="fa-solid fa-arrow-left"></i> <span class="hidden sm:inline">Kembali</span>
                </a>
            </div>
        </div>
        
        <div class="w-full h-1.5 bg-slate-100 relative overflow-hidden">
            <div id="progress-bar" class="absolute top-0 left-0 h-full w-0 bg-gradient-to-r from-blue-500 via-indigo-400 to-emerald-500 transition-all duration-500 ease-out shadow-[0_0_10px_rgba(79,70,229,0.5)]"></div>
        </div>
    </nav>

    <main class="flex-grow pt-28 pb-20 md:pt-36 md:pb-24 px-4 sm:px-6 max-w-4xl mx-auto w-full relative z-10">
        
        <div class="text-center mb-10 md:mb-12 bg-white p-8 md:p-10 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden" data-aos="fade-down">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-emerald-500"></div>
            
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 text-2xl mb-4 transform -rotate-3 transition duration-500 hover:rotate-0 hover:scale-110 shadow-sm">
                <i class="fa-solid fa-clipboard-user"></i>
            </div>
            <h1 class="text-2xl md:text-4xl font-black text-slate-900 mb-3 md:mb-4 tracking-tight">
                Formulir <span class="bg-gradient-to-r from-blue-600 to-indigo-600 text-gradient">Skrining</span>
            </h1>
            <p class="text-sm md:text-base text-slate-600 max-w-2xl mx-auto px-2 leading-relaxed font-medium">Pilihlah jawaban yang paling menggambarkan kondisi fisik Anda dalam beberapa minggu terakhir. Kejujuran Anda menentukan keakuratan skrining ini.</p>
        </div>

        @php
            $totalPertanyaanTersedia = 0;
            if(isset($gejalas)) {
                $totalPertanyaanTersedia = $gejalas->pluck('pertanyaans')->flatten()->count();
            }
        @endphp

        @if($totalPertanyaanTersedia > 0)
            <form id="form-diagnosa" action="{{ route('diagnosa.hitung') }}" method="POST" class="space-y-8 md:space-y-10">
                @csrf

                <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 p-6 md:p-8 rounded-[2rem] shadow-xl shadow-blue-500/20 border border-blue-400 relative overflow-hidden text-white" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-white opacity-5 rounded-bl-full pointer-events-none"></div>

                    <div class="flex items-center gap-3 mb-6 border-b border-white/20 pb-4 relative z-10">
                        <div class="w-10 h-10 bg-white text-blue-600 rounded-xl flex items-center justify-center text-lg shadow-md">
                            <i class="fa-solid fa-id-card-clip"></i>
                        </div>
                        <div>
                            <h2 class="text-lg md:text-xl font-black text-white tracking-wide">Identitas Diri Anda</h2>
                            <p class="text-[10px] text-blue-100 font-bold uppercase tracking-wider flex items-center gap-1"><i class="fa-solid fa-shield-halved"></i> Protokol Privasi Aktif</p>
                        </div>
                    </div>

                    <div class="space-y-5 md:space-y-6 relative z-10">
                        
                        <div>
                            <label class="block text-xs md:text-sm font-bold text-blue-50 mb-2">Nama Panggilan / Inisial</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-500">
                                    <i class="fa-regular fa-user text-slate-400 group-focus-within:text-blue-600"></i>
                                </div>
                                <input type="text" name="nama" required placeholder="Contoh: Budi atau B.A" class="w-full bg-white border-transparent pl-11 pr-4 py-3.5 md:py-4 rounded-xl text-sm focus:ring-4 focus:ring-blue-300 font-bold text-slate-800 outline-none transition placeholder-slate-400 shadow-inner">
                            </div>
                            <p class="text-[10px] text-blue-200 font-medium mt-2 leading-tight flex items-center gap-1"><i class="fa-solid fa-lock"></i> Cukup gunakan inisial untuk privasi medis Anda.</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">
                            <div>
                                <label class="block text-xs md:text-sm font-bold text-blue-50 mb-2">Usia Fisik (Tahun)</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-500">
                                        <i class="fa-solid fa-hourglass-half text-slate-400 group-focus-within:text-blue-600"></i>
                                    </div>
                                    <input type="number" name="usia" required placeholder="Umur Anda" min="1" max="120" class="w-full bg-white border-transparent pl-11 pr-12 py-3.5 md:py-4 rounded-xl text-sm focus:ring-4 focus:ring-blue-300 font-black text-slate-800 outline-none transition placeholder-slate-400 shadow-inner">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] font-bold uppercase tracking-widest">Thn</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs md:text-sm font-bold text-blue-50 mb-2">Buat PIN (2-4 Digit)</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-500">
                                        <i class="fa-solid fa-key text-slate-400 group-focus-within:text-blue-600"></i>
                                    </div>
                                    <input type="password" name="pin_privasi" required minlength="2" maxlength="4" pattern="\d{2,4}" inputmode="numeric" placeholder="Contoh: 1234" class="w-full bg-white border-transparent pl-11 pr-4 py-3.5 md:py-4 rounded-xl text-sm focus:ring-4 focus:ring-blue-300 font-mono tracking-widest font-black text-slate-800 outline-none transition placeholder-slate-400 shadow-inner">
                                </div>
                                <p class="text-[10px] text-yellow-300 font-bold mt-2 leading-tight flex items-start gap-1"><i class="fa-solid fa-circle-exclamation mt-0.5"></i> Ingat PIN ini untuk buka riwayat Anda.</p>
                            </div>
                        </div>

                    </div>
                </div>

                @php $nomorKategoriDitampilkan = 1; @endphp
                @foreach($gejalas as $index => $kategori)
                    @if($kategori->pertanyaans->count() > 0)
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="{{ 150 + ($index * 50) }}">
                        
                        <div class="bg-slate-800 p-5 md:p-8 text-white flex items-center gap-4 relative overflow-hidden">
                            <i class="fa-solid fa-notes-medical absolute -right-4 -bottom-6 text-7xl opacity-5 transform -rotate-12"></i>
                            
                            <div class="w-12 h-12 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center font-black text-xl shrink-0 backdrop-blur-sm shadow-inner">
                                {{ $nomorKategoriDitampilkan++ }}
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-300 font-bold uppercase tracking-widest mb-0.5">Kategori Evaluasi</p>
                                <h2 class="text-base md:text-xl font-bold tracking-wide">{{ $kategori->nama_gejala }}</h2>
                            </div>
                        </div>

                        <div class="p-4 md:p-8 space-y-4 md:space-y-5 bg-slate-50/50">
                            @foreach($kategori->pertanyaans as $p_index => $p)
                            <div id="card-question-{{ $p->id }}" class="question-card bg-white p-5 md:p-6 rounded-2xl border border-slate-200 hover:border-blue-300 hover:shadow-lg transition-all duration-300 flex flex-col md:flex-row gap-5 justify-between items-start md:items-center">
                                
                                <div class="flex gap-4 w-full md:w-2/3">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0 mt-0.5 border border-blue-100 transition-colors duration-300" id="icon-question-{{ $p->id }}">
                                        <i class="fa-solid {{ $p->ikon_visual ?? 'fa-stethoscope' }} text-xs"></i>
                                    </div>
                                    <p class="text-sm md:text-base font-bold text-slate-800 leading-relaxed text-justify transition-colors duration-300" id="text-question-{{ $p->id }}">
                                        {{ $p->teks_pertanyaan }}
                                    </p>
                                </div>

                                <div class="flex gap-3 w-full md:w-auto shrink-0">
                                    <label class="cursor-pointer w-1/2 md:w-28">
                                        <input type="radio" name="jawaban_dipilih[{{ $p->id }}]" value="{{ $p->id }}" required class="peer sr-only radio-answer" data-question-id="{{ $p->id }}">
                                        <div class="bg-slate-50 border border-slate-200 text-slate-500 rounded-xl px-2 py-3 md:py-3.5 text-center font-bold text-sm transition-all duration-300 flex items-center justify-center gap-2">
                                            <i class="fa-regular fa-circle uncheck-icon text-slate-300 text-lg"></i>
                                            <i class="fa-solid fa-circle-check check-icon opacity-0 transform scale-50 transition-all duration-300 text-white absolute left-4 md:left-6 text-lg"></i> 
                                            <span>Ya</span>
                                        </div>
                                    </label>
                                    
                                    <label class="cursor-pointer w-1/2 md:w-28">
                                        <input type="radio" name="jawaban_dipilih[{{ $p->id }}]" value="0" class="peer sr-only radio-answer" data-question-id="{{ $p->id }}">
                                        <div class="bg-slate-50 border border-slate-200 text-slate-500 rounded-xl px-2 py-3 md:py-3.5 text-center font-bold text-sm transition-all duration-300 flex items-center justify-center gap-2">
                                            <i class="fa-regular fa-circle uncheck-icon text-slate-300 text-lg"></i>
                                            <i class="fa-solid fa-circle-check check-icon opacity-0 transform scale-50 transition-all duration-300 text-white absolute left-4 md:left-6 text-lg"></i> 
                                            <span>Tidak</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach

                <div class="pt-8" data-aos="fade-up">
                    
                    <button type="submit" id="btn-submit" class="w-full bg-slate-200 text-slate-400 font-black text-lg md:text-xl py-5 rounded-[2rem] transition-all duration-500 flex justify-center items-center gap-3 relative overflow-hidden group pointer-events-none border border-slate-300">
                        <div id="btn-submit-gradient" class="absolute inset-0 bg-gradient-to-r from-blue-600 via-indigo-500 to-emerald-500 opacity-0 transition-opacity duration-500"></div>
                        
                        <span id="btn-text" class="relative z-10 transition-colors duration-500">Selesaikan Skrining</span>
                        <i id="btn-icon" class="fa-solid fa-microscope text-2xl relative z-10 transform group-hover:rotate-12 transition duration-500"></i>
                    </button>
                    
                    <div class="text-center mt-4 mb-2">
                        <p id="progress-text" class="text-xs font-bold text-slate-500 uppercase tracking-widest">Pertanyaan Terjawab: <span id="answered-count" class="text-blue-600 font-black text-sm">0</span> / <span id="total-count" class="text-slate-800 font-black text-sm">0</span></p>
                    </div>

                    <div class="mt-8 flex flex-col items-center justify-center gap-2 opacity-70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-user-lock text-slate-600 text-lg"></i>
                            <span class="text-xs md:text-sm font-bold text-slate-600 uppercase tracking-widest">Keamanan Data Medis Terjamin</span>
                        </div>
                        <p class="text-[10px] md:text-xs text-slate-500 text-center max-w-md leading-relaxed">Seluruh data yang Anda masukkan diproses oleh mesin kecerdasan buatan secara lokal dan anonim. Kami tidak menyimpan atau menyebarkan data ini untuk tujuan komersial.</p>
                    </div>

                </div>
            </form>

        @else
            <div class="bg-white p-10 md:p-16 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 text-center" data-aos="zoom-in">
                <div class="w-24 h-24 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-5xl mx-auto mb-6">
                    <i class="fa-solid fa-file-medical"></i>
                </div>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 mb-3">Instrumen Belum Tersedia</h2>
                <p class="text-slate-500 max-w-md mx-auto mb-8 leading-relaxed font-medium">Tim pakar medis kami saat ini sedang memperbarui dan mengkalibrasi parameter evaluasi. Silakan periksa kembali beberapa saat lagi.</p>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-3.5 rounded-full font-bold transition shadow-lg shadow-blue-200">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        @endif
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50, duration: 600 });
        
        document.addEventListener('DOMContentLoaded', () => {
            const formDiagnosa = document.getElementById('form-diagnosa');
            
            if(!formDiagnosa) return;

            const radios = document.querySelectorAll('.radio-answer');
            const progressBar = document.getElementById('progress-bar');
            const answeredCountText = document.getElementById('answered-count');
            const totalCountText = document.getElementById('total-count');
            
            const btnSubmit = document.getElementById('btn-submit');
            const btnSubmitGradient = document.getElementById('btn-submit-gradient');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');

            const questionNames = new Set();
            radios.forEach(radio => questionNames.add(radio.name));
            const totalQuestions = questionNames.size;
            
            totalCountText.innerText = totalQuestions;

            function updateProgress() {
                let answered = 0;
                
                questionNames.forEach(name => {
                    const isChecked = formDiagnosa.querySelector(`input[name="${name}"]:checked`);
                    if (isChecked) {
                        answered++;
                        const qId = isChecked.getAttribute('data-question-id');
                        const card = document.getElementById(`card-question-${qId}`);
                        const icon = document.getElementById(`icon-question-${qId}`);
                        
                        if(card && icon) {
                            card.classList.add('answered-card');
                            icon.classList.replace('bg-blue-50', 'bg-indigo-100');
                            icon.classList.replace('text-blue-500', 'text-indigo-600');
                            icon.classList.replace('border-blue-100', 'border-indigo-200');
                        }
                    }
                });

                let percentage = 0;
                if(totalQuestions > 0) {
                    percentage = (answered / totalQuestions) * 100;
                }
                
                progressBar.style.width = percentage + '%';
                answeredCountText.innerText = answered;

                if (percentage === 100 && totalQuestions > 0) {
                    btnSubmit.classList.remove('bg-slate-200', 'text-slate-400', 'pointer-events-none', 'border-slate-300');
                    btnSubmit.classList.add('shadow-xl', 'shadow-indigo-300/50', 'hover:-translate-y-1', 'cursor-pointer', 'border-transparent');
                    
                    btnText.classList.replace('text-slate-500', 'text-white');
                    btnIcon.classList.replace('text-slate-500', 'text-white');
                    btnSubmitGradient.classList.remove('opacity-0');
                    btnSubmitGradient.classList.add('opacity-100');
                    
                    btnSubmit.classList.add('ring-4', 'ring-indigo-300', 'ring-offset-2', 'animate-[pulse_2s_ease-in-out_infinite]');
                }
            }

            radios.forEach(radio => {
                radio.addEventListener('change', updateProgress);
            });

            formDiagnosa.addEventListener('submit', function() {
                btnText.innerHTML = 'Mengeksekusi Algoritma Fuzzy...';
                btnIcon.className = 'fa-solid fa-circle-notch fa-spin text-2xl relative z-10 text-white';
                btnSubmit.classList.add('opacity-90', 'cursor-not-allowed', 'scale-95');
                btnSubmit.classList.remove('hover:-translate-y-1', 'ring-4', 'animate-[pulse_2s_ease-in-out_infinite]');
            });
        });
    </script>
</body>
</html>