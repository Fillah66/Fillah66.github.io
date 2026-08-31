<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl md:text-2xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-3 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                    <i class="fa-solid fa-list-check text-base md:text-lg"></i>
                </div>
                {{ __('Data Parameter & Kuesioner') }}
            </h2>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .tab-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Tema latar belakang identik dengan Dashboard */
        .dashboard-bg {
            background-color: #f1f5f9;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    <div class="py-8 md:py-12 dashboard-bg min-h-screen font-jakarta overflow-x-hidden" x-data="{ activeTab: 'subkriteria' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 md:space-y-8">
            
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 md:p-5 rounded-2xl shadow-sm flex items-center gap-3 animate-[pulse_2s_ease-in-out_1]">
                <div class="bg-emerald-100 p-2 rounded-lg shrink-0">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                </div>
                <p class="font-bold text-sm md:text-base mt-0.5">{{ session('success') }}</p>
            </div>
            @endif

            @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 md:p-5 rounded-2xl shadow-sm animate-[pulse_2s_ease-in-out_1]">
                <div class="flex items-center gap-3 font-bold mb-2">
                    <div class="bg-rose-100 p-2 rounded-lg shrink-0 text-rose-600">
                        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                    </div>
                    <span class="text-sm md:text-base mt-0.5">Gagal Menyimpan Data! Silakan periksa kembali:</span>
                </div>
                <ul class="list-disc list-inside text-sm md:text-base ml-12 font-medium text-rose-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="bg-white p-2 rounded-2xl md:rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 flex overflow-x-auto gap-2 hide-scrollbar">
                
                <button @click="activeTab = 'kriteria'" 
                        :class="activeTab === 'kriteria' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/30' : 'text-slate-500 hover:bg-slate-50'"
                        class="tab-transition px-6 py-3.5 md:py-4 rounded-xl md:rounded-[1.5rem] font-bold text-sm md:text-base flex items-center gap-2 whitespace-nowrap flex-grow justify-center">
                    <i class="fa-solid fa-layer-group"></i> Parameter Utama
                </button>

                <button @click="activeTab = 'subkriteria'" 
                        :class="activeTab === 'subkriteria' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/30' : 'text-slate-500 hover:bg-slate-50'"
                        class="tab-transition px-6 py-3.5 md:py-4 rounded-xl md:rounded-[1.5rem] font-bold text-sm md:text-base flex items-center gap-2 whitespace-nowrap flex-grow justify-center">
                    <i class="fa-solid fa-list-ul"></i> Kuesioner
                </button>
            </div>

            <div x-show="activeTab === 'kriteria'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                
                <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-blue-500 border-x border-b border-slate-100 overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>

                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center p-6 md:p-8 border-b border-slate-100 gap-4 relative z-10">
                        <div>
                            <h3 class="text-xl font-black text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-layer-group text-blue-500"></i> List Kriteria Parameter
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">Akumulasi total bobot fleksibel ditentukan langsung oleh pakar klinis.</p>
                        </div>
                        <div class="flex items-center gap-2 bg-blue-50 border border-blue-100 text-blue-700 px-4 py-2.5 rounded-xl text-sm font-bold shadow-sm">
                            <i class="fa-solid fa-circle-info"></i> Sistem Normalisasi Dinamis Aktif (Bebas Total Bobot)
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto relative z-10">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-widest border-b border-slate-200">
                                    <th class="p-4 md:p-5 font-bold w-24 text-center">Kode</th>
                                    <th class="p-4 md:p-5 font-bold">Nama Kategori Kriteria</th>
                                    <th class="p-4 md:p-5 font-bold text-center">Sifat Analisis</th>
                                    <th class="p-4 md:p-5 font-bold text-center">Akumulasi Bobot Aktif</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-base">
                                @foreach($gejalas as $gejala)
                                @php $totalBobot = $gejala->pertanyaans->sum('bobot_nilai'); @endphp
                                <tr class="hover:bg-blue-50/30 transition duration-200">
                                    <td class="p-4 md:p-5 text-center">
                                        <div class="inline-flex items-center justify-center w-10 h-10 md:w-12 md:h-12 rounded-xl bg-slate-800 text-white font-black shadow-sm text-base md:text-lg">
                                            {{ $gejala->kode_gejala }}
                                        </div>
                                    </td>
                                    <td class="p-4 md:p-5 font-black text-slate-700">{{ $gejala->nama_gejala }}</td>
                                    <td class="p-4 md:p-5 text-center">
                                        <span class="bg-rose-50 border border-rose-200 text-rose-600 text-xs font-bold px-3 md:px-4 py-1.5 md:py-2 rounded-lg shadow-sm">Cost (Risiko)</span>
                                    </td>
                                    <td class="p-4 md:p-5 text-center">
                                        <span class="inline-block px-4 md:px-5 py-1.5 md:py-2 rounded-full text-sm font-black tracking-wide border shadow-sm bg-blue-50 text-blue-700 border-blue-200">
                                            {{ $totalBobot }} Poin Akumulasi
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'subkriteria'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                
                <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-blue-500 border-x border-b border-slate-100 p-5 md:p-8 mb-6 md:mb-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
                    
                    <h3 class="text-lg md:text-xl font-black text-slate-800 mb-5 md:mb-6 border-b border-slate-100 pb-3 md:pb-4 flex items-center gap-2 relative z-10">
                        <i class="fa-solid fa-plus-circle text-blue-500"></i> Tambah Pertanyaan Baru
                    </h3>
                    
                    <form action="{{ route('admin.kuesioner.store') }}" method="POST" class="relative z-10">
                        @csrf
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-5">
                            
                            <div class="lg:col-span-3">
                                <label class="block font-bold text-xs md:text-sm text-slate-600 uppercase tracking-wider mb-1.5 ml-1">Pilih Kategori</label>
                                <select name="gejala_id" required class="block w-full bg-slate-100 border-transparent rounded-xl py-3 px-3.5 md:px-4 text-sm md:text-base focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-bold text-slate-700 shadow-inner transition h-11 md:h-12">
                                    @foreach($gejalas as $gejala)
                                        <option value="{{ $gejala->id }}">{{ $gejala->kode_gejala }} - {{ $gejala->nama_gejala }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="lg:col-span-7">
                                <label class="block font-bold text-xs md:text-sm text-slate-600 uppercase tracking-wider mb-1.5 ml-1">Teks Pertanyaan (Gejala Spesifik)</label>
                                <textarea name="teks_pertanyaan" required rows="2" placeholder="Contoh: Kaki sering bengkak saat bangun pagi..." class="block w-full bg-blue-50/60 border border-blue-100 rounded-xl py-2.5 px-4 md:px-5 text-sm md:text-base focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none text-slate-800 shadow-inner transition leading-relaxed resize-y"></textarea>
                            </div>
                            
                            <div class="lg:col-span-2">
                                <label class="block font-bold text-xs md:text-sm text-slate-600 uppercase tracking-wider mb-1.5 ml-1">Poin (Bobot)</label>
                                <input type="number" name="bobot_nilai" required placeholder="Masukkan Poin" min="1" class="block w-full bg-emerald-50/60 border border-emerald-100 rounded-xl py-3 px-3 md:px-4 text-sm md:text-base focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none text-center font-black text-emerald-700 shadow-inner transition h-11 md:h-12">
                            </div>
                        </div>
                        
                        <div class="flex justify-end pt-4 md:pt-5 border-t border-slate-100">
                            <button type="submit" class="w-full lg:w-auto bg-slate-800 hover:bg-slate-900 text-white font-bold px-8 md:px-10 py-3 md:py-3.5 rounded-xl text-sm md:text-base shadow-lg shadow-slate-300 transition transform hover:-translate-y-1 flex items-center justify-center gap-2 whitespace-nowrap">
                                <i class="fa-solid fa-save"></i> Tambahkan
                            </button>
                        </div>
                    </form>
                </div>

                @foreach($gejalas as $gejala)
                    @foreach($gejala->pertanyaans as $p)
                        <form id="delete-form-{{ $p->id }}" action="{{ route('admin.kuesioner.destroy', $p->id) }}" method="POST" class="hidden">
                            @csrf @method('DELETE')
                        </form>
                    @endforeach
                @endforeach

                <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden relative">
                    <div class="p-5 md:p-8 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-lg md:text-xl text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-table-list text-blue-500"></i> List Kuesioner Pertanyaan
                        </h3>
                    </div>
                    
                    <form action="{{ route('admin.kuesioner.update_massal') }}" method="POST">
                        @csrf
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-white text-slate-500 text-[10px] md:text-xs uppercase tracking-widest border-b border-slate-200">
                                        <th class="p-3 md:p-4 font-bold text-center w-10 md:w-12 border-r border-slate-50">No</th>
                                        <th class="p-3 md:p-4 font-bold w-1/4 min-w-[150px] md:min-w-[200px] border-r border-slate-50">Kategori Utama</th>
                                        <th class="p-3 md:p-4 font-bold w-1/2 min-w-[250px] md:min-w-[350px] border-r border-slate-50">Teks Pertanyaan Skrining</th>
                                        <th class="p-3 md:p-4 font-bold text-center w-20 md:w-24 border-r border-slate-50">Poin</th>
                                        <th class="p-3 md:p-4 font-bold text-center w-28 md:w-32">Manajemen</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-sm md:text-base">
                                    @php $nomorUrut = 1; @endphp
                                    @foreach($gejalas as $gejala)
                                        @foreach($gejala->pertanyaans as $p)
                                        <tr class="hover:bg-slate-50/50 transition duration-200 group">
                                            
                                            <td class="p-3 md:p-4 text-center text-slate-500 font-bold border-r border-slate-50 align-top">
                                                {{ $nomorUrut++ }}
                                            </td>
                                            
                                            <td class="p-3 md:p-4 border-r border-slate-50 align-top">
                                                <span class="text-[10px] md:text-xs bg-slate-800 text-white px-2.5 md:px-3 py-1 md:py-1.5 rounded-md mr-1 md:mr-2 shadow-sm font-bold">{{ $gejala->kode_gejala }}</span> 
                                                <span class="block mt-2 md:mt-3 text-xs md:text-sm text-slate-600 font-bold leading-relaxed">{{ $gejala->nama_gejala }}</span>
                                            </td>
                                            
                                            <td class="p-3 md:p-4 border-r border-slate-50 align-top">
                                                <textarea name="pertanyaan[{{ $p->id }}][teks_pertanyaan]" rows="2" class="w-full bg-blue-50/40 border border-blue-100 hover:bg-blue-50/80 focus:bg-white rounded-xl py-2.5 px-3 md:px-4 text-sm md:text-base focus:ring-2 focus:ring-blue-400 outline-none transition text-slate-800 font-medium leading-relaxed resize-y shadow-inner" required>{{ $p->teks_pertanyaan }}</textarea>
                                            </td>
                                            
                                            <td class="p-3 md:p-4 border-r border-slate-50 align-top">
                                                <input type="number" name="pertanyaan[{{ $p->id }}][bobot_nilai]" value="{{ $p->bobot_nilai }}" min="1" class="w-full bg-emerald-50/40 border border-emerald-100 hover:bg-emerald-50/80 focus:bg-white rounded-xl py-2.5 px-2 md:px-3 text-sm md:text-base text-center font-black text-emerald-700 focus:ring-2 focus:ring-emerald-400 outline-none transition shadow-inner" required>
                                            </td>
                                            
                                            <td class="p-3 md:p-4 align-top">
                                                <div class="flex flex-col items-center justify-center gap-2 h-full mt-1">
                                                    <button type="button" onclick="if(confirm('Menghapus instrumen ini akan mengubah hitungan probabilitas. Lanjutkan?')) { document.getElementById('delete-form-{{ $p->id }}').submit(); }" class="w-full bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-600 hover:text-white px-3 md:px-4 py-2 md:py-2.5 rounded-xl text-xs md:text-sm font-bold transition shadow-sm flex items-center justify-center gap-1.5 md:gap-2" title="Hapus Permanen">
                                                        <i class="fa-solid fa-trash"></i> Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="p-5 md:p-6 bg-slate-50 border-t border-slate-200 flex justify-end">
                            <button type="submit" class="w-full md:w-auto bg-gradient-to-r from-blue-600 to-emerald-500 hover:from-blue-700 hover:to-emerald-600 text-white font-black px-8 md:px-12 py-3 md:py-4 rounded-[1rem] md:rounded-[1.5rem] shadow-xl shadow-emerald-200/50 transition transform hover:-translate-y-1 flex items-center justify-center gap-3 text-sm md:text-base">
                                <i class="fa-solid fa-floppy-disk text-lg"></i> SIMPAN SEMUA PERUBAHAN
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>