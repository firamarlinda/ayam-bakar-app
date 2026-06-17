@extends('layouts.frontend')

@section('title', 'Menunggu Konfirmasi — Ayam Bakarin!')

@section('content')
<!-- Top AppBar -->
<header class="sticky top-0 left-0 w-full z-50 flex items-center justify-between px-4 py-3 bg-white shadow-sm border-b border-gray-100">
    <div class="flex items-center gap-2">
        <a href="{{ route('menu.index') }}"
           class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors active:scale-95">
            <span class="material-symbols-outlined text-gray-600">arrow_back</span>
        </a>
        <img src="{{ asset('images/logo-ayam-bakarin.svg') }}" alt="Ayam Bakarin! Logo" class="h-8">
    </div>
    @if($order->restaurantTable)
        <div class="flex items-center bg-gray-100 px-3 py-1 rounded-full">
            <span class="material-symbols-outlined text-gray-500 mr-1" style="font-size:16px;">table_restaurant</span>
            <span class="text-sm font-semibold text-gray-700">Meja {{ $order->restaurantTable->table_number }}</span>
        </div>
    @endif
</header>

<main class="pt-0 pb-32 bg-white min-h-screen">

    {{-- ── Status Indicator ──────────────────────────────────────────────── --}}
    <section class="px-4 pt-6 pb-4">
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center">
            {{-- Spinner --}}
            <div class="flex items-center justify-center mb-4">
                <div class="w-16 h-16 rounded-full border-4 border-amber-200 border-t-amber-500 animate-spin"></div>
            </div>
            <h2 class="text-lg font-bold text-amber-800 mb-1">Menunggu Konfirmasi Kasir</h2>
            <p class="text-sm text-amber-600">Silakan menuju kasir dan tunjukkan halaman ini</p>
        </div>
    </section>

    {{-- ── Nomor Pesanan (referensi untuk kasir) ─────────────────────────── --}}
    <section class="px-4 pb-4">
        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 text-center">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Nomor Pesanan</p>
            <p class="text-5xl font-black text-primary">#{{ $order->id }}</p>
            <p class="text-sm text-gray-500 mt-2">Tunjukkan nomor ini ke kasir</p>
        </div>
    </section>

    {{-- ── Instruksi ──────────────────────────────────────────────────────── --}}
    <section class="px-4 pb-4">
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-blue-500 flex-shrink-0" style="font-size:22px;">info</span>
            <div>
                <p class="text-sm font-semibold text-blue-800 mb-1">Cara Pembayaran di Kasir</p>
                <ol class="text-sm text-blue-700 space-y-1 list-decimal list-inside">
                    <li>Tunjukkan halaman ini ke kasir</li>
                    <li>Kasir akan memverifikasi pesananmu</li>
                    <li>Lakukan pembayaran di kasir</li>
                    <li>Halaman ini akan otomatis berubah setelah dikonfirmasi</li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Divider --}}
    <div class="h-2 bg-gray-100 my-0"></div>

    {{-- ── Ringkasan Pesanan ──────────────────────────────────────────────── --}}
    <section class="px-4 py-5">
        <h3 class="text-base font-bold text-gray-900 mb-4">Pesananmu</h3>
        <div class="space-y-3">
            @foreach($order->orderItems as $item)
            <div class="flex items-center gap-3 py-3 border-b border-gray-100 last:border-0">
                {{-- Gambar --}}
                <div class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-orange-50">
                    @if($item->menuItem?->image)
                        <img alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover"
                             src="{{ asset($item->menuItem->image) }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-2xl">🍗</div>
                    @endif
                </div>
                {{-- Detail --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900 leading-snug">{{ $item->menuItem?->name ?? 'Menu' }}</p>
                    @if($item->special_notes)
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $item->special_notes }}</p>
                    @endif
                    <p class="text-xs text-gray-500 mt-0.5">
                        ×{{ $item->quantity }} &times; Rp {{ number_format($item->price_at_order, 0, ',', '.') }}
                    </p>
                </div>
                {{-- Subtotal --}}
                <p class="text-sm font-bold text-gray-900 flex-shrink-0">
                    Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                </p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- Divider --}}
    <div class="h-2 bg-gray-100"></div>

    {{-- ── Informasi Pemesan ──────────────────────────────────────────────── --}}
    <section class="px-4 py-5">
        <h3 class="text-base font-bold text-gray-900 mb-3">Informasi Pesanan</h3>
        <div class="space-y-2">
            @if($order->restaurantTable)
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Nomor Meja</span>
                <span class="text-sm font-semibold text-gray-900">{{ $order->restaurantTable->table_number }}</span>
            </div>
            @endif
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Waktu Pemesanan</span>
                <span class="text-sm text-gray-800">
                    {{ \Carbon\Carbon::parse($order->created_at)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Nama</span>
                <span class="text-sm font-semibold text-gray-900">{{ $order->customer_name ?? 'Tamu' }}</span>
            </div>
            @if($order->customer_phone)
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">No. Telp</span>
                <span class="text-sm text-gray-800">{{ $order->customer_phone }}</span>
            </div>
            @endif
        </div>
    </section>

    {{-- Divider --}}
    <div class="h-2 bg-gray-100"></div>

    {{-- ── Total Pembayaran ───────────────────────────────────────────────── --}}
    <section class="px-4 py-5">
        <div class="flex items-center justify-between">
            <span class="text-base font-bold text-gray-900">Total Pembayaran</span>
            <span class="text-xl font-black text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
    </section>

    {{-- ── Polling Status ─────────────────────────────────────────────────── --}}
    <section class="px-4 pb-6">
        <div id="poll-indicator" class="flex items-center justify-center gap-2 py-3 text-gray-400">
            <span class="material-symbols-outlined animate-pulse" style="font-size:18px;">sync</span>
            <span class="text-sm" id="poll-text">Mengecek status pembayaran...</span>
        </div>
        <div id="poll-error" class="hidden bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-center">
            <p class="text-sm text-red-700 font-semibold mb-1">Tidak dapat terhubung ke server</p>
            <p class="text-sm text-red-600">Silakan hubungi kasir secara langsung atau <a href="{{ route('home') }}" class="underline font-semibold">kembali ke beranda</a>.</p>
        </div>
    </section>

</main>

<script>
    const orderId       = {{ $order->id }};
    const pollUrl       = '{{ route('order.poll', $order->id) }}';
    const statusUrl     = '{{ route('order.status', $order->id) }}';
    const MAX_ATTEMPTS  = 180; // 180 × 10 detik = 30 menit
    let   pollAttempts  = 0;
    let   pollInterval  = null;
    let   isRedirecting = false;

    async function pollPaymentStatus() {
        if (isRedirecting) return;

        pollAttempts++;

        // Timeout setelah 30 menit
        if (pollAttempts > MAX_ATTEMPTS) {
            clearInterval(pollInterval);
            document.getElementById('poll-indicator').classList.add('hidden');
            document.getElementById('poll-error').classList.remove('hidden');
            return;
        }

        try {
            const response = await fetch(pollUrl, {
                headers: { 'Accept': 'application/json' }
            });

            if (response.status === 404) {
                clearInterval(pollInterval);
                document.getElementById('poll-indicator').classList.add('hidden');
                document.getElementById('poll-error').classList.remove('hidden');
                return;
            }

            if (!response.ok) {
                updatePollText('Koneksi terputus, mencoba lagi...');
                return;
            }

            const data = await response.json();

            if (data.payment_status === 'paid') {
                isRedirecting = true;
                clearInterval(pollInterval);
                updatePollText('Pembayaran dikonfirmasi! Mengalihkan...');
                document.getElementById('poll-indicator').querySelector('.material-symbols-outlined').textContent = 'check_circle';
                document.getElementById('poll-indicator').querySelector('.material-symbols-outlined').classList.remove('animate-pulse');
                document.getElementById('poll-indicator').querySelector('.material-symbols-outlined').classList.add('text-green-500');
                setTimeout(() => {
                    window.location.href = statusUrl;
                }, 800);
                return;
            }

            // Reset teks normal setelah error sementara
            updatePollText('Mengecek status pembayaran...');

        } catch (err) {
            updatePollText('Koneksi terputus, mencoba lagi...');
        }
    }

    function updatePollText(text) {
        const el = document.getElementById('poll-text');
        if (el) el.textContent = text;
    }

    // Mulai polling setelah 3 detik, lalu setiap 10 detik
    setTimeout(() => {
        pollPaymentStatus();
        pollInterval = setInterval(pollPaymentStatus, 10000);
    }, 3000);
</script>
@endsection
