<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-3">
            <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                <i class="fa-solid fa-user-doctor text-sm md:text-base"></i>
            </div>
            {{ __('Pengaturan Akun') }}
        </h2>
    </x-slot>

    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

    <div class="py-8 md:py-12 bg-slate-50 min-h-screen font-jakarta">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 md:space-y-10">
            
            <!-- INFORMASI IDENTITAS -->
            <div class="bg-white p-6 md:p-10 shadow-xl shadow-blue-900/5 rounded-[2rem] md:rounded-[2.5rem] border border-slate-100 relative overflow-hidden">
                <!-- Dekorasi Background -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
                
                <header class="mb-8 relative z-10 border-b border-slate-100 pb-5 flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                    <div>
                        <h2 class="text-lg md:text-xl font-black text-slate-800">
                            Informasi <span class="bg-gradient-to-r from-blue-600 to-emerald-500 text-gradient">Identitas</span>
                        </h2>
                        <p class="mt-1 text-xs md:text-sm text-slate-500">
                            Perbarui nama lengkap, dan alamat email aktif Anda.
                        </p>
                    </div>
                </header>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-6 relative z-10">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Input Nama -->
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Nama</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-500">
                                    <i class="fa-solid fa-user-md text-slate-400 group-focus-within:text-blue-600"></i>
                                </div>
                                <input id="name" name="name" type="text" class="w-full bg-slate-50 border border-slate-200 pl-11 pr-4 py-3.5 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm md:text-base font-medium text-slate-700 outline-none transition" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            </div>
                            <x-input-error class="mt-2 text-xs font-bold text-rose-500 ml-1" :messages="$errors->get('name')" />
                        </div>

                        <!-- Input Email -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Email Aktif</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-blue-500">
                                    <i class="fa-solid fa-envelope text-slate-400 group-focus-within:text-blue-600"></i>
                                </div>
                                <input id="email" name="email" type="email" class="w-full bg-slate-50 border border-slate-200 pl-11 pr-4 py-3.5 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm md:text-base font-medium text-slate-700 outline-none transition" :value="old('email', $user->email)" required autocomplete="username" />
                            </div>
                            <x-input-error class="mt-2 text-xs font-bold text-rose-500 ml-1" :messages="$errors->get('email')" />

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="mt-3">
                                    <p class="text-xs text-slate-600 bg-amber-50 border border-amber-200 p-3 rounded-xl">
                                        {{ __('Email Anda belum diverifikasi.') }}

                                        <button form="send-verification" class="font-bold text-blue-600 hover:text-blue-800 transition underline mt-1">
                                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                                        </button>
                                    </p>

                                    @if (session('status') === 'verification-link-sent')
                                        <p class="mt-2 font-bold text-xs text-emerald-600 flex items-center gap-1">
                                            <i class="fa-solid fa-check-circle"></i> {{ __('Tautan verifikasi baru telah dikirim.') }}
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit" class="bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-700 hover:to-emerald-600 text-white font-black py-3.5 px-8 rounded-2xl shadow-lg shadow-emerald-200/50 transition transform hover:-translate-y-1 flex items-center gap-2 text-sm md:text-base w-full md:w-auto justify-center">
                            <i class="fa-solid fa-save"></i> Simpan Profil
                        </button>

                        @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-emerald-600 flex items-center gap-1 bg-emerald-50 px-4 py-2 rounded-xl">
                                <i class="fa-solid fa-check"></i> Tersimpan
                            </p>
                        @endif
                    </div>
                </form>
            </div>

            <!-- PEMBARUAN KATA SANDI -->
            <div class="bg-white p-6 md:p-10 shadow-xl shadow-blue-900/5 rounded-[2rem] md:rounded-[2.5rem] border border-slate-100 relative overflow-hidden">
                <!-- Dekorasi Background -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-emerald-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>

                <header class="mb-8 relative z-10 border-b border-slate-100 pb-5 flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h2 class="text-lg md:text-xl font-black text-slate-800">
                            Informasi <span class="bg-gradient-to-r from-emerald-500 to-blue-600 text-gradient">Keamanan</span>
                        </h2>
                        <p class="mt-1 text-xs md:text-sm text-slate-500">
                            Gunakan kata sandi yang panjang dan acak untuk menjaga keamanan.
                        </p>
                    </div>
                </header>

                <form method="post" action="{{ route('password.update') }}" class="space-y-6 relative z-10">
                    @csrf
                    @method('put')

                    <!-- Kata Sandi Saat Ini -->
                    <div>
                        <label for="update_password_current_password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Kata Sandi Saat Ini</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-emerald-500">
                                <i class="fa-solid fa-unlock-keyhole text-slate-400 group-focus-within:text-emerald-600"></i>
                            </div>
                            <input id="update_password_current_password" name="current_password" type="password" class="w-full bg-slate-50 border border-slate-200 pl-11 pr-4 py-3.5 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm md:text-base font-medium text-slate-700 outline-none transition placeholder-slate-300" placeholder="••••••••" autocomplete="current-password" />
                        </div>
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-xs font-bold text-rose-500 ml-1" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kata Sandi Baru -->
                        <div>
                            <label for="update_password_password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Kata Sandi Baru</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-emerald-500">
                                    <i class="fa-solid fa-lock text-slate-400 group-focus-within:text-emerald-600"></i>
                                </div>
                                <input id="update_password_password" name="password" type="password" class="w-full bg-slate-50 border border-slate-200 pl-11 pr-4 py-3.5 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm md:text-base font-medium text-slate-700 outline-none transition placeholder-slate-300" placeholder="••••••••" autocomplete="new-password" />
                            </div>
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-xs font-bold text-rose-500 ml-1" />
                        </div>

                        <!-- Konfirmasi Kata Sandi Baru -->
                        <div>
                            <label for="update_password_password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Konfirmasi Kata Sandi</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition group-focus-within:text-emerald-500">
                                    <i class="fa-solid fa-circle-check text-slate-400 group-focus-within:text-emerald-600"></i>
                                </div>
                                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full bg-slate-50 border border-slate-200 pl-11 pr-4 py-3.5 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm md:text-base font-medium text-slate-700 outline-none transition placeholder-slate-300" placeholder="••••••••" autocomplete="new-password" />
                            </div>
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-xs font-bold text-rose-500 ml-1" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-black py-3.5 px-8 rounded-2xl shadow-lg shadow-slate-200 transition transform hover:-translate-y-1 flex items-center gap-2 text-sm md:text-base w-full md:w-auto justify-center">
                            <i class="fa-solid fa-key"></i> Perbarui Sandi
                        </button>

                        @if (session('status') === 'password-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-emerald-600 flex items-center gap-1 bg-emerald-50 px-4 py-2 rounded-xl">
                                <i class="fa-solid fa-check"></i> Diperbarui
                            </p>
                        @endif
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</x-app-layout>