<nav x-data="{ open: false, isCollapsed: JSON.parse(localStorage.getItem('sidebarCollapsed') || 'false') }" 
     :class="isCollapsed ? 'collapsed relative z-50' : 'expanded relative z-50'">
    
    <!-- CSS Pintar untuk menggeser konten utama (Header & Main) saat di Laptop/Desktop -->
    <style>
        /* Menyembunyikan scrollbar pada sidebar agar terlihat bersih */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Animasi peregangan halaman secara dinamis */
        @media (min-width: 1024px) {
            nav.expanded ~ header, nav.expanded ~ main { 
                margin-left: 17rem !important; 
                transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            }
            nav.collapsed ~ header, nav.collapsed ~ main { 
                margin-left: 5rem !important; /* 5rem setara w-20 di tailwind */
                transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            }
        }
    </style>

    <!-- TOP NAVBAR KHUSUS MOBILE (HP) -->
    <!-- Hanya muncul di layar kecil, sebagai penahan tombol Hamburger -->
    <div class="lg:hidden bg-slate-900 border-b border-slate-800 shadow-sm sticky top-0 z-40 w-full h-16 flex items-center justify-between px-4 sm:px-6 transition-all">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group">
            <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-1.5 rounded-lg text-white shadow-md shadow-emerald-500/30">
                <i class="fa-solid fa-notes-medical text-sm"></i>
            </div>
            <span class="font-extrabold text-lg tracking-tight text-white">Check<span class="text-blue-400">Ginjal</span></span>
        </a>
        
        <button @click="open = !open" class="text-slate-400 hover:text-white focus:outline-none p-2 bg-slate-800 rounded-lg border border-slate-700 transition">
            <i class="fa-solid fa-bars text-lg" x-show="!open"></i>
            <i class="fa-solid fa-xmark text-lg" x-show="open" style="display: none;"></i>
        </button>
    </div>

    <!-- OVERLAY GELAP KHUSUS MOBILE -->
    <div x-show="open" 
         x-transition:enter="transition-opacity ease-linear duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition-opacity ease-linear duration-300" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm lg:hidden z-40" 
         @click="open = false" 
         style="display: none;">
    </div>

    <!-- SIDEBAR UTAMA (Kiri Layar) -->
    <div :class="[open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', isCollapsed ? 'lg:w-20' : 'lg:w-[17rem]']" 
         class="fixed inset-y-0 left-0 bg-slate-900 border-r border-slate-800 shadow-2xl z-50 transform transition-all duration-300 ease-in-out flex flex-col h-screen w-[17rem]">
        
        <!-- Sidebar Header (Logo) Beralih Fungsi Menjadi Tombol Collapse -->
        <!-- Menambahkan @click dan cursor-pointer agar area ini bisa diklik untuk toggle -->
        <div @click="isCollapsed = !isCollapsed; localStorage.setItem('sidebarCollapsed', isCollapsed)" 
             class="h-20 flex items-center border-b border-slate-800 shrink-0 transition-all duration-300 cursor-pointer hover:bg-slate-800/50" 
             :class="isCollapsed ? 'justify-center px-0' : 'px-6'"
             title="Klik untuk mengecilkan/memperbesar menu">
            
            <!-- Link ke dashboard dihambat khusus di area logo (desktop) agar tidak ter-click saat collapse -->
            <div class="flex items-center group w-full" :class="isCollapsed ? 'justify-center' : 'gap-3'">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2.5 rounded-xl text-white shadow-lg shadow-emerald-500/30 transform group-hover:scale-105 transition shrink-0">
                    <i class="fa-solid fa-notes-medical text-xl"></i>
                </div>
                <span x-show="!isCollapsed" class="font-extrabold text-2xl tracking-tight text-white transition-opacity duration-300">Check<span class="text-blue-500">Ginjal</span></span>
            </div>
        </div>

        <!-- Sidebar Links (Menu Navigasi) -->
        <div class="flex-1 overflow-y-auto py-8 px-4 space-y-2 hide-scrollbar relative">
            
            <p x-show="!isCollapsed" class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4 px-2 transition-opacity duration-300">Menu Utama</p>

            @php
                $linkClass = "relative flex items-center rounded-2xl font-bold text-sm transition-all duration-300 group ";
                $activeClass = "bg-gradient-to-r from-blue-600 to-emerald-500 text-white shadow-lg shadow-blue-900/50 border border-transparent";
                $inactiveClass = "text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent hover:border-slate-700";
            @endphp

            <!-- Menu: Dasbor -->
            <a href="{{ route('admin.dashboard') }}" class="{{ $linkClass }} {{ request()->routeIs('admin.dashboard', 'dashboard') ? $activeClass : $inactiveClass }}" :class="isCollapsed ? 'justify-center p-3' : 'px-4 py-3.5 gap-3'">
                <i class="fa-solid fa-chart-pie w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.dashboard', 'dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                <span x-show="!isCollapsed" class="truncate transition-opacity duration-300">Dasboard Admin</span>
                
                <!-- Tooltip saat Collapsed -->
                <span x-show="isCollapsed" class="absolute left-14 bg-slate-800 border border-slate-700 text-white text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                    Dasboard Admin
                </span>
            </a>

            <!-- Menu: Kuesioner -->
            <a href="{{ route('admin.kuesioner.index') }}" class="{{ $linkClass }} {{ request()->routeIs('admin.kuesioner.*') ? $activeClass : $inactiveClass }}" :class="isCollapsed ? 'justify-center p-3' : 'px-4 py-3.5 gap-3'">
                <i class="fa-solid fa-list-check w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.kuesioner.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                <span x-show="!isCollapsed" class="truncate transition-opacity duration-300">Kuesioner & Bobot</span>
                
                <span x-show="isCollapsed" class="absolute left-14 bg-slate-800 border border-slate-700 text-white text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                    Kuesioner & Bobot
                </span>
            </a>

            <!-- Menu: Logika Aturan -->
            <a href="{{ route('admin.aturan.index') }}" class="{{ $linkClass }} {{ request()->routeIs('admin.aturan.*') ? $activeClass : $inactiveClass }}" :class="isCollapsed ? 'justify-center p-3' : 'px-4 py-3.5 gap-3'">
                <i class="fa-solid fa-gears w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.aturan.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                <span x-show="!isCollapsed" class="truncate transition-opacity duration-300">Aturan Fuzzy</span>

                <span x-show="isCollapsed" class="absolute left-14 bg-slate-800 border border-slate-700 text-white text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                    Aturan Fuzzy
                </span>
            </a>

            <!-- Menu: Solusi & Rekomendasi -->
            <a href="{{ route('admin.solusi.index') }}" class="{{ $linkClass }} {{ request()->routeIs('admin.solusi.*') ? $activeClass : $inactiveClass }}" :class="isCollapsed ? 'justify-center p-3' : 'px-4 py-3.5 gap-3'">
                <i class="fa-solid fa-file-prescription w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.solusi.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                <span x-show="!isCollapsed" class="truncate transition-opacity duration-300">Output Rekomendasi</span>

                <span x-show="isCollapsed" class="absolute left-14 bg-slate-800 border border-slate-700 text-white text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                    Output Rekomendasi
                </span>
            </a>

            <!-- Menu: Riwayat -->
            <a href="{{ route('admin.riwayat.index') }}" class="{{ $linkClass }} {{ request()->routeIs('admin.riwayat.*') ? $activeClass : $inactiveClass }}" :class="isCollapsed ? 'justify-center p-3' : 'px-4 py-3.5 gap-3'">
                <i class="fa-solid fa-folder-open w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.riwayat.*') ? 'text-white' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                <span x-show="!isCollapsed" class="truncate transition-opacity duration-300">Riwayat Evaluasi</span>

                <span x-show="isCollapsed" class="absolute left-14 bg-slate-800 border border-slate-700 text-white text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                    Riwayat Evaluasi
                </span>
            </a>

        </div>

        <!-- Sidebar Footer (Profile & Logout) -->
        <div class="border-t border-slate-800 bg-slate-900/50 shrink-0 transition-all duration-300" :class="isCollapsed ? 'p-2 flex flex-col items-center' : 'p-4'">
            <div class="flex flex-col gap-2 w-full">
                
                <!-- Tombol Pengaturan Profil -->
                <a href="{{ route('profile.edit') }}" class="relative flex items-center rounded-2xl bg-slate-800/50 hover:bg-slate-800 transition group border border-slate-800 hover:border-slate-700 w-full" :class="isCollapsed ? 'p-2 justify-center' : 'p-3 gap-3'">
                    <div class="w-10 h-10 bg-gradient-to-tr from-blue-700 to-slate-800 rounded-full flex items-center justify-center text-white shrink-0 group-hover:from-blue-600 group-hover:to-emerald-500 transition shadow-inner">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <div x-show="!isCollapsed" class="overflow-hidden transition-opacity duration-300">
                        <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-400 truncate"><i class="fa-solid fa-shield-halved text-emerald-500 mr-1"></i>Administrator</p>
                    </div>

                    <!-- Tooltip Profil -->
                    <span x-show="isCollapsed" class="absolute left-14 bg-slate-800 border border-slate-700 text-white text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                        Pengaturan Profil
                    </span>
                </a>

                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}" class="mt-1 w-full">
                    @csrf
                    <button type="submit" class="relative w-full flex items-center justify-center rounded-xl font-bold text-[11px] uppercase tracking-wider text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition border border-transparent hover:border-rose-500/20 group" :class="isCollapsed ? 'py-3 px-0' : 'px-4 py-3 gap-2'">
                        <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i> 
                        <span x-show="!isCollapsed" class="transition-opacity duration-300">Akhiri Sesi</span>
                        
                        <!-- Tooltip Logout -->
                        <span x-show="isCollapsed" class="absolute left-12 bg-rose-900 border border-rose-800 text-rose-100 text-[11px] px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-300 whitespace-nowrap z-50 shadow-lg" style="display: none;">
                            Keluar Sistem
                        </span>
                    </button>
                </form>

            </div>
        </div>

    </div>
</nav>