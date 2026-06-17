<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print QR Code Meja | Ayam Bakarin!</title>
    <link rel="icon" type="image/png" href="/images/logo-white.svg">
    @vite(['resources/css/tailadmin.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .qr-card { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6">

    {{-- Toolbar (tidak ikut print) --}}
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between mb-6 bg-white rounded-2xl p-4 shadow-theme-xs border border-gray-100 gap-4 sm:gap-0">
        <div>
            <h1 class="font-bold text-gray-800">QR Code Semua Meja</h1>
            <p class="text-sm text-gray-500">{{ $tables->count() }} meja tersedia untuk dicetak</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <button onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity w-full sm:w-auto"
                    style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                <i class="fa-solid fa-print text-xs"></i>
                Print Semua
            </button>
            <a href="{{ route('admin.tables.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors w-full sm:w-auto">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali
            </a>
        </div>
    </div>

    {{-- QR Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        @foreach ($tables as $table)
            <div class="qr-card bg-white rounded-2xl p-4 shadow-theme-xs border border-gray-100 text-center">
                {{-- QR Code --}}
                @if ($table->qr_code_url)
                    <img src="{{ $table->qr_code_url }}"
                         alt="QR Meja #{{ $table->table_number }}"
                         class="w-full max-w-[160px] mx-auto aspect-square object-contain" loading="lazy">
                @else
                    <div class="w-full max-w-[160px] mx-auto aspect-square bg-gray-100 rounded-xl flex flex-col items-center justify-center text-gray-400 gap-1">
                        <i class="fa-solid fa-qrcode text-2xl"></i>
                        <span class="text-xs">QR belum ada</span>
                    </div>
                @endif

                {{-- Info meja --}}
                <div class="mt-3">
                    <p class="font-bold text-gray-800 text-lg">Meja {{ $table->table_number }}</p>
                    <p class="text-xs text-orange-500 mt-1 font-medium">Scan untuk memesan</p>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>
