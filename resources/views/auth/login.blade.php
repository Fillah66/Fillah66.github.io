<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Portal Medis - NephroCheck</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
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
        /* Efek Glow Halus pada Input */
        .input-glow:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15), inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body class="bg-slate-50 text-black antialiased bg-blob min-h-screen flex flex-col justify-center relative overflow-hidden">

    <!-- Latar Belakang (Blur Glow) -->
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 rounded-full blur-[120px] opacity-15 pointer-events-none z-0"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-emerald-500 rounded-full blur-[120px] opacity-15 pointer-events-none z-0"></div>

    <!-- Tombol Kembali Pintar (Diperbarui agar kontras) -->
    <div class="absolute top-6 left-6 z-20">
        <a href="{{ url('/') }}" class="text-xs md:text-sm font-black text-black hover:text-blue-700 transition flex items-center gap-2 bg-white px-4 py-2.5 rounded-xl border-2 border-slate-300 hover:border-blue-400 shadow-sm">
            <i class="fa-solid fa-arrow-left text-blue-600"></i> <span class="hidden sm:inline">Kembali ke Beranda</span>
        </a>
    </div>

    <main class="relative z-10 w-full max-w-md mx-auto px-4" data-aos="zoom-in" data-aos-duration="800">
        
        <!-- PERBAIKAN 1: Box utama diberi warna gradien lembut agar tidak putih polos, dengan border yang jelas -->
        <div class="bg-gradient-to-br from-blue-50 via-white to-emerald-50 backdrop-blur-xl p-8 md:p-10 rounded-[2.5rem] shadow-2xl shadow-blue-900/10 border-2 border-blue-200/60 relative overflow-hidden">

            <!-- Dekorasi Kartu -->
            <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-blue-200/50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-emerald-200/50 to-transparent rounded-tr-full opacity-60 pointer-events-none"></div>

            <!-- Header Login -->
            <div class="text-center mb-8 relative z-10">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 text-white w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-emerald-500/20 transform -rotate-3 transition duration-300 hover:rotate-0">
                    <i class="fa-solid fa-user-doctor text-2xl md:text-3xl"></i>
                </div>
                <!-- PERBAIKAN 2: Font hitam pekat untuk keterbacaan maksimal -->
                <h1 class="text-2xl font-black text-black mb-2">Login <span class="bg-gradient-to-r from-blue-600 to-emerald-500 text-gradient">Sebagai Admin</span></h1>
                <p class="text-sm text-black font-semibold">Silahkan login sebagai admin untuk mengakses sistem manajemen.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-5 text-sm font-bold text-black bg-emerald-100 p-3 rounded-xl border-2 border-emerald-300 text-center">
                    <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i> {{ session('status') }}
                </div>
            @endif

            <!-- Formulir Laravel Auth -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5 relative z-10">
                @csrf

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-xs font-black text-black uppercase tracking-wider mb-2 ml-1">Masukan Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-600">
                            <i class="fa-solid fa-envelope text-black group-focus-within:text-blue-600 text-lg"></i>
                        </div>
                        <!-- PERBAIKAN 3: Box input putih murni (bg-white) dengan border tebal agar kontras dengan box utama -->
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="dokter@nephrocheck.id" class="input-glow w-full bg-white border-2 border-slate-300 pl-11 pr-4 py-3.5 rounded-2xl focus:border-blue-600 focus:ring-0 text-sm md:text-base font-bold text-black outline-none transition-all duration-300 placeholder-slate-500">
                    </div>
                    @error('email')
                        <p class="text-xs font-bold text-rose-600 mt-1.5 ml-1"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-xs font-black text-black uppercase tracking-wider mb-2 ml-1">Masukan Kata Sandi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-600">
                            <i class="fa-solid fa-lock text-black group-focus-within:text-blue-600 text-lg"></i>
                        </div>
                        <input id="password" type="password" name="password" required placeholder="••••••••" class="input-glow w-full bg-white border-2 border-slate-300 pl-11 pr-4 py-3.5 rounded-2xl focus:border-blue-600 focus:ring-0 text-sm md:text-base font-bold text-black outline-none transition-all duration-300 placeholder-slate-500">
                    </div>
                    @error('password')
                        <p class="text-xs font-bold text-rose-600 mt-1.5 ml-1"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Ingat Saya & Lupa Sandi -->
                <div class="flex items-center justify-between mt-4 px-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-2 border-slate-400 text-blue-600 shadow-sm focus:ring-blue-500 w-4 h-4 cursor-pointer transition">
                        <span class="ml-2 text-xs font-black text-black group-hover:text-blue-700 transition">Ingat Sesi Ini</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-xs font-black text-blue-700 hover:text-blue-900 transition bg-blue-50 px-2 py-1 rounded-lg border border-blue-200" href="{{ route('password.request') }}">
                            Lupa Sandi?
                        </a>
                    @endif
                </div>

                <!-- Tombol Submit (PERBAIKAN 4: Font putih + Efek Hover Menyala) -->
                <div class="pt-4">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-500 hover:to-emerald-400 text-white font-black text-sm md:text-base py-4 rounded-2xl shadow-lg shadow-blue-600/30 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl hover:shadow-emerald-500/60 hover:ring-4 hover:ring-emerald-500/30 flex items-center justify-center gap-2 relative overflow-hidden group border border-white/20">
                        <!-- Efek sweep cahaya saat hover -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out"></div>
                        
                        <i class="fa-solid fa-right-to-bracket relative z-10 text-white drop-shadow-md"></i> 
                        <span class="relative z-10 text-white drop-shadow-md">Masuk ke Sistem</span>
                    </button>
                </div>
            </form>
            
            <!-- Trust Badge Bawah -->
            <div class="mt-8 border-t-2 border-slate-300/50 pt-5 flex items-center justify-center gap-2">
                <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                <span class="text-[10px] md:text-xs font-black text-black uppercase tracking-widest">Koneksi Terenkripsi & Aman</span>
            </div>
        </div>
    </main>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50, duration: 600 });
    </script>
</body>
</html>