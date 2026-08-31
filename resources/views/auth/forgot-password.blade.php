<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Pemulihan Akses - NephroCheck</title>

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
            background-image: radial-gradient(circle at 15% 50%, rgba(37, 99, 235, 0.05), transparent 25%),
                              radial-gradient(circle at 85% 30%, rgba(16, 185, 129, 0.05), transparent 25%);
        }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased bg-blob min-h-screen flex flex-col justify-center relative overflow-hidden">

    <!-- Latar Belakang (Blur Glow) -->
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-blue-500 rounded-full blur-[100px] opacity-20 pointer-events-none z-0"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-emerald-500 rounded-full blur-[100px] opacity-20 pointer-events-none z-0"></div>

    <!-- Tombol Kembali Pintar -->
    <div class="absolute top-6 left-6 z-20">
        <a href="{{ route('login') }}" class="text-xs md:text-sm font-bold text-slate-500 hover:text-blue-600 transition flex items-center gap-2 bg-white/50 backdrop-blur-md px-4 py-2 rounded-full border border-slate-200 shadow-sm">
            <i class="fa-solid fa-arrow-left"></i> <span class="hidden sm:inline">Kembali ke Login</span>
        </a>
    </div>

    <main class="relative z-10 w-full max-w-md mx-auto px-4" data-aos="zoom-in" data-aos-duration="800">
        <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-2xl shadow-blue-900/5 border border-slate-100 relative overflow-hidden">

            <!-- Dekorasi Kartu -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-blue-100 to-transparent rounded-bl-full opacity-50 pointer-events-none"></div>

            <!-- Header -->
            <div class="text-center mb-6 relative z-10">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 text-white w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-emerald-200 transform -rotate-3 transition duration-300 hover:rotate-0">
                    <i class="fa-solid fa-key text-2xl md:text-3xl"></i>
                </div>
                <h1 class="text-2xl font-black text-slate-900 mb-1">Pemulihan <span class="bg-gradient-to-r from-blue-600 to-emerald-500 text-gradient">Akun</span></h1>
            </div>

            <div class="mb-6 text-xs md:text-sm text-slate-500 leading-relaxed text-center relative z-10">
                Lupa kata sandi Anda?. Masukkan alamat email aktif Anda, dan sistem akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5 relative z-10">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Masukan Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-500">
                            <i class="fa-solid fa-envelope text-slate-400 group-focus-within:text-blue-600"></i>
                        </div>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="dokter@nephrocheck.id" class="w-full bg-slate-50 border border-slate-200 pl-10 pr-4 py-3.5 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm md:text-base font-medium text-slate-700 outline-none transition placeholder-slate-300">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-bold text-rose-500 ml-1" />
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-700 hover:to-emerald-600 text-white font-black text-sm md:text-base py-3.5 md:py-4 rounded-2xl shadow-lg shadow-emerald-200/50 transition transform hover:-translate-y-1 flex items-center justify-center gap-2 relative overflow-hidden overflow-group">
                        <i class="fa-solid fa-paper-plane relative z-10"></i> <span class="relative z-10">Kirim Tautan Pemulihan</span>
                    </button>
                </div>
            </form>
            
            <!-- Trust Badge Bawah -->
            <div class="mt-8 border-t border-slate-100 pt-5 flex items-center justify-center gap-2 opacity-60">
                <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                <span class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-widest">Akses Terenkripsi</span>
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