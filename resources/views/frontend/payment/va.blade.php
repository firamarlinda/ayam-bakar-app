@extends('layouts.frontend')

@section('title', 'Pembayaran Virtual Account — Ayam Bakarin!')

@section('content')

@php
    $bankMeta = [
        'bca'     => ['name' => 'BCA',          'logo' => 'bca',     'color' => '#0060AF'],
        'bri'     => ['name' => 'BRI',          'logo' => 'bri',     'color' => '#003087'],
        'bni'     => ['name' => 'BNI',          'logo' => 'bni',     'color' => '#1A3263'],
        'permata' => ['name' => 'Permata',      'logo' => 'permata', 'color' => '#E3001B'],
        'cimb'    => ['name' => 'CIMB Niaga',   'logo' => 'cimb',    'color' => '#C8102E'],
        'mandiri' => ['name' => 'Mandiri Bill', 'logo' => 'mandiri', 'color' => '#003087'],
        'danamon' => ['name' => 'Danamon',      'logo' => 'danamon', 'color' => '#E4002B'],
        'bsi'     => ['name' => 'BSI',          'logo' => 'bsi',     'color' => '#00703C'],
        'seabank' => ['name' => 'SeaBank',      'logo' => 'seabank', 'color' => '#2DC2C8'],
    ];

    $bank     = $bankMeta[$vaBank] ?? $bankMeta['bca'];
    $vaNumber = $vaData['va_number'] ?? '-';
    $billCode = $vaData['bill_code'] ?? null; // khusus Mandiri Bill

    // Format expiry
    $expiry = '-';
    if (! empty($vaData['expiry_time'])) {
        try {
            $expiry = \Carbon\Carbon::parse($vaData['expiry_time'])->locale('id')->isoFormat('D MMM YYYY, HH:mm') . ' WIB';
        } catch (\Exception) {
            $expiry = $vaData['expiry_time'];
        }
    }

    $instructions = [
        'bca' => [
            'ATM BCA' => [
                'Masukkan kartu ATM dan PIN kamu',
                'Pilih menu <strong>Transaksi Lainnya → Transfer → ke Rekening BCA Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Periksa nama merchant dan jumlah tagihan, lalu konfirmasi',
            ],
            'm-BCA' => [
                'Login ke aplikasi <strong>m-BCA</strong>',
                'Pilih <strong>m-Transfer → BCA Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Masukkan PIN m-BCA untuk konfirmasi',
            ],
        ],
        'bri' => [
            'Mobile Banking BRI' => [
                'Login ke aplikasi <strong>BRImo</strong>',
                'Pilih <strong>Transfer → Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi nominal dan selesaikan transaksi',
            ],
        ],
        'bni' => [
            'Mobile Banking BNI' => [
                'Login ke aplikasi <strong>BNI Mobile Banking</strong>',
                'Pilih <strong>Transfer → Virtual Account Billing</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi transaksi dengan password / OTP',
            ],
        ],
        'permata' => [
            'PermataMobile X' => [
                'Login ke aplikasi <strong>PermataMobile X</strong>',
                'Pilih <strong>Bayar Tagihan → Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi pembayaran',
            ],
        ],
        'cimb' => [
            'OCTO Mobile' => [
                'Login ke aplikasi <strong>OCTO Mobile</strong>',
                'Pilih <strong>Transfer → Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi pembayaran',
            ],
        ],
        'mandiri' => [
            'Livin\' by Mandiri' => [
                'Login ke aplikasi <strong>Livin\' by Mandiri</strong>',
                'Pilih <strong>Bayar → Multipayment</strong>',
                'Cari atau masukkan kode perusahaan <strong>70018</strong>',
                'Masukkan nomor VA di atas sebagai nomor tagihan',
                'Konfirmasi pembayaran',
            ],
        ],
        'danamon' => [
            'D-Bank PRO' => [
                'Login ke aplikasi <strong>D-Bank PRO</strong>',
                'Pilih <strong>Transfer → Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi pembayaran',
            ],
        ],
        'bsi' => [
            'BSI Mobile' => [
                'Login ke aplikasi <strong>BSI Mobile</strong>',
                'Pilih <strong>Bayar → Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi dengan PIN / biometrik',
            ],
        ],
        'seabank' => [
            'Aplikasi SeaBank' => [
                'Login ke aplikasi <strong>SeaBank</strong>',
                'Pilih <strong>Transfer → Virtual Account</strong>',
                'Masukkan nomor Virtual Account di atas',
                'Konfirmasi pembayaran',
            ],
        ],
    ];

    $bankInstructions = $instructions[$vaBank] ?? $instructions['bca'];
    $expiry = now()->addHours(24)->format('d M Y, H:i') . ' WIB';
@endphp

<!-- Top AppBar -->
<header class="sticky top-0 left-0 w-full z-50 flex items-center justify-between px-4 py-3 bg-white shadow-sm border-b border-gray-100">
    <div class="flex items-center gap-2">
        <a href="{{ route('menu.index') }}"
           class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors active:scale-95">
            <span class="material-symbols-outlined text-gray-600">arrow_back</span>
        </a>
        <img src="{{ asset('images/logo-ayam-bakarin.svg') }}" alt="Ayam Bakarin!" class="h-8">
    </div>
    @if($order->restaurantTable)
        <div class="flex items-center bg-gray-100 px-3 py-1 rounded-full">
            <span class="material-symbols-outlined text-gray-500 mr-1" style="font-size:16px;">table_restaurant</span>
            <span class="text-sm font-semibold text-gray-700">Meja {{ $order->restaurantTable->table_number }}</span>
        </div>
    @endif
</header>

<main class="pt-0 pb-10 bg-gray-50 min-h-screen">

    {{-- ── Header Info ────────────────────────────────────────────────────── --}}
    <section class="bg-white px-4 pt-5 pb-5 border-b border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-widest font-semibold">Nomor Pesanan</p>
                <p class="text-2xl font-black text-primary">#{{ $order->id }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Total Tagihan</p>
                <p class="text-xl font-black text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>
        {{-- Expiry badge --}}
        <div class="flex items-center gap-1.5 text-xs text-amber-600 bg-amber-50 border border-amber-200 rounded-full px-3 py-1.5 w-fit">
            <span class="material-symbols-outlined" style="font-size:14px;">schedule</span>
            Bayar sebelum {{ $expiry }}
        </div>
    </section>

    {{-- ── Nomor Virtual Account ──────────────────────────────────────────── --}}
    <section class="px-4 pt-5 pb-3">
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
            {{-- Bank header --}}
            <div class="flex items-center gap-3 px-4 py-3 border-b border-gray-100">
                <div class="w-28 flex items-center">
                    @include('components.bank-logo.' . $bank['logo'])
                </div>
                <div class="ml-auto">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Virtual Account</span>
                </div>
            </div>

            {{-- VA Number --}}
            <div class="px-4 py-4">
                @if($vaBank === 'mandiri' && $billCode)
                <div class="mb-4">
                    <p class="text-xs text-gray-400 mb-1">Kode Perusahaan (Biller Code)</p>
                    <p class="text-2xl font-black text-gray-900 tracking-widest font-mono mb-2" id="bill-code">{{ $billCode }}</p>
                    <button onclick="copyText('bill-code', this)"
                            class="flex items-center gap-1.5 text-sm font-semibold text-primary bg-primary/5 border border-primary/20 px-4 py-2 rounded-full hover:bg-primary/10 active:scale-95 transition-all">
                        <span class="material-symbols-outlined" style="font-size:16px;">content_copy</span>
                        <span>Salin Kode</span>
                    </button>
                </div>
                @endif
                <p class="text-xs text-gray-400 mb-1">{{ $vaBank === 'mandiri' ? 'Nomor Tagihan (Bill Key)' : 'Nomor Virtual Account' }}</p>
                <p class="text-2xl font-black text-gray-900 tracking-widest font-mono break-all mb-2" id="va-number">{{ $vaNumber }}</p>
                <button onclick="copyVa()"
                        id="btn-copy"
                        class="flex items-center gap-1.5 text-sm font-semibold text-primary bg-primary/5 border border-primary/20 px-4 py-2 rounded-full hover:bg-primary/10 active:scale-95 transition-all">
                    <span class="material-symbols-outlined" style="font-size:16px;" id="copy-icon">content_copy</span>
                    <span id="copy-text">Salin Nomor VA</span>
                </button>
            </div>

            {{-- Nominal --}}
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <span class="text-sm text-gray-500">Nominal Transfer</span>
                <span class="text-base font-black text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Copy toast --}}
        <div id="copy-toast"
             class="hidden mt-3 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 text-sm font-semibold px-4 py-2.5 rounded-xl">
            <span class="material-symbols-outlined" style="font-size:16px;font-variation-settings:'FILL' 1;">check_circle</span>
            Nomor VA berhasil disalin!
        </div>
    </section>

    {{-- ── Instruksi Pembayaran ───────────────────────────────────────────── --}}
    <section class="px-4 pb-4">
        <h2 class="text-sm font-bold text-gray-700 uppercase tracking-widest mb-3">Cara Pembayaran</h2>

        @php $tabIndex = 0; @endphp
        @foreach($bankInstructions as $channel => $steps)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm mb-3 overflow-hidden">
            <button type="button"
                    onclick="toggleAccordion({{ $tabIndex }})"
                    class="w-full flex items-center justify-between px-4 py-3.5 text-left">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary" style="font-size:20px;">smartphone</span>
                    <span class="text-sm font-bold text-gray-900">{{ $channel }}</span>
                </div>
                <span class="material-symbols-outlined text-gray-400 transition-transform duration-200"
                      id="chevron-{{ $tabIndex }}" style="font-size:20px;">expand_more</span>
            </button>
            <div id="accordion-{{ $tabIndex }}" class="{{ $tabIndex === 0 ? '' : 'hidden' }} border-t border-gray-100 px-4 py-3">
                <ol class="space-y-2.5">
                    @foreach($steps as $i => $step)
                    <li class="flex items-start gap-3">
                        <span class="flex-shrink-0 w-5 h-5 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center mt-0.5">{{ $i + 1 }}</span>
                        <span class="text-sm text-gray-600 leading-relaxed">{!! $step !!}</span>
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>
        @php $tabIndex++; @endphp
        @endforeach
    </section>

    {{-- ── Ringkasan Pesanan ──────────────────────────────────────────────── --}}
    <section class="px-4 pb-4">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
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
                            <p class="text-xs text-gray-400">×{{ $item->quantity }}</p>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-800 flex-shrink-0">
                        Rp {{ number_format($item->price_at_order * $item->quantity, 0, ',', '.') }}
                    </p>
                </div>
                @endforeach
            </div>
            <div class="mt-3 pt-3 border-t border-gray-200 flex items-center justify-between">
                <span class="text-sm font-bold text-gray-900">Total</span>
                <span class="text-base font-black text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    {{-- ── Cek Status ─────────────────────────────────────────────────────── --}}
    <section class="px-4 pb-8">
        {{-- Sukses state --}}
        <div id="payment-success" class="hidden mb-4 bg-green-50 border border-green-200 rounded-2xl px-4 py-4 text-center">
            <span class="material-symbols-outlined text-green-500 block mb-1" style="font-size:36px;font-variation-settings:'FILL' 1;">check_circle</span>
            <p class="text-sm font-bold text-green-700">Pembayaran Berhasil!</p>
            <p class="text-xs text-green-600">Mengalihkan ke status pesanan...</p>
        </div>

        {{-- Belum terbayar feedback --}}
        <div id="payment-pending" class="hidden mb-4 bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3 flex items-center gap-3">
            <span class="material-symbols-outlined text-amber-500 flex-shrink-0" style="font-size:20px;">hourglass_top</span>
            <p class="text-sm text-amber-700">Pembayaran belum terdeteksi. Pastikan transfer sudah dilakukan, lalu cek lagi.</p>
        </div>

        <button type="button"
                id="btn-check-status"
                onclick="checkPaymentStatus()"
                class="w-full flex items-center justify-center gap-2 bg-primary text-white py-4 rounded-2xl text-base font-bold shadow-lg shadow-primary/20 active:scale-[0.98] transition-all">
            <span class="material-symbols-outlined" id="btn-icon" style="font-size:20px;">refresh</span>
            <span id="btn-text">Cek Status Pembayaran</span>
        </button>

        <p class="text-xs text-center text-gray-400 mt-3">
            Klik setelah melakukan transfer untuk mengecek status pembayaran
        </p>
    </section>

</main>

<script>
    const pollUrl   = '{{ route('order.poll', $order->id) }}';
    const statusUrl = '{{ route('order.status', $order->id) }}';
    let isChecking  = false;

    async function checkPaymentStatus() {
        if (isChecking) return;
        isChecking = true;

        const btn     = document.getElementById('btn-check-status');
        const btnIcon = document.getElementById('btn-icon');
        const btnText = document.getElementById('btn-text');
        const pendingEl = document.getElementById('payment-pending');
        const successEl = document.getElementById('payment-success');

        // Loading state
        btn.disabled = true;
        btn.classList.add('opacity-80');
        btnIcon.innerHTML = '<svg class="animate-spin" style="width:20px;height:20px;" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';
        btnText.textContent = 'Mengecek...';
        pendingEl.classList.add('hidden');

        try {
            const res  = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            if (data.payment_status === 'paid') {
                // Paid — tampilkan sukses lalu redirect
                successEl.classList.remove('hidden');
                btn.classList.add('hidden');
                setTimeout(() => { window.location.href = statusUrl; }, 1500);
                return;
            }

            // Belum paid — kembalikan tombol, tampilkan feedback
            pendingEl.classList.remove('hidden');

        } catch (e) {
            pendingEl.querySelector('p').textContent = 'Gagal mengecek status. Periksa koneksi internet kamu.';
            pendingEl.classList.remove('hidden');
        }

        // Reset tombol
        btn.disabled = false;
        btn.classList.remove('opacity-80');
        btnIcon.outerHTML = '<span class="material-symbols-outlined" id="btn-icon" style="font-size:20px;">refresh</span>';
        btnText.textContent = 'Cek Status Pembayaran';
        isChecking = false;
    }
    // ── Copy VA number ───────────────────────────────────────────────────────
    function copyVa() {
        const va = document.getElementById('va-number').textContent.trim();
        copyText('va-number', document.getElementById('btn-copy'));
    }

    function copyText(elementId, btn) {
        const text  = document.getElementById(elementId).textContent.trim();
        const icon  = btn.querySelector('.material-symbols-outlined') ?? btn;
        const label = btn.querySelector('span:last-child') ?? btn;
        const toast = document.getElementById('copy-toast');

        navigator.clipboard.writeText(text).then(() => {
            if (icon && icon !== btn) icon.textContent = 'check';
            if (label && label !== btn) label.textContent = 'Tersalin!';
            btn.classList.add('bg-green-50', 'border-green-300', 'text-green-700');
            btn.classList.remove('bg-primary/5', 'border-primary/20', 'text-primary');
            if (toast) toast.classList.remove('hidden');

            setTimeout(() => {
                if (icon && icon !== btn) icon.textContent = 'content_copy';
                if (label && label !== btn) label.textContent = 'Salin';
                btn.classList.remove('bg-green-50', 'border-green-300', 'text-green-700');
                btn.classList.add('bg-primary/5', 'border-primary/20', 'text-primary');
                if (toast) toast.classList.add('hidden');
            }, 2500);
        });
    }

    // ── Accordion instruksi ──────────────────────────────────────────────────
    function toggleAccordion(index) {
        const content = document.getElementById('accordion-' + index);
        const chevron = document.getElementById('chevron-' + index);
        const isHidden = content.classList.contains('hidden');

        content.classList.toggle('hidden', !isHidden);
        chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
    }

    // Buka accordion pertama by default
    document.addEventListener('DOMContentLoaded', () => {
        const chevron0 = document.getElementById('chevron-0');
        if (chevron0) chevron0.style.transform = 'rotate(180deg)';
    });
</script>

@endsection
