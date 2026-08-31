<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div class="bg-gradient-to-tr from-blue-600 to-emerald-500 p-2 md:p-2.5 rounded-lg md:rounded-xl text-white shadow-md shadow-emerald-200/50">
                    <i class="fa-solid fa-hospital-user text-sm md:text-base"></i>
                </div>
                {{ __('Dasboard Admin') }}
            </h2>
            <div class="hidden md:flex bg-white px-4 py-2 rounded-full shadow-sm border border-slate-200 items-center gap-2 text-xs font-bold text-slate-600">
                <i class="fa-regular fa-calendar-check text-blue-600"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Latar belakang dasbor yang lembut dan bersih */
        .dashboard-bg {
            background-color: #f8fafc; /* Lebih cerah dari f1f5f9 */
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    <div class="py-8 md:py-12 dashboard-bg min-h-screen font-jakarta overflow-x-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 md:space-y-8">

            @php
                $totalPasien = \App\Models\RiwayatDiagnosa::count();
                $risikoTinggi = \App\Models\RiwayatDiagnosa::where('status_risiko', 'Risiko Tinggi')->count();
                $risikoSedang = \App\Models\RiwayatDiagnosa::where('status_risiko', 'Risiko Sedang')->count();
                $risikoRendah = \App\Models\RiwayatDiagnosa::where('status_risiko', 'Risiko Rendah')->count();
                $riwayatTerbaru = \App\Models\RiwayatDiagnosa::latest()->take(5)->get();
                
                // Ambil Data Log Aktivitas
                $logAktivitas = \Illuminate\Support\Facades\DB::table('log_aktivitas')
                    ->join('users', 'log_aktivitas.user_id', '=', 'users.id')
                    ->select('log_aktivitas.*', 'users.name as nama_admin')
                    ->orderBy('log_aktivitas.created_at', 'desc')
                    ->limit(10)
                    ->get();
            @endphp

            <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 overflow-hidden shadow-xl shadow-blue-500/20 rounded-[2rem] border border-blue-400 relative" data-aos="fade-up">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-white/20 to-transparent rounded-bl-full pointer-events-none"></div>
                <div class="absolute bottom-0 left-10 w-40 h-40 bg-gradient-to-tr from-emerald-300/20 to-transparent rounded-tr-full pointer-events-none"></div>
                
                <div class="p-6 md:p-10 flex flex-col md:flex-row items-center gap-6 relative z-10">
                    <div class="w-20 h-20 md:w-24 md:h-24 bg-white rounded-full flex items-center justify-center text-blue-600 text-3xl md:text-4xl shadow-lg shrink-0 border-4 border-blue-200">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <div class="text-center md:text-left">
                        <h3 class="text-2xl md:text-3xl font-black text-white mb-2 drop-shadow-sm">Selamat Datang, {{ Auth::user()->name }}</h3>
                        <p class="text-sm md:text-base text-blue-50 font-medium leading-relaxed max-w-2xl">Pusat kendali evaluasi skrining deteksi dini ginjal pasien. Anda dapat memantau distribusi risiko secara <i>real-time</i> dan mengelola parameter kriteria klinis dengan mudah.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-lg shadow-slate-200/50 border-b-4 border-blue-500 flex items-center gap-5 hover:-translate-y-1 transition duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shrink-0 group-hover:scale-110 transition">
                        <i class="fa-solid fa-file-waveform"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Total Evaluasi</p>
                        <h4 class="text-3xl font-black text-slate-800">{{ $totalPasien }} <span class="text-sm font-bold text-slate-500">Subjek</span></h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-lg shadow-slate-200/50 border-b-4 border-rose-500 flex items-center gap-5 hover:-translate-y-1 transition duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center text-2xl shrink-0 group-hover:scale-110 transition">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Risiko Tinggi</p>
                        <h4 class="text-3xl font-black text-rose-600">{{ $risikoTinggi }} <span class="text-sm font-bold text-slate-500">Kasus</span></h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-lg shadow-slate-200/50 border-b-4 border-amber-500 flex items-center gap-5 hover:-translate-y-1 transition duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-2xl shrink-0 group-hover:scale-110 transition">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Risiko Sedang</p>
                        <h4 class="text-3xl font-black text-amber-600">{{ $risikoSedang }} <span class="text-sm font-bold text-slate-500">Kasus</span></h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-lg shadow-slate-200/50 border-b-4 border-emerald-500 flex items-center gap-5 hover:-translate-y-1 transition duration-300 group" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl shrink-0 group-hover:scale-110 transition">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Risiko Rendah</p>
                        <h4 class="text-3xl font-black text-emerald-600">{{ $risikoRendah }} <span class="text-sm font-bold text-slate-500">Kasus</span></h4>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
                
                <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex flex-col" data-aos="fade-up" data-aos-delay="500">
                    <div class="p-6 border-b border-blue-100 flex justify-between items-center bg-blue-50/50">
                        <h3 class="font-bold text-blue-900 flex items-center gap-2 text-lg">
                            <i class="fa-solid fa-clock-rotate-left text-blue-600"></i> Riwayat Diagnosa Terbaru
                        </h3>
                        <a href="{{ route('admin.riwayat.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-900 transition bg-white border border-blue-200 shadow-sm px-4 py-2 rounded-full hover:bg-blue-100">Lihat Semua</a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-widest border-b border-slate-200">
                                    <th class="p-5 font-extrabold">No. RM</th>
                                    <th class="p-5 font-extrabold">Nama Subjek</th>
                                    <th class="p-5 font-extrabold text-center">Indeks (WA)</th>
                                    <th class="p-5 font-extrabold text-center">Status Klinis</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($riwayatTerbaru as $rw)
                                <tr class="hover:bg-blue-50/50 transition group">
                                    <td class="p-5">
                                        <span class="font-mono text-sm font-bold text-slate-700 bg-white shadow-sm px-3 py-1.5 rounded border border-slate-200 group-hover:border-blue-400 transition">#RM-{{ str_pad($rw->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td class="p-5">
                                        <p class="font-bold text-base text-slate-800">{{ $rw->nama_anonim }}</p>
                                        <p class="text-xs text-slate-500 mt-1 font-medium">{{ $rw->created_at->format('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="p-5 text-center">
                                        <span class="font-black text-lg text-slate-800">{{ $rw->hasil_defuzzifikasi }}</span>
                                    </td>
                                    <td class="p-5 text-center">
                                        <span class="px-4 py-1.5 rounded-full text-xs font-bold border shadow-sm
                                            @if($rw->status_risiko == 'Risiko Tinggi') bg-rose-100 text-rose-800 border-rose-300
                                            @elseif($rw->status_risiko == 'Risiko Sedang') bg-amber-100 text-amber-800 border-amber-300
                                            @elseif($rw->status_risiko == 'Risiko Rendah') bg-emerald-100 text-emerald-800 border-emerald-300
                                            @else bg-slate-100 text-slate-700 border-slate-300 @endif">
                                            {{ $rw->status_risiko ?? 'Diproses' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center text-slate-500">
                                        <i class="fa-solid fa-folder-open text-5xl mb-4 opacity-40 text-blue-300"></i>
                                        <p class="text-base font-bold">Belum ada data evaluasi klinis.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="space-y-6 md:space-y-8 flex flex-col">
                    
                    <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 flex-grow" data-aos="fade-up" data-aos-delay="600">
                        <h3 class="font-bold text-slate-800 mb-2 border-b border-slate-100 pb-4 flex items-center gap-2 text-lg">
                            <i class="fa-solid fa-chart-pie text-emerald-500"></i> Demografi Risiko
                        </h3>
                        
                        <div class="relative w-full max-w-[220px] mx-auto mt-6">
                            @if($totalPasien > 0)
                                <canvas id="riskChart" class="relative z-10"></canvas>
                                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex flex-col items-center justify-center pointer-events-none">
                                    <span class="text-4xl font-black text-slate-800 leading-none">{{ $totalPasien }}</span>
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-widest mt-1">Total</span>
                                </div>
                            @else
                                <div class="h-40 flex flex-col items-center justify-center text-slate-400">
                                    <i class="fa-solid fa-chart-simple text-5xl mb-3 text-slate-200"></i>
                                    <p class="text-sm font-bold">Data Belum Cukup</p>
                                </div>
                            @endif
                        </div>

                        @if($totalPasien > 0)
                        <div class="flex flex-wrap justify-center gap-4 mt-8">
                            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                                <span class="w-3 h-3 rounded-full bg-rose-600 shadow-sm"></span>
                                <span class="text-xs font-bold text-slate-700">Tinggi ({{ $risikoTinggi }})</span>
                            </div>
                            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                                <span class="w-3 h-3 rounded-full bg-amber-500 shadow-sm"></span>
                                <span class="text-xs font-bold text-slate-700">Sedang ({{ $risikoSedang }})</span>
                            </div>
                            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                                <span class="w-3 h-3 rounded-full bg-emerald-500 shadow-sm"></span>
                                <span class="text-xs font-bold text-slate-700">Rendah ({{ $risikoRendah }})</span>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden" data-aos="fade-up" data-aos-delay="700">
                        <h3 class="font-bold text-slate-800 mb-4 border-b border-slate-100 pb-3 flex items-center gap-2 relative z-10 text-lg">
                            <i class="fa-solid fa-gears text-blue-500"></i> Panel Konfigurasi
                        </h3>
                        
                        <div class="space-y-3 relative z-10">
                            <a href="{{ route('admin.kuesioner.index') }}" class="flex items-center gap-4 p-3.5 rounded-xl bg-blue-50/50 hover:bg-blue-100 transition border border-blue-100 group">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-white text-blue-600 shadow-sm shrink-0 border border-blue-200">
                                    <i class="fa-solid fa-list-check text-lg group-hover:scale-110 transition"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-base text-blue-900">Instrumen Klinis</div>
                                    <div class="text-xs text-blue-700 font-medium">Kelola kuesioner medis</div>
                                </div>
                            </a>

                            <a href="{{ route('admin.aturan.index') }}" class="flex items-center gap-4 p-3.5 rounded-xl bg-emerald-50/50 hover:bg-emerald-100 transition border border-emerald-100 group">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-white text-emerald-600 shadow-sm shrink-0 border border-emerald-200">
                                    <i class="fa-solid fa-code-branch text-lg group-hover:scale-110 transition"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-base text-emerald-900">Protokol Logika</div>
                                    <div class="text-xs text-emerald-700 font-medium">Atur rule-base sistem</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="800">
                <div class="p-6 border-b border-emerald-100 flex justify-between items-center bg-gradient-to-r from-emerald-500 to-teal-500 text-white">
                    <h3 class="font-bold flex items-center gap-2 text-lg">
                        <i class="fa-solid fa-user-secret text-emerald-100"></i> Log Aktivitas Sistem
                    </h3>
                    <div class="flex items-center gap-2 bg-black/20 px-3 py-1.5 rounded-full border border-white/20">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-100 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                        </span>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-50">Auto-Delete 7 Hari</span>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-emerald-50/50 text-emerald-800 text-xs uppercase tracking-widest border-b border-emerald-100">
                                <th class="p-5 font-extrabold w-1/4">Waktu Kejadian</th>
                                <th class="p-5 font-extrabold w-1/4">Admin Bertugas</th>
                                <th class="p-5 font-extrabold w-1/4">Tindakan</th>
                                <th class="p-5 font-extrabold w-1/4">Detail Log</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($logAktivitas as $log)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-5">
                                    <span class="text-sm font-bold text-slate-700 flex items-center gap-2">
                                        <i class="fa-regular fa-clock text-emerald-500"></i>
                                        {{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d M - H:i:s') }}
                                    </span>
                                </td>
                                <td class="p-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 border border-blue-200 flex items-center justify-center font-black text-sm">
                                            {{ substr($log->nama_admin, 0, 1) }}
                                        </div>
                                        <span class="text-sm font-bold text-slate-800">{{ $log->nama_admin }}</span>
                                    </div>
                                </td>
                                <td class="p-5">
                                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-slate-100 text-slate-700">
                                        {{ $log->aksi }}
                                    </span>
                                </td>
                                <td class="p-5">
                                    <p class="text-sm font-medium text-slate-600 line-clamp-2 hover:line-clamp-none transition-all" title="{{ $log->detail }}">
                                        {{ $log->detail }}
                                    </p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center text-slate-500">
                                    <i class="fa-solid fa-clipboard-check text-5xl mb-4 opacity-40 text-emerald-400"></i>
                                    <p class="text-base font-bold">Sistem bersih. Belum ada aktivitas yang terekam.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ once: true, offset: 20, duration: 600 });

            @if($totalPasien > 0)
                const ctx = document.getElementById('riskChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Risiko Tinggi', 'Risiko Sedang', 'Risiko Rendah'],
                        datasets: [{
                            data: [{{ $risikoTinggi }}, {{ $risikoSedang }}, {{ $risikoRendah }}],
                            backgroundColor: [
                                '#e11d48', // rose-600
                                '#f59e0b', // amber-500
                                '#10b981'  // emerald-500
                            ],
                            borderWidth: 3,
                            borderColor: '#ffffff',
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        cutout: '75%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 12,
                                titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 14, weight: 'bold' },
                                bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 13 },
                                cornerRadius: 8,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.label || '';
                                        if (label) { label += ': '; }
                                        label += context.raw + ' Kasus';
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            @endif
        });
    </script>
</x-app-layout>