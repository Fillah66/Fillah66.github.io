<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="bg-gradient-to-tr from-emerald-500 to-blue-600 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                    <i class="fa-solid fa-file-prescription text-sm md:text-base"></i>
                </div>
                {{ __('Output Rekomendasi') }}
            </h2>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Tema latar belakang identik dengan Dashboard & Aturan */
        .dashboard-bg {
            background-color: #f1f5f9;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    <div class="py-8 md:py-12 dashboard-bg min-h-screen font-jakarta overflow-x-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 md:space-y-8">
            
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-2xl shadow-sm flex items-center gap-3 animate-[pulse_2s_ease-in-out_1]">
                <div class="bg-emerald-100 p-1.5 rounded-lg shrink-0">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                </div>
                <p class="font-bold text-sm mt-0.5">{{ session('success') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl shadow-sm flex items-start gap-3">
                <div class="bg-rose-100 p-1.5 rounded-lg shrink-0 mt-0.5">
                    <i class="fa-solid fa-circle-xmark text-rose-600"></i>
                </div>
                <div>
                    <p class="font-bold text-sm">Gagal Menyimpan Data!</p>
                    <ul class="text-xs list-disc list-inside mt-1 ml-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-xl shadow-slate-900/10 rounded-[2rem] flex flex-col md:flex-row items-start md:items-center gap-5 relative overflow-hidden border border-slate-700">
                <i class="fa-solid fa-laptop-medical absolute -right-4 -bottom-4 text-7xl text-slate-700 opacity-30 transform -rotate-12"></i>
                
                <div class="bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 w-14 h-14 rounded-2xl flex items-center justify-center text-2xl shrink-0 shadow-inner relative z-10">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-lg font-black text-white mb-1">Manajemen Output Keputusan Klinis</h3>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-4xl text-justify">Atur teks rekomendasi tindakan medis dan perawatan mandiri yang akan dicetak pada Sertifikat Skrining pasien. Algoritma sistem pakar akan secara otomatis mencocokkan hasil skor pasien berdasarkan rentang <b>Batas Minimal</b> hingga <b>Batas Maksimal</b> yang Anda tentukan.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 md:gap-8">
                
                <div class="bg-white p-6 md:p-8 shadow-xl shadow-slate-200/40 rounded-[2rem] border-t-4 border-emerald-500 border-x border-b border-slate-100 h-fit xl:sticky xl:top-24 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-emerald-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>

                    <h3 class="text-lg font-black text-slate-800 mb-5 border-b border-slate-100 pb-3 flex items-center gap-2 relative z-10">
                        <i class="fa-solid fa-plus-circle text-emerald-500"></i> Buat Rekomendasi Baru
                    </h3>
                    
                    <form action="{{ route('admin.solusi.store') }}" method="POST" class="space-y-5 relative z-10">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-black-500 uppercase tracking-wider mb-2 ml-1">Nama Keputusan (Status)</label>
                            <input type="text" name="nama_keputusan" required placeholder="Contoh: Risiko Tinggi" class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500 outline-none text-slate-700 font-bold transition shadow-inner">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-black-500 uppercase tracking-wider mb-2 ml-1">Batas Min (Skor)</label>
                                <input type="number" step="0.01" name="batas_minimal" required placeholder="Contoh: 75" class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500 outline-none text-emerald-600 font-black text-center transition shadow-inner">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-black-500 uppercase tracking-wider mb-2 ml-1">Batas Max (Skor)</label>
                                <input type="number" step="0.01" name="batas_maksimal" required placeholder="Contoh: 100" class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500 outline-none text-rose-600 font-black text-center transition shadow-inner">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-black-500 uppercase tracking-wider mb-2 ml-1">Warna Lencana Peringatan</label>
                            <select name="warna_alert" required class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500 outline-none font-bold transition shadow-inner">
                                <option value="green" class="text-emerald-600">Hijau (Aman / Normal)</option>
                                <option value="yellow" class="text-amber-600">Kuning (Gejala Awal)</option>
                                <option value="orange" class="text-orange-600">Oranye (Pemantauan)</option>
                                <option value="red" class="text-red-600">Merah (Waspada Tinggi)</option>
                                <option value="rose" class="text-rose-600">Merah Gelap (Kritis/Bahaya)</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-black-500 uppercase tracking-wider mb-2 ml-1">Rekomendasi Medis / Klinis</label>
                            <textarea name="rek_klinis" required rows="3" placeholder="Saran rujukan fasilitas kesehatan..." class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500 outline-none text-black-100 transition resize-none leading-relaxed shadow-inner"></textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-black-500 uppercase tracking-wider mb-2 ml-1">Rekomendasi Perawatan Mandiri</label>
                            <textarea name="rek_mandiri" required rows="3" placeholder="Saran diet dan gaya hidup..." class="w-full bg-slate-50 border border-slate-200 hover:bg-white rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-emerald-500 outline-none text-black-600 transition resize-none leading-relaxed shadow-inner"></textarea>
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white text-sm font-black py-3.5 rounded-xl shadow-lg shadow-slate-300 transition transform hover:-translate-y-1 flex justify-center items-center gap-2">
                                <i class="fa-solid fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="xl:col-span-2 space-y-6">
                    @forelse($solusis ?? \App\Models\SolusiFuzzy::orderBy('batas_minimal', 'desc')->get() as $solusi)
                    
                    @php
                        $bgTheme = '';
                        $borderColor = '';
                        $iconColor = '';
                        $badgeColor = '';
                        $btnColor = '';
                        $blobColor = '';
                        $ringColor = '';

                        if($solusi->warna_alert == 'rose') {
                            $bgTheme = 'from-white to-rose-50/80';
                            $borderColor = 'border-rose-500 border-y-rose-100 border-r-rose-100';
                            $iconColor = 'text-rose-500';
                            $badgeColor = 'bg-rose-100 text-rose-700';
                            $btnColor = 'bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700 shadow-rose-200/50';
                            $blobColor = 'from-rose-100';
                            $ringColor = 'focus:ring-rose-500';
                        } elseif($solusi->warna_alert == 'red') {
                            $bgTheme = 'from-white to-red-50/80';
                            $borderColor = 'border-red-500 border-y-red-100 border-r-red-100';
                            $iconColor = 'text-red-500';
                            $badgeColor = 'bg-red-100 text-red-700';
                            $btnColor = 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 shadow-red-200/50';
                            $blobColor = 'from-red-100';
                            $ringColor = 'focus:ring-red-500';
                        } elseif($solusi->warna_alert == 'orange') {
                            $bgTheme = 'from-white to-orange-50/80';
                            $borderColor = 'border-orange-500 border-y-orange-100 border-r-orange-100';
                            $iconColor = 'text-orange-500';
                            $badgeColor = 'bg-orange-100 text-orange-700';
                            $btnColor = 'bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 shadow-orange-200/50';
                            $blobColor = 'from-orange-100';
                            $ringColor = 'focus:ring-orange-500';
                        } elseif($solusi->warna_alert == 'yellow') {
                            $bgTheme = 'from-white to-amber-50/80';
                            $borderColor = 'border-amber-500 border-y-amber-100 border-r-amber-100';
                            $iconColor = 'text-amber-500';
                            $badgeColor = 'bg-amber-100 text-amber-700';
                            $btnColor = 'bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 shadow-amber-200/50';
                            $blobColor = 'from-amber-100';
                            $ringColor = 'focus:ring-amber-500';
                        } else {
                            $bgTheme = 'from-white to-emerald-50/80';
                            $borderColor = 'border-emerald-500 border-y-emerald-100 border-r-emerald-100';
                            $iconColor = 'text-emerald-500';
                            $badgeColor = 'bg-emerald-100 text-emerald-700';
                            $btnColor = 'bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 shadow-emerald-200/50';
                            $blobColor = 'from-emerald-100';
                            $ringColor = 'focus:ring-emerald-500';
                        }
                    @endphp

                    <div class="bg-gradient-to-br {{ $bgTheme }} p-6 md:p-8 shadow-xl shadow-slate-200/40 rounded-[2rem] border-l-8 {{ $borderColor }} hover:shadow-2xl transition duration-300 relative overflow-hidden group">
                        
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl {{ $blobColor }} to-transparent rounded-bl-full opacity-60 pointer-events-none transition duration-500 group-hover:scale-110"></div>
                        
                        <form action="{{ route('admin.solusi.update', $solusi->id) }}" method="POST" class="relative z-10">
                            @csrf @method('PUT')
                            
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3 border-b border-white pb-4">
                                <h3 class="text-base md:text-lg font-black text-slate-800 flex items-center gap-2">
                                    <i class="fa-solid fa-pen-to-square opacity-60 {{ $iconColor }} group-hover:opacity-100 transition"></i> Edit Rekomendasi
                                </h3>
                                <span class="{{ $badgeColor }} text-[10px] md:text-xs font-black px-4 py-1.5 rounded-full shadow-sm">
                                    Rentang Skor: {{ $solusi->batas_minimal }} s/d {{ $solusi->batas_maksimal ?? '100' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
                                <div>
                                    <label class="block text-[10px] font-bold text-black-400 uppercase tracking-widest mb-1.5 ml-1">Status Keputusan</label>
                                    <input type="text" name="nama_keputusan" value="{{ $solusi->nama_keputusan }}" required class="w-full bg-white border border-black shadow-sm hover:border-slate-600 rounded-xl px-4 py-3 text-sm font-black text-slate-700 focus:ring-2 {{ $ringColor }} outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-black-400 uppercase tracking-widest mb-1.5 ml-1">Batas Minimal</label>
                                    <input type="number" step="0.01" name="batas_minimal" value="{{ $solusi->batas_minimal }}" required class="w-full bg-white border border-black shadow-sm hover:border-slate-600 rounded-xl px-4 py-3 text-sm font-black text-center text-emerald-600 focus:ring-2 {{ $ringColor }} outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-black-400 uppercase tracking-widest mb-1.5 ml-1">Batas Maksimal</label>
                                    <input type="number" step="0.01" name="batas_maksimal" value="{{ $solusi->batas_maksimal ?? 100 }}" required class="w-full bg-white border border-black shadow-sm hover:border-slate-600 rounded-xl px-4 py-3 text-sm font-black text-center text-rose-600 focus:ring-2 {{ $ringColor }} outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-black-400 uppercase tracking-widest mb-1.5 ml-1">Warna Lencana</label>
                                    <select name="warna_alert" required class="w-full bg-white border border-black shadow-sm hover:border-slate-600 rounded-xl px-4 py-3 text-sm font-bold focus:ring-2 {{ $ringColor }} outline-none transition">
                                        <option value="green" {{ $solusi->warna_alert == 'green' ? 'selected' : '' }} class="text-emerald-600">Hijau</option>
                                        <option value="yellow" {{ $solusi->warna_alert == 'yellow' ? 'selected' : '' }} class="text-amber-600">Kuning</option>
                                        <option value="orange" {{ $solusi->warna_alert == 'orange' ? 'selected' : '' }} class="text-orange-600">Oranye</option>
                                        <option value="red" {{ $solusi->warna_alert == 'red' ? 'selected' : '' }} class="text-rose-500">Merah</option>
                                        <option value="rose" {{ $solusi->warna_alert == 'rose' ? 'selected' : '' }} class="text-rose-700">Merah Gelap</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-5 mb-8">
                                <div>
                                    <label class="block text-[10px] font-bold text-black-400 uppercase tracking-widest mb-1.5 ml-1">Rekomendasi Klinis (Tindakan Medis)</label>
                                    <textarea name="rek_klinis" required rows="3" class="w-full bg-white border border-black shadow-sm hover:border-slate-600 rounded-xl px-4 py-3 text-xs md:text-sm text-black-600 focus:ring-2 {{ $ringColor }} outline-none transition leading-relaxed resize-none">{{ $solusi->rek_klinis }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-black-400 uppercase tracking-widest mb-1.5 ml-1">Rekomendasi Perawatan Mandiri</label>
                                    <textarea name="rek_mandiri" required rows="3" class="w-full bg-white border border-black shadow-sm hover:border-slate-600 rounded-xl px-4 py-3 text-xs md:text-sm text-black-600 focus:ring-2 {{ $ringColor }} outline-none transition leading-relaxed resize-none">{{ $solusi->rek_mandiri }}</textarea>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-5 border-t border-white/60">
                                <button type="submit" class="w-full sm:w-auto {{ $btnColor }} text-white text-sm font-bold px-8 py-3 rounded-xl shadow-lg transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-save"></i> Perbarui Data
                                </button>
                                
                                <button type="button" onclick="document.getElementById('form-delete-{{ $solusi->id }}').submit();" class="text-black-400 hover:text-rose-600 bg-white shadow-sm hover:bg-rose-50 px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2">
                                    <i class="fa-solid fa-trash-can"></i> Cabut Protokol Ini
                                </button>
                            </div>
                        </form>

                        <form id="form-delete-{{ $solusi->id }}" action="{{ route('admin.solusi.destroy', $solusi->id) }}" method="POST" class="hidden" onsubmit="return confirm('Peringatan: Menghapus protokol ini akan menghilangkan rekomendasi pada hasil cetak PDF pasien. Lanjutkan?');">
                            @csrf @method('DELETE')
                        </form>
                    </div>
                    @empty
                    <div class="bg-white p-10 md:p-16 rounded-[2.5rem] shadow-xl shadow-slate-200/40 border border-slate-100 text-center">
                        <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-4xl mx-auto mb-5 border border-slate-100">
                            <i class="fa-solid fa-file-circle-question"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-800 mb-2">Belum Ada Protokol Solusi</h3>
                        <p class="text-sm text-slate-500 max-w-sm mx-auto">Sistem belum memiliki referensi output keputusan medis. Silakan gunakan formulir di sebelah kiri untuk menambah aturan baru.</p>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>