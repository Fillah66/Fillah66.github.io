<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                    <i class="fa-solid fa-gears text-sm md:text-base"></i>
                </div>
                {{ __('Aturan Fuzzy (Rule Base)') }}
            </h2>
        </div>
    </x-slot>

    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Tema latar belakang identik dengan Dashboard */
        .dashboard-bg {
            background-color: #f1f5f9;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    <div class="py-8 md:py-12 dashboard-bg min-h-screen font-jakarta overflow-x-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-2xl shadow-sm flex items-center gap-3 animate-[pulse_2s_ease-in-out_1]">
                <div class="bg-emerald-100 p-1.5 rounded-lg shrink-0">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                </div>
                <p class="font-bold text-sm mt-0.5">{{ session('success') }}</p>
            </div>
            @endif

            <!-- Notifikasi Error -->
            @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl shadow-sm flex items-center gap-3 animate-[pulse_2s_ease-in-out_1]">
                <div class="bg-rose-100 p-1.5 rounded-lg shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                </div>
                <p class="font-bold text-sm mt-0.5">{{ session('error') }}</p>
            </div>
            @endif

            <!-- ========================================================= -->
            <!-- 1. KAMUS REFERENSI MEDIS -->
            <!-- ========================================================= -->
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-indigo-500 border-x border-b border-slate-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-indigo-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
                
                <div class="p-6 md:p-8 relative z-10">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-4 mb-6 border-b border-slate-100 pb-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-book-medical"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-800">List Panduan Kriteria</h3>
                            <p class="text-sm text-slate-500">Gunakan panduan standar ini untuk memahami makna level keanggotaan sebelum meracik kombinasi Aturan Logika (Rule Base).</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($kriterias as $k)
                        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 hover:border-indigo-200 hover:shadow-md transition duration-300 group">
                            <h4 class="font-black text-slate-800 border-b border-slate-200 pb-3 mb-3 flex items-center gap-3 leading-tight">
                                <span class="bg-slate-800 text-white text-[10px] px-2.5 py-1 rounded-md shadow-sm">{{ $k->kode_gejala }}</span> 
                                <span class="group-hover:text-indigo-600 transition">{{ $k->nama_gejala }}</span>
                            </h4>
                            
                            <ul class="text-xs text-slate-600 space-y-3 mt-4">
                                @if($k->kode_gejala == 'G01')
                                    <li class="flex items-start gap-2"><span class="font-black text-emerald-600 w-16 bg-emerald-50 px-2 py-0.5 rounded text-center shrink-0">RENDAH</span> <span>Gaya hidup aman, tanpa riwayat penyakit parah.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-amber-600 w-16 bg-amber-50 px-2 py-0.5 rounded text-center shrink-0">SEDANG</span> <span>Risiko minor seperti genetik / konsumsi obat rutin.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-rose-600 w-16 bg-rose-50 px-2 py-0.5 rounded text-center shrink-0">TINGGI</span> <span>Memiliki Diabetes / Hipertensi aktif secara medis.</span></li>
                                @elseif($k->kode_gejala == 'G02')
                                    <li class="flex items-start gap-2"><span class="font-black text-emerald-600 w-16 bg-emerald-50 px-2 py-0.5 rounded text-center shrink-0">RENDAH</span> <span>Urin normal, lancar, jernih. Tidak ada bengkak.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-amber-600 w-16 bg-amber-50 px-2 py-0.5 rounded text-center shrink-0">SEDANG</span> <span>Sering kencing di malam hari, jumlah urin menurun.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-rose-600 w-16 bg-rose-50 px-2 py-0.5 rounded text-center shrink-0">TINGGI</span> <span>Urin berbusa lebat terus menerus / kaki bengkak.</span></li>
                                @elseif($k->kode_gejala == 'G03')
                                    <li class="flex items-start gap-2"><span class="font-black text-emerald-600 w-16 bg-emerald-50 px-2 py-0.5 rounded text-center shrink-0">RENDAH</span> <span>Bugar, olahraga rutin, tidak ada keluhan fisik.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-amber-600 w-16 bg-amber-50 px-2 py-0.5 rounded text-center shrink-0">SEDANG</span> <span>Kurang olahraga, sering konsumsi manis/garam.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-rose-600 w-16 bg-rose-50 px-2 py-0.5 rounded text-center shrink-0">TINGGI</span> <span>Sering sakit kepala/fatigue parah, perokok aktif berat.</span></li>
                                @else
                                    <li class="flex items-start gap-2"><span class="font-black text-emerald-600 w-16 bg-emerald-50 px-2 py-0.5 rounded text-center shrink-0">RENDAH</span> <span>Intensitas keluhan sangat rendah/normal.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-amber-600 w-16 bg-amber-50 px-2 py-0.5 rounded text-center shrink-0">SEDANG</span> <span>Intensitas keluhan menengah/sedang.</span></li>
                                    <li class="flex items-start gap-2"><span class="font-black text-rose-600 w-16 bg-rose-50 px-2 py-0.5 rounded text-center shrink-0">TINGGI</span> <span>Intensitas keluhan sangat tinggi dan parah.</span></li>
                                @endif
                            </ul>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 2. FORM TAMBAH ATURAN BARU -->
            <!-- ========================================================= -->
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-blue-500 border-x border-b border-slate-100 p-6 md:p-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
                
                <h3 class="text-lg font-black text-slate-800 mb-6 border-b border-slate-100 pb-3 flex items-center gap-2 relative z-10">
                    <i class="fa-solid fa-plus-circle text-blue-500"></i> Buat Kombinasi Aturan Baru
                </h3>
                
                <form action="{{ route('admin.aturan.store') }}" method="POST" class="relative z-10">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-end">
                        
                        <!-- Kondisi IF (Kriteria) -->
                        @foreach($kriterias as $k)
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1 truncate" title="{{ $k->nama_gejala }}">IF {{ $k->kode_gejala }}</label>
                            <select name="kondisi[{{ $k->kode_gejala }}]" required class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none transition shadow-inner">
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>
                        @endforeach
                        
                        <!-- Kondisi THEN (Hasil Z) -->
                        <div class="lg:col-span-1">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">THEN Keputusan (Z)</label>
                            <select name="hasil_sugeno" required class="w-full bg-blue-50 border border-blue-200 rounded-xl py-3 px-4 text-sm font-black text-blue-700 focus:ring-2 focus:ring-blue-500 outline-none transition shadow-sm">
                                <option value="20" class="text-emerald-600">Risiko Rendah (Z=20)</option>
                                <option value="50" class="text-amber-600">Risiko Sedang (Z=50)</option>
                                <option value="100" class="text-rose-600">Risiko Tinggi (Z=100)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
                        <button type="submit" class="w-full sm:w-auto bg-slate-800 hover:bg-slate-900 text-white font-bold px-8 py-3.5 rounded-xl shadow-lg shadow-slate-200 transition transform hover:-translate-y-1 flex items-center justify-center gap-2 text-sm">
                            <i class="fa-solid fa-save"></i> Tambah Aturan Baru
                        </button>
                    </div>
                </form>
            </div>

            <!-- ========================================================= -->
            <!-- 3. DAFTAR ATURAN (RULE BASE) -->
            <!-- ========================================================= -->
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-emerald-500 border-x border-b border-slate-100 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-slate-100 bg-white flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-code-branch text-emerald-500"></i> List Aturan Fuzzy
                    </h3>
                    <div class="bg-emerald-50 border border-emerald-100 px-4 py-2 rounded-xl text-xs font-bold text-emerald-700 shadow-sm flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i> Info: Anda hanya dapat merubah Output/Keputusan (Z).
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest border-b border-slate-200">
                                <th class="p-5 font-bold text-center w-20">Rule ID</th>
                                
                                @foreach($kriterias as $k)
                                <th class="p-5 font-bold text-center" title="{{ $k->nama_gejala }}">{{ $k->kode_gejala }}</th>
                                @endforeach
                                
                                <th class="p-5 font-bold text-center bg-emerald-50/50 w-48">Keputusan Final (Z)</th>
                                <th class="p-5 font-bold text-center w-32">Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            @php 
                                function getBadgeColor($level) {
                                    if($level == 'Rendah') return 'bg-emerald-50 text-emerald-600 border-emerald-200 shadow-sm';
                                    if($level == 'Sedang') return 'bg-amber-50 text-amber-600 border-amber-200 shadow-sm';
                                    if($level == 'Tinggi') return 'bg-rose-50 text-rose-600 border-rose-200 shadow-sm';
                                    return 'bg-slate-50 text-slate-400 border-slate-200';
                                }
                            @endphp

                            @forelse($aturans as $index => $aturan)
                            @php 
                                $kondisi = is_string($aturan->kondisi_if) ? json_decode($aturan->kondisi_if, true) : $aturan->kondisi_if;
                            @endphp
                            
                            <tr class="hover:bg-slate-50/50 transition duration-200 group">
                                <td class="p-5 text-center font-black text-slate-400">R{{ $index + 1 }}</td>
                                
                                @foreach($kriterias as $k)
                                <td class="p-5 text-center">
                                    <span class="px-3.5 py-1.5 rounded-lg text-[11px] font-black tracking-wide border inline-block min-w-[70px] {{ getBadgeColor($kondisi[$k->kode_gejala] ?? '') }}">
                                        {{ $kondisi[$k->kode_gejala] ?? '-' }}
                                    </span>
                                </td>
                                @endforeach

                                <td class="p-5 bg-emerald-50/20 border-l border-slate-100">
                                    <form action="{{ route('admin.aturan.update', $aturan->id) }}" method="POST" class="flex flex-col xl:flex-row items-center justify-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="hasil_sugeno" class="w-full bg-white border border-slate-200 rounded-xl shadow-sm py-2 px-2 text-xs font-black outline-none focus:ring-2 focus:ring-emerald-500 transition" 
                                            @if($aturan->hasil_sugeno == 100) style="color: #e11d48;" @elseif($aturan->hasil_sugeno == 50) style="color: #d97706;" @else style="color: #059669;" @endif>
                                            <option value="20" class="text-emerald-600" {{ $aturan->hasil_sugeno == 20 ? 'selected' : '' }}>Z=20 (Aman)</option>
                                            <option value="50" class="text-amber-600" {{ $aturan->hasil_sugeno == 50 ? 'selected' : '' }}>Z=50 (Awas)</option>
                                            <option value="100" class="text-rose-600" {{ $aturan->hasil_sugeno == 100 ? 'selected' : '' }}>Z=100 (Bahaya)</option>
                                        </select>
                                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white w-full xl:w-auto px-3 py-2 rounded-xl text-[10px] uppercase tracking-wider font-bold transition shadow-sm" title="Simpan Perubahan Z">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                
                                <td class="p-5 text-center border-l border-slate-100">
                                    <form action="{{ route('admin.aturan.destroy', $aturan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mencabut Aturan Logika ini dari sistem?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 text-rose-500 border border-rose-100 hover:bg-rose-500 hover:text-white w-10 h-10 rounded-xl transition flex items-center justify-center mx-auto shadow-sm" title="Hapus Aturan">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ count($kriterias) + 3 }}" class="p-10 text-center text-slate-400">
                                    <i class="fa-solid fa-code-branch text-4xl mb-3 opacity-30"></i>
                                    <p class="text-sm font-medium">Belum ada matriks aturan yang diracik.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>