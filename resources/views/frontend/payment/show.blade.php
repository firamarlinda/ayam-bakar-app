@extends('layouts.frontend')

@section('title', 'Pembayaran QRIS — Ayam Bakarin!')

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

<main class="pt-0 pb-10 bg-white min-h-screen">

    {{-- ── Header Info ────────────────────────────────────────────────────── --}}
    <section class="px-4 pt-5 pb-3 text-center">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Nomor Pesanan</p>
        <p class="text-4xl font-black text-primary mb-1">#{{ $order->id }}</p>
        <p class="text-sm text-gray-500">
            Total: <span class="font-bold text-gray-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </p>
    </section>

    {{-- ── Area QR Code ───────────────────────────────────────────────────── --}}
    <section class="px-4 pb-4">

        {{-- Loading state --}}
        <div id="qr-loading" class="flex flex-col items-center justify-center py-10 gap-3">
            <div class="w-12 h-12 rounded-full border-4 border-gray-200 border-t-primary animate-spin"></div>
            <p class="text-sm text-gray-500">Memuat QR Code...</p>
        </div>

        {{-- Error state --}}
        <div id="qr-error" class="hidden bg-red-50 border border-red-200 rounded-2xl px-4 py-6 text-center">
            <span class="material-symbols-outlined text-red-400 block mb-2" style="font-size:40px;">error_outline</span>
            <p class="text-sm font-semibold text-red-700 mb-1" id="qr-error-title">Gagal memuat QR Code</p>
            <p class="text-sm text-red-600 mb-4" id="qr-error-text">Silakan coba lagi.</p>
            <button onclick="loadQris()"
                    class="bg-red-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full active:scale-95 transition-all">
                Coba Lagi
            </button>
        </div>

        {{-- QR Code display --}}
        <div id="qr-display" class="hidden">
            {{-- Status indicator --}}
            <div class="flex items-center justify-center gap-2 mb-3">
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                <span class="text-xs font-semibold text-green-600 uppercase tracking-widest">Scan untuk Bayar</span>
            </div>

            {{-- QR Image container --}}
            <div class="flex justify-center mb-3">
                <div class="bg-white border-2 border-gray-100 rounded-2xl p-4 shadow-sm inline-block" id="qr-wrapper">
                    <div id="qr-canvas"></div>
                </div>
            </div>

            {{-- Download button --}}
            <div class="flex justify-center mb-3">
                <button onclick="downloadQris()"
                        id="btn-download-qris"
                        class="flex items-center gap-2 text-sm font-semibold text-primary border border-primary/30 bg-primary/5 px-5 py-2 rounded-full hover:bg-primary/10 active:scale-95 transition-all">
                    <span class="material-symbols-outlined" style="font-size:18px;">download</span>
                    Simpan QR Code
                </button>
            </div>

            {{-- Expiry countdown --}}
            <div id="qr-expiry-wrap" class="text-center mb-1">
                <p class="text-xs text-gray-400">
                    QR kedaluwarsa dalam
                    <span id="qr-countdown" class="font-bold text-gray-700">--:--</span>
                </p>
                <p id="qr-expired-msg" class="hidden text-xs font-semibold text-red-500 mt-0.5">
                    QR telah kedaluwarsa — <button onclick="loadQris()" class="underline">muat ulang</button>
                </p>
            </div>

            {{-- Polling indicator --}}
            <div id="poll-indicator" class="flex items-center justify-center gap-1.5 py-2">
                <span class="material-symbols-outlined text-gray-400 animate-pulse" style="font-size:16px;">sync</span>
                <span class="text-xs text-gray-400" id="poll-text">Menunggu pembayaran...</span>
            </div>

            {{-- Sukses state (sementara sebelum redirect) --}}
            <div id="payment-success" class="hidden bg-green-50 border border-green-200 rounded-xl px-4 py-3 text-center">
                <span class="material-symbols-outlined text-green-500 block mb-1" style="font-size:32px;font-variation-settings:'FILL' 1;">check_circle</span>
                <p class="text-sm font-bold text-green-700">Pembayaran Berhasil!</p>
                <p class="text-xs text-green-600">Mengalihkan ke status pesanan...</p>
            </div>
        </div>

    </section>

    {{-- ── Ringkasan Pesanan ──────────────────────────────────────────────── --}}
    <section class="px-4 pb-4">
        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 mb-3">Ringkasan Pesanan</h3>
            <div class="space-y-2.5">
                @foreach($order->orderItems as $item)
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-9 h-9 rounded-lg overflow-hidden flex-shrink-0 bg-orange-50">
                            @if($item->menuItem?->image)
                                <img alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover"
                                     src="{{ asset($item->menuItem->image) }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-sm">🍗</div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->menuItem?->name ?? 'Menu' }}</p>
                            <p class="text-xs text-gray-400">×{{ $item->quantity }} &times; Rp {{ number_format($item->price_at_order, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-800 flex-shrink-0">
                        Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                    </p>
                </div>
                @endforeach
            </div>
            <div class="mt-3 pt-3 border-t border-gray-200 flex items-center justify-between">
                <span class="text-sm font-bold text-gray-900">Total Pembayaran</span>
                <span class="text-base font-black text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    {{-- ── Instruksi ──────────────────────────────────────────────────────── --}}
    <section class="px-4 pb-8">
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-blue-500 flex-shrink-0" style="font-size:20px;">info</span>
            <div class="text-sm text-blue-700">
                <p class="font-semibold mb-1">Cara Bayar QRIS</p>
                <ol class="space-y-0.5 list-decimal list-inside text-blue-600">
                    <li>Buka aplikasi dompet digital atau m-banking</li>
                    <li>Pilih fitur Scan QR / QRIS</li>
                    <li>Scan QR Code di atas</li>
                    <li>Konfirmasi pembayaran — halaman otomatis berubah</li>
                </ol>
            </div>
        </div>
    </section>

</main>

{{-- QRCode.js dari CDN (tidak butuh npm install) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

@push('scripts')
<script>
    const qrisUrl   = '{{ route('order.pay.qris', $order->id) }}';
    const pollUrl   = '{{ route('order.poll', $order->id) }}';
    const statusUrl = '{{ route('order.status', $order->id) }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let pollInterval      = null;
    let countdownInterval = null;
    let isRedirecting     = false;
    let currentQrString   = null; // simpan untuk download

    // ── Load QRIS dari Core API ──────────────────────────────────────────────
    async function loadQris() {
        // Reset state
        document.getElementById('qr-loading').classList.remove('hidden');
        document.getElementById('qr-error').classList.add('hidden');
        document.getElementById('qr-display').classList.add('hidden');
        if (countdownInterval) clearInterval(countdownInterval);

        try {
            const response = await fetch(qrisUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });

            const data = await response.json();

            if (!response.ok || data.error) {
                throw new Error(data.error || 'Gagal mendapatkan QR Code.');
            }

            // Render QR dari qr_string
            renderQr(data.qr_string, data.expiry_time);

            // Mulai polling
            startPolling();

        } catch (err) {
            showError('Gagal memuat QR Code', err.message || 'Silakan coba lagi.');
        }
    }

    // ── Render QR Code ke div ────────────────────────────────────────────────
    function renderQr(qrString, expiryTime) {
        // Simpan untuk keperluan download
        currentQrString = qrString;

        // Bersihkan container lama jika ada
        const canvas = document.getElementById('qr-canvas');
        canvas.innerHTML = '';

        // Render QR menggunakan QRCode.js (butuh div, bukan canvas)
        new QRCode(canvas, {
            text:           qrString,
            width:          220,
            height:         220,
            colorDark:      '#1a1a1a',
            colorLight:     '#ffffff',
            correctLevel:   QRCode.CorrectLevel.M,
        });

        // Hitung waktu expiry & mulai countdown
        let expiryDate = null;
        if (expiryTime) {
            // Format dari Midtrans: "2024-01-01 12:30:00" (WIB / UTC+7)
            // Coba parse langsung; jika gagal, pakai fallback 15 menit
            expiryDate = new Date(expiryTime.replace(' ', 'T') + '+07:00');
            if (isNaN(expiryDate.getTime())) {
                expiryDate = new Date(Date.now() + 15 * 60 * 1000);
            }
        } else {
            expiryDate = new Date(Date.now() + 15 * 60 * 1000);
        }

        startCountdown(expiryDate);

        // Tampilkan QR display
        document.getElementById('qr-loading').classList.add('hidden');
        document.getElementById('qr-display').classList.remove('hidden');
    }

    // ── Countdown timer ──────────────────────────────────────────────────────
    function startCountdown(expiryDate) {
        if (countdownInterval) clearInterval(countdownInterval);

        const countdownEl  = document.getElementById('qr-countdown');
        const expiredMsgEl = document.getElementById('qr-expired-msg');
        const expiryWrapEl = document.getElementById('qr-expiry-wrap');

        function tick() {
            const remaining = expiryDate - Date.now();

            if (remaining <= 0) {
                clearInterval(countdownInterval);
                countdownEl.parentElement.classList.add('hidden');
                expiredMsgEl.classList.remove('hidden');

                // Disable download button
                const dlBtn = document.getElementById('btn-download-qris');
                if (dlBtn) {
                    dlBtn.disabled = true;
                    dlBtn.classList.add('opacity-40', 'cursor-not-allowed');
                }
                return;
            }

            const totalSec = Math.floor(remaining / 1000);
            const min      = Math.floor(totalSec / 60).toString().padStart(2, '0');
            const sec      = (totalSec % 60).toString().padStart(2, '0');
            countdownEl.textContent = `${min}:${sec}`;

            // Warning merah saat < 2 menit
            if (totalSec < 120) {
                countdownEl.classList.remove('text-gray-700');
                countdownEl.classList.add('text-red-500');
            }
        }

        tick(); // jalankan langsung
        countdownInterval = setInterval(tick, 1000);
    }

    // ── Download QR sebagai PNG ──────────────────────────────────────────────
    function downloadQris() {
        const imgEl = document.querySelector('#qr-canvas img');
        if (!imgEl) return;

        const link    = document.createElement('a');
        link.download = 'qris-ayambakarin-{{ $order->id }}.png';
        link.href     = imgEl.src;
        link.click();
    }

    // ── Polling status pembayaran ────────────────────────────────────────────
    function startPolling() {
        if (pollInterval) clearInterval(pollInterval);

        pollInterval = setInterval(async () => {
            if (isRedirecting) return;

            try {
                const res  = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();

                if (data.payment_status === 'paid') {
                    isRedirecting = true;
                    clearInterval(pollInterval);

                    // Tampilkan sukses sebentar lalu redirect
                    document.getElementById('poll-indicator').classList.add('hidden');
                    document.getElementById('payment-success').classList.remove('hidden');

                    setTimeout(() => {
                        window.location.href = statusUrl;
                    }, 1200);
                }
            } catch (e) {
                // Lanjutkan polling meski ada error jaringan sementara
                document.getElementById('poll-text').textContent = 'Koneksi terputus, mencoba lagi...';
                setTimeout(() => {
                    if (!isRedirecting) {
                        document.getElementById('poll-text').textContent = 'Menunggu pembayaran...';
                    }
                }, 3000);
            }
        }, 3000); // polling setiap 3 detik
    }

    // ── Tampilkan error ──────────────────────────────────────────────────────
    function showError(title, message) {
        document.getElementById('qr-loading').classList.add('hidden');
        document.getElementById('qr-display').classList.add('hidden');
        document.getElementById('qr-error-title').textContent = title;
        document.getElementById('qr-error-text').textContent  = message;
        document.getElementById('qr-error').classList.remove('hidden');
    }

    // Mulai saat halaman siap
    document.addEventListener('DOMContentLoaded', loadQris);
</script>
@endpush
@endsection
