<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cek Riwayat Skrining - CheckGinjal</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .bg-blob {
            background-image: radial-gradient(circle at 15% 50%, rgba(37, 99, 235, 0.1), transparent 35%), 
                              radial-gradient(circle at 85% 30%, rgba(16, 185, 129, 0.1), transparent 35%);
        }
        
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        .animate-float-delayed {
            animation: float 8s ease-in-out infinite;
            animation-delay: 2s;
        }

        .input-glow:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15), inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body class="bg-slate-50 text-black antialiased bg-blob min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 rounded-full blur-[120px] opacity-15 pointer-events-none z-0"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-emerald-500 rounded-full blur-[120px] opacity-15 pointer-events-none z-0"></div>
    
    <div class="absolute top-1/4 left-10 md:left-20 text-blue-400 opacity-40 animate-float pointer-events-none z-0">
        <i class="fa-solid fa-plus text-4xl"></i>
    </div>
    <div class="absolute bottom-1/4 right-10 md:right-20 text-emerald-400 opacity-40 animate-float-delayed pointer-events-none z-0">
        <i class="fa-solid fa-notes-medical text-5xl"></i>
    </div>
    <div class="absolute top-1/3 right-1/4 text-blue-300 opacity-50 animate-float pointer-events-none z-0">
        <i class="fa-solid fa-circle text-2xl"></i>
    </div>

    <nav class="w-full z-40 top-0 bg-white/90 backdrop-blur-xl border-b border-slate-200 shadow-sm fixed">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="{{ url('/') }}" class="flex items-center gap-2 md:gap-3 group">
                    <div class="bg-blue-600 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-blue-500/20 transition transform group-hover:scale-105">
                        <i class="fa-solid fa-notes-medical text-lg md:text-xl"></i>
                    </div>
                    <span class="font-extrabold text-xl md:text-2xl tracking-tight text-black">Check<span class="text-blue-600">Ginjal</span></span>
                </a>
                <a href="{{ url('/') }}" class="text-xs md:text-sm font-bold text-black hover:text-blue-700 transition flex items-center gap-1 md:gap-2 bg-slate-100 hover:bg-blue-50 border border-slate-300 hover:border-blue-300 px-3 py-1.5 md:px-4 md:py-2 rounded-full">
                    <i class="fa-solid fa-house"></i> <span class="hidden sm:inline">Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center px-4 pt-24 pb-12 relative z-10 w-full">
        <div class="w-full max-w-4xl flex flex-col md:flex-row gap-8 justify-center items-start">
            
            <div class="w-full md:max-w-md w-full" data-aos="zoom-in" data-aos-duration="800">
                <div class="bg-gradient-to-br from-blue-50 via-white to-emerald-50 backdrop-blur-xl p-8 md:p-10 rounded-[2.5rem] shadow-2xl shadow-blue-900/10 border-2 border-blue-200/60 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-blue-200/50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-40 h-40 bg-gradient-to-tr from-emerald-200/50 to-transparent rounded-tr-full opacity-60 pointer-events-none"></div>

                    <div class="text-center mb-8 relative z-10">
                        <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 text-white w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-emerald-500/20 transform -rotate-3 transition duration-300 hover:rotate-0">
                            <i class="fa-solid fa-file-medical text-2xl md:text-3xl"></i>
                        </div>
                        <h1 class="text-2xl md:text-3xl font-black text-black mb-3">Cari <span class="bg-gradient-to-r from-blue-600 to-emerald-500 text-gradient">Riwayat Dokumen</span></h1>
                        <p class="text-sm md:text-base text-black leading-relaxed px-2 font-semibold">Masukkan Nama atau ID Rekam Medis Anda untuk menemukan hasil skrining sebelumnya.</p>
                    </div>

                    @if(session('error'))
                    <div class="bg-red-100 text-black p-4 rounded-xl text-sm mb-6 font-bold text-center border-2 border-red-300 flex items-center justify-center gap-2 relative z-10">
                        <i class="fa-solid fa-circle-exclamation text-lg text-red-600"></i> {{ session('error') }}
                    </div>
                    @endif

                    @if(session('success'))
                    <div class="bg-emerald-100 text-black p-4 rounded-xl text-sm mb-6 font-bold text-center border-2 border-emerald-300 flex items-center justify-center gap-2 relative z-10">
                        <i class="fa-solid fa-circle-check text-lg text-emerald-600"></i> {{ session('success') }}
                    </div>
                    @endif

                    <form id="form-search" action="{{ route('diagnosa.prosesCariRiwayat') }}" method="POST" class="space-y-6 relative z-10">
                        @csrf
                        <div>
                            <div class="flex justify-between items-end mb-3 ml-1">
                                <label class="block text-xs font-black text-black uppercase tracking-wider">Nama Pasien / ID Rekam Medis</label>
                            </div>
                            
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-600">
                                    <i class="fa-solid fa-address-card text-black group-focus-within:text-blue-600 text-lg"></i>
                                </div>
                                <input type="text" id="input-keyword" name="keyword_pencarian" required placeholder="Contoh: Asep atau RM-2026" class="input-glow w-full bg-white border-2 border-slate-300 pl-11 pr-4 py-4 rounded-2xl focus:border-blue-600 focus:ring-0 font-semibold text-lg text-black shadow-sm outline-none transition-all duration-300 placeholder-slate-400">
                            </div>
                        </div>

                        <button type="submit" id="btn-search" class="w-full bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-500 hover:to-emerald-400 text-white font-black text-sm md:text-base py-4 rounded-2xl shadow-lg shadow-blue-600/30 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl hover:shadow-emerald-500/60 hover:ring-4 hover:ring-emerald-500/30 flex items-center justify-center gap-2 relative overflow-hidden group border border-white/20">
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out"></div>
                            <i class="fa-solid fa-magnifying-glass relative z-10 text-white drop-shadow-md"></i> 
                            <span class="relative z-10 text-white drop-shadow-md">Cari Riwayat</span>
                        </button>
                        
                        <div class="flex items-center justify-center gap-2 pt-2">
                            <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                            <p class="text-xs text-black font-bold">Pencarian dienkripsi dan privasi medis terjamin</p>
                        </div>
                    </form>

                    <div class="mt-8 text-center relative z-10 border-t-2 border-slate-300/50 pt-6">
                        <p class="text-sm text-black mb-3 font-bold">Belum pernah melakukan skrining?</p>
                        <a href="{{ route('diagnosa.index') }}" class="text-sm text-white font-black transition flex items-center justify-center gap-2 group bg-gradient-to-r from-blue-600 to-emerald-500 hover:bg-blue-50 py-3 px-6 rounded-xl border-2 border-slate-300 hover:border-blue-400 w-fit mx-auto shadow-sm">
                            Mulai Skrining Baru <i class="fa-solid fa-arrow-right-long text-white transform group-hover:translate-x-1 transition"></i>
                        </a>
                    </div>
                </div>
            </div>

            @if(isset($daftar_riwayat) && $daftar_riwayat->count() > 0)
            <div class="w-full md:flex-1" data-aos="fade-left" data-aos-duration="800">
                <div class="bg-white border-2 border-slate-200 p-6 md:p-8 rounded-[2rem] shadow-xl relative overflow-hidden h-full">
                    
                    <div class="flex items-center justify-between mb-6 border-b-2 border-slate-100 pb-4">
                        <h2 class="text-xl md:text-2xl font-black text-black">Hasil Pencarian</h2>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">{{ $daftar_riwayat->count() }} Data Ditemukan</span>
                    </div>

                    <p class="text-sm text-slate-600 mb-4 font-semibold">Kami menemukan data yang cocok. Silakan pilih riwayat yang sesuai dengan ID atau waktu skrining Anda.</p>

                    <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($daftar_riwayat as $data)
                        <div class="bg-slate-50 border-2 border-slate-200 p-5 rounded-2xl hover:border-blue-400 transition duration-300 group">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <h3 class="text-lg font-black text-black mb-1 capitalize">{{ $data->nama_anonim }}</h3>
                                    
                                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-500 mb-1">
                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded border border-blue-200"><i class="fa-solid fa-hashtag"></i> {{ $data->id_rm ?? 'RM-'.$data->id }}</span>
                                    </div>
                                    
                                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-slate-500">
                                        <span class="flex items-center gap-1"><i class="fa-regular fa-calendar text-emerald-500"></i> {{ \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}</span>
                                        <span class="flex items-center gap-1"><i class="fa-regular fa-clock text-blue-500"></i> {{ \Carbon\Carbon::parse($data->created_at)->format('H:i') }} WIB</span>
                                    </div>
                                </div>
                                
                                <button type="button" onclick="openPinModal('{{ $data->id }}', '{{ $data->nama_anonim }}')" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-lock text-sm"></i> Buka Laporan
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>
    </main>

    <div id="modal-pin" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-sm rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col border-2 border-slate-300 relative">
            
            <button onclick="closePinModal()" type="button" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 hover:bg-red-100 text-slate-500 hover:text-red-500 transition z-10">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="p-8 text-center">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-white shadow-sm">
                    <i class="fa-solid fa-shield-halved text-3xl text-blue-600"></i>
                </div>
                
                <h3 class="font-black text-xl text-black mb-1">Verifikasi Keamanan</h3>
                <p class="text-sm font-semibold text-slate-500 mb-6">Laporan milik <span id="nama-verifikasi" class="text-blue-600 font-bold"></span> terkunci. Masukkan PIN Privasi Anda.</p>
                
                <form action="{{ route('diagnosa.prosesCariRiwayat') }}" method="POST" id="form-pin">
                    @csrf
                    <input type="hidden" name="riwayat_id" id="input-riwayat-id">
                    
                    <div class="mb-6 relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-600">
                            <i class="fa-solid fa-key text-black group-focus-within:text-blue-600 text-lg"></i>
                        </div>
                        
                        <input type="password" name="pin_privasi" id="input-pin-privasi" required minlength="2" maxlength="4" pattern="\d{2,4}" inputmode="numeric" placeholder="Masukkan 2-4 Digit PIN" class="input-glow w-full bg-slate-50 border-2 border-slate-300 pl-11 pr-12 py-4 rounded-2xl focus:border-blue-600 focus:ring-0 font-mono text-center text-xl tracking-widest text-black font-black shadow-inner outline-none transition-all duration-300">
                        
                        <button type="button" onclick="togglePinVisibility()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600 transition outline-none">
                            <i class="fa-solid fa-eye" id="icon-eye-pin"></i>
                        </button>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-blue-600/30 transition-all flex items-center justify-center gap-2 group">
                        <i class="fa-solid fa-unlock-keyhole transform group-hover:scale-110 transition"></i> Verifikasi & Buka
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50, duration: 600 });

        const formSearch = document.getElementById('form-search');
        if(formSearch) {
            formSearch.addEventListener('submit', function() {
                const btn = document.getElementById('btn-search');
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin relative z-10 text-lg text-white"></i> <span class="relative z-10 text-white">Mencari...</span>';
                btn.classList.add('opacity-90', 'cursor-not-allowed');
                btn.classList.remove('hover:-translate-y-1', 'hover:shadow-2xl', 'hover:ring-4');
            });
        }

        function openPinModal(riwayatId, namaPasien) {
            document.getElementById('input-riwayat-id').value = riwayatId;
            document.getElementById('nama-verifikasi').innerText = namaPasien;

            const modal = document.getElementById('modal-pin');
            modal.classList.remove('hidden');
            setTimeout(() => { 
                modal.classList.remove('opacity-0'); 
                modal.querySelector('div').classList.remove('scale-95'); 
            }, 10);
        }
        
        function closePinModal() {
            const modal = document.getElementById('modal-pin');
            modal.classList.add('opacity-0'); 
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => { 
                modal.classList.add('hidden'); 
                
                // Pembersihan otomatis saat modal ditutup
                const pinInput = document.getElementById('input-pin-privasi');
                if (pinInput) {
                    pinInput.value = ''; 
                    pinInput.type = 'password'; 
                }
                
                const eyeIcon = document.getElementById('icon-eye-pin');
                if (eyeIcon) {
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            }, 300);
        }

        // Logika Toggle Hide/Show PIN
        function togglePinVisibility() {
            const pinInput = document.getElementById('input-pin-privasi');
            const eyeIcon = document.getElementById('icon-eye-pin');
            
            if (pinInput.type === 'password') {
                pinInput.type = 'text'; 
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash'); 
            } else {
                pinInput.type = 'password'; 
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye'); 
            }
        }

        window.onclick = function(event) {
            const modalPin = document.getElementById('modal-pin');
            if (event.target == modalPin) {
                closePinModal();
            }
        }
    </script>
</body>
</html>