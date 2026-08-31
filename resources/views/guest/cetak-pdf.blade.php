<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Hasil Skrining - CheckGinjal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS khusus agar saat dicetak terlihat rapi */
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white text-gray-800 p-8 max-w-4xl mx-auto">

    <div class="no-print flex justify-end mb-6">
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
            🖨️ Cetak Dokumen Sekarang
        </button>
        <a href="{{ route('diagnosa.hasil', $riwayat->id) }}" class="ml-3 bg-gray-500 text-white px-4 py-2 rounded shadow hover:bg-gray-600">
            Kembali
        </a>
    </div>

    <div class="border-b-4 border-gray-800 pb-4 mb-6 text-center">
        <h1 class="text-3xl font-bold uppercase tracking-wider">CHECKGINJAL</h1>
        <p class="text-gray-600">Sistem Pendukung Keputusan Skrining Penyakit Ginjal</p>
        <p class="text-sm text-gray-500">Dicetak pada: {{ now()->format('d M Y - H:i') }} WIB</p>
    </div>

    <div class="mb-6">
        <h2 class="text-xl font-bold mb-2 border-b">Data Pasien</h2>
        <table class="w-full text-left">
            <tr>
                <td class="py-1 font-semibold w-1/3">No. Rekam Medis</td>
                <td class="py-1">: #RM-{{ str_pad($riwayat->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Nama (Anonim)</td>
                <td class="py-1">: {{ $riwayat->nama_anonim }}</td>
            </tr>
            <tr>
                <td class="py-1 font-semibold">Usia</td>
                <td class="py-1">: {{ $riwayat->usia }} Tahun</td>
            </tr>
        </table>
    </div>

    @php
    $riwayatJawaban = is_string($riwayat->jawaban_detail) ? json_decode($riwayat->jawaban_detail, true) : ($riwayat->jawaban_detail ?? []);
@endphp

<div class="mb-6">
    <h2 class="text-xl font-bold mb-2 border-b">Riwayat Keluhan Klinis</h2>
    @if(!empty($riwayatJawaban) && count($riwayatJawaban) > 0)
        <ul class="list-disc list-inside space-y-1 mt-2">
            @foreach($riwayatJawaban as $keluhan)
                <li class="text-gray-700">{{ $keluhan }}</li>
            @endforeach
        </ul>
    @else
        <p class="italic text-gray-500 mt-2">Pasien tidak mengindikasikan keluhan klinis (Tidak ada jawaban YA).</p>
    @endif
</div>

    <div class="mb-6 bg-gray-50 p-4 border rounded">
        <h2 class="text-xl font-bold mb-3 border-b pb-1">Hasil Analisis Sugeno</h2>
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 uppercase">Indeks Probabilitas (WA)</p>
                <p class="text-3xl font-bold">{{ $hasilAkhir['nilai'] }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500 uppercase">Status Triase</p>
                <p class="text-3xl font-bold text-gray-800">{{ $hasilAkhir['status'] }}</p>
            </div>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-xl font-bold mb-2 border-b">Rekomendasi Penanganan</h2>
        <div class="mb-4">
            <h4 class="font-semibold">Saran Klinis:</h4>
            <p class="text-justify">{{ $hasilAkhir['rek_klinis'] }}</p>
        </div>
        <div>
            <h4 class="font-semibold">Saran Mandiri:</h4>
            <p class="text-justify">{{ $hasilAkhir['rek_mandiri'] }}</p>
        </div>
    </div>

    <div class="flex justify-end mt-12">
        <div class="text-center">
            <p class="mb-16">Sistem CheckGinjal,</p>
            <p class="font-bold border-t border-gray-800 pt-1">Generate Otomatis</p>
        </div>
    </div>

    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>