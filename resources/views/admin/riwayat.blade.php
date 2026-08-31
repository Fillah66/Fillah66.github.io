<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                    <i class="fa-solid fa-clock-rotate-left text-sm md:text-base"></i>
                </div>
                {{ __('Manajemen Rekam Medis') }}
            </h2>
        </div>
    </x-slot>

    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .dashboard-bg {
            background-color: #f1f5f9;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .highlight-row { animation: highlightAnim 2s ease-out; }
        @keyframes highlightAnim {
            0% { background-color: #eff6ff; }
            100% { background-color: transparent; }
        }
    </style>

    <div class="py-8 md:py-12 dashboard-bg min-h-screen font-jakarta overflow-x-hidden">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 md:space-y-8">
            
            <!-- Notifikasi Sukses -->
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-2xl shadow-sm flex items-center gap-3 animate-[pulse_2s_ease-in-out_1] relative z-10">
                <div class="bg-emerald-100 p-1.5 rounded-lg shrink-0">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                </div>
                <p class="font-bold text-sm mt-0.5">{{ session('success') }}</p>
            </div>
            @endif

            <!-- INFO AUTO-DELETE 24 JAM -->
            <div class="bg-blue-50 border border-blue-200 rounded-[1.5rem] p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4 shadow-sm relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-100 rounded-full opacity-50"></div>
                <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center text-lg shrink-0 shadow-md relative z-10">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-sm font-black text-blue-900">Pembersihan Otomatis Aktif (1x24 Jam)</h3>
                    <p class="text-xs text-blue-700 mt-1">Sistem diprogram untuk secara otomatis menghapus data rekam medis yang usianya telah melewati 24 jam demi menjaga privasi pasien dan meringankan beban server.</p>
                </div>
            </div>

            <!-- ZONA BERBAHAYA (DANGER ZONE) - Sangat Mencolok -->
            @if($riwayats->total() > 0)
            <div class="bg-white border-2 border-rose-100 rounded-[2rem] p-6 shadow-xl shadow-rose-100/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h3 class="text-base font-black text-rose-600 flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Zona Berbahaya</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-xl">Tindakan ini akan <b>MENGHAPUS SELURUH</b> data riwayat secara paksa (tanpa menunggu 24 jam) dan mereset Nomor ID Rekam Medis kembali ke awal (#RM-00001).</p>
                </div>
                <button onclick="openDeleteAllModal()" class="w-full md:w-auto bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 font-bold px-6 py-3 rounded-xl transition duration-300 shadow-sm flex items-center justify-center gap-2 text-sm shrink-0 group">
                    <i class="fa-solid fa-dumpster-fire group-hover:animate-bounce"></i> Eksekusi Pembersihan
                </button>
            </div>
            @endif

            <!-- HEADER & SEARCH WIDGET -->
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-blue-50 to-transparent rounded-bl-full opacity-60 pointer-events-none"></div>
                
                <div class="relative z-10 w-full lg:w-1/2">
                    <h3 class="text-lg font-black text-slate-800 mb-1 flex items-center gap-2">
                        <i class="fa-solid fa-server text-blue-500"></i> Database Pasien
                    </h3>
                    <p class="text-sm text-slate-500">Total riwayat evaluasi klinis yang tersisa: <span class="font-black text-blue-600" id="totalDataCount">{{ $riwayats->total() }} Dokumen</span></p>
                </div>

                <div class="relative z-10 w-full lg:w-1/2 flex justify-end">
                    <div class="relative w-full sm:w-[350px] group">
                        <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none transition z-20">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center group-focus-within:bg-blue-600 group-focus-within:text-white transition-all duration-300 shadow-sm">
                                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                            </div>
                        </div>
                        <input type="text" id="searchInput" placeholder="Cari berdasarkan RM atau Nama..." class="w-full bg-white border-2 border-slate-200 pl-14 pr-4 py-3.5 rounded-[1.25rem] text-sm font-bold focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 outline-none transition-all duration-300 shadow-lg shadow-slate-200/50 placeholder-slate-400 relative z-10">
                    </div>
                </div>
            </div>

            <!-- TABEL DATA PASIEN -->
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border-t-4 border-blue-500 border-x border-b border-slate-100 overflow-hidden relative">
                <div class="overflow-x-auto relative z-10">
                    <table class="w-full text-left border-collapse" id="dataTable">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest border-b border-slate-200">
                                <th class="p-5 font-bold text-center w-24">No. RM</th>
                                <th class="p-5 font-bold">Waktu Masuk</th>
                                <th class="p-5 font-bold">Demografi Pasien</th>
                                <th class="p-5 font-bold text-center">Indeks Probabilitas</th>
                                <th class="p-5 font-bold text-center">Status Triase</th>
                                <th class="p-5 font-bold text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100" id="tableBody">
                            @forelse($riwayats as $riwayat)
                            <tr class="hover:bg-slate-50/70 transition-colors duration-200 group table-row-item">
                                <td class="p-5 text-center search-target-rm">
                                    <div class="inline-flex items-center justify-center bg-slate-800 text-white font-mono text-[11px] font-black px-3 py-1.5 rounded-lg shadow-sm group-hover:bg-blue-600 transition">
                                        RM-{{ str_pad($riwayat->id, 5, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>
                                <td class="p-5">
                                    <p class="font-bold text-slate-800 text-sm">{{ $riwayat->created_at->format('d M Y') }}</p>
                                    <p class="text-[10px] md:text-xs text-slate-500 font-medium mt-0.5"><i class="fa-regular fa-clock"></i> {{ $riwayat->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="p-5 search-target-nama">
                                    <span class="font-black text-slate-700 block text-base">{{ $riwayat->nama_anonim }}</span>
                                    <span class="text-[11px] md:text-xs text-slate-500 font-medium flex items-center gap-1 mt-0.5">
                                        <i class="fa-solid fa-hourglass-half text-slate-400"></i> Usia biologis: {{ $riwayat->usia }} Tahun
                                    </span>
                                </td>
                                <td class="p-5 text-center">
                                    <div class="inline-flex items-baseline gap-1">
                                        <span class="font-black text-xl md:text-2xl {{ ($riwayat->hasil_defuzzifikasi >= 75) ? 'text-rose-600' : (($riwayat->hasil_defuzzifikasi >= 45) ? 'text-amber-500' : 'text-emerald-500') }}">
                                            {{ $riwayat->hasil_defuzzifikasi ?? 0 }}
                                        </span>
                                        <span class="text-[10px] font-bold text-slate-400">/100</span>
                                    </div>
                                </td>
                                <td class="p-5 text-center search-target-status">
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-[10px] md:text-[11px] font-black tracking-wide border shadow-sm
                                        @if(($riwayat->status_risiko ?? '') == 'Risiko Tinggi') bg-rose-50 text-rose-700 border-rose-200
                                        @elseif(($riwayat->status_risiko ?? '') == 'Risiko Sedang') bg-amber-50 text-amber-700 border-amber-200
                                        @elseif(($riwayat->status_risiko ?? '') == 'Risiko Rendah') bg-emerald-50 text-emerald-700 border-emerald-200
                                        @else bg-slate-50 text-slate-600 border-slate-200 @endif">
                                        {{ mb_strtoupper($riwayat->status_risiko ?? 'Menunggu') }}
                                    </span>
                                </td>
                                <td class="p-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.riwayat.detail', $riwayat->id) }}" class="inline-flex items-center justify-center gap-2 bg-blue-50 text-blue-600 border border-blue-100 hover:bg-blue-600 hover:text-white px-4 py-2.5 rounded-xl text-xs font-bold transition duration-300 shadow-sm whitespace-nowrap" title="Buka Detail">
                                            <i class="fa-solid fa-folder-open"></i> Buka
                                        </a>
                                        <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Hapus data pasien ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-600 hover:text-white px-3 py-2.5 rounded-xl text-xs font-bold transition duration-300 shadow-sm whitespace-nowrap" title="Hapus Riwayat">
                                                <i class="fa-solid fa-trash-can text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr id="emptyStateRow">
                                <td colspan="6" class="p-10 md:p-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-4xl mb-4 border border-slate-100">
                                            <i class="fa-solid fa-inbox"></i>
                                        </div>
                                        <p class="text-lg font-black text-slate-700">Database Kosong</p>
                                        <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">Semua data riwayat kosong atau telah otomatis dibersihkan oleh sistem.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($riwayats->hasPages())
                <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                    {{ $riwayats->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI KETIK "HAPUS" -->
    <div id="modal-delete-all" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 p-4">
        <div class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col border-t-4 border-rose-600">
            <div class="p-8 text-center relative">
                <!-- Tombol Close -->
                <button onclick="closeDeleteAllModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 bg-slate-100 w-8 h-8 rounded-full flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center text-4xl mx-auto mb-5 shadow-inner">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="font-black text-2xl text-slate-800 mb-2">Hapus Semua Data?</h3>
                <p class="text-sm text-slate-600 mb-6 leading-relaxed">Tindakan ini tidak bisa dibatalkan. Seluruh riwayat akan dimusnahkan dan ID Rekam Medis akan direset ke awal.</p>
                
                <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl mb-6 text-left">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Ketik <span class="text-rose-600">HAPUS</span> untuk melanjutkan</label>
                    <input type="text" id="confirmInput" onkeyup="validateDeleteInput(this.value)" placeholder="Ketik di sini..." class="w-full bg-white border-2 border-slate-300 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/20 px-4 py-3 rounded-lg text-sm font-black text-center uppercase tracking-widest outline-none transition placeholder-slate-300">
                </div>

                <form action="{{ route('admin.riwayat.destroy_all') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="btn-execute-delete" disabled class="w-full bg-slate-300 text-white font-black py-4 rounded-xl shadow-md transition-all duration-300 flex items-center justify-center gap-2 cursor-not-allowed">
                        <i class="fa-solid fa-fire"></i> Musnahkan Database
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Search Bar & Modal Hapus -->
    <script>
        // Logika Modal
        function openDeleteAllModal() {
            const modal = document.getElementById('modal-delete-all');
            modal.classList.remove('hidden');
            setTimeout(() => { 
                modal.classList.remove('opacity-0'); 
                modal.querySelector('div').classList.remove('scale-95'); 
            }, 10);
        }

        function closeDeleteAllModal() {
            const modal = document.getElementById('modal-delete-all');
            document.getElementById('confirmInput').value = '';
            validateDeleteInput(''); // Reset tombol
            modal.classList.add('opacity-0'); 
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }

        // Logika Validasi Ketikan "HAPUS"
        function validateDeleteInput(val) {
            const btn = document.getElementById('btn-execute-delete');
            if(val.trim().toUpperCase() === 'HAPUS') {
                btn.removeAttribute('disabled');
                btn.classList.remove('bg-slate-300', 'cursor-not-allowed');
                btn.classList.add('bg-rose-600', 'hover:bg-rose-700', 'shadow-rose-500/50', 'hover:-translate-y-1');
            } else {
                btn.setAttribute('disabled', 'true');
                btn.classList.add('bg-slate-300', 'cursor-not-allowed');
                btn.classList.remove('bg-rose-600', 'hover:bg-rose-700', 'shadow-rose-500/50', 'hover:-translate-y-1');
            }
        }

        // Logika Live Search
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const tableRows = document.querySelectorAll('.table-row-item');
            
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();
                    tableRows.forEach(row => {
                        const textData = row.textContent.toLowerCase();
                        if (textData.includes(searchTerm)) {
                            row.style.display = '';
                            if(searchTerm !== '') {
                                row.classList.add('highlight-row');
                                setTimeout(() => row.classList.remove('highlight-row'), 2000);
                            }
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
</x-app-layout>