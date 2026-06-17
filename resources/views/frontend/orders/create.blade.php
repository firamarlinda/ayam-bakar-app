@extends('layouts.frontend')

@section('title', 'Keranjang — Ayam Bakarin!')

@section('content')
<!-- Top AppBar -->
<header class="sticky top-0 left-0 w-full z-50 flex items-center gap-3 px-4 py-3 bg-white shadow-sm">
    <a href="{{ route('menu.index') }}"
       class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors active:scale-95">
        <span class="material-symbols-outlined text-gray-600">arrow_back</span>
    </a>
    <h1 class="flex-1 text-lg font-bold text-gray-900">Keranjang</h1>
    @if(session('cart') && count(session('cart')) > 0)
        @php $totalItems = array_sum(array_column(session('cart'), 'qty')); @endphp
        <span class="bg-primary text-white text-sm font-bold px-3 py-1 rounded-full">{{ $totalItems }} Item</span>
    @endif
</header>

<main class="pt-0 pb-48 bg-white min-h-screen">

    @if(!(session('cart') && count(session('cart')) > 0))
    {{-- Empty state --}}
    <div class="flex flex-col items-center justify-center py-32 text-center px-6">
        <span class="material-symbols-outlined text-8xl text-gray-300 mb-4">shopping_cart</span>
        <p class="text-xl font-bold text-gray-800 mb-2">Keranjang kosong</p>
        <p class="text-sm text-gray-500 mb-6">Yuk, tambahkan menu favoritmu!</p>
        <a href="{{ route('menu.index') }}"
           class="bg-primary text-white px-8 py-3 rounded-full font-semibold text-base">
            Lihat Menu
        </a>
    </div>

    @else

    @php
        $subtotal = 0;
        foreach(session('cart') as $item) { $subtotal += $item['price'] * $item['qty']; }
        $total      = $subtotal;
    @endphp

    <form method="POST" action="{{ route('order.store') }}" id="order-form">
        @csrf

        {{-- ── Pesananmu ──────────────────────────────────────────────────── --}}
        <div class="px-4 pt-5 pb-2">
            <h2 class="text-base font-bold text-gray-900">Pesananmu</h2>
        </div>

        @foreach(session('cart') as $cartKey => $item)
        <div class="px-4 py-4 flex gap-4 border-b border-gray-100">
            {{-- Image --}}
            <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 bg-orange-50">
                @if(isset($item['image']) && $item['image'])
                    <img alt="{{ $item['name'] }}" class="w-full h-full object-cover"
                         src="{{ asset($item['image']) }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-3xl">🍗</div>
                @endif
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <h3 class="text-base font-bold text-gray-900 leading-snug mb-1">{{ $item['name'] }}</h3>

                @php
                    // Parse manual note dari notes string (format: "Key: val | Catatan: teks")
                    $manualNote = '';
                    if (!empty($item['notes'])) {
                        foreach(explode(' | ', $item['notes']) as $part) {
                            $part = trim($part);
                            if(str_starts_with($part, 'Catatan:')) {
                                $manualNote = trim(substr($part, strlen('Catatan:')));
                            }
                        }
                        // Jika tidak ada prefix "Catatan:", berarti seluruh notes adalah catatan manual
                        if ($manualNote === '' && !str_contains($item['notes'], ' | ') && !str_contains($item['notes'], ':')) {
                            $manualNote = trim($item['notes']);
                        }
                    }
                @endphp

                @if(!empty($item['options']) && is_array($item['options']) && count($item['options']) > 0)
                    <div class="mb-1.5 space-y-0.5">
                        @foreach($item['options'] as $optLabel => $optVal)
                            <p class="text-sm text-gray-500 leading-relaxed">
                                <span class="font-bold text-gray-700">{{ $optLabel }} :</span>
                                {{ is_array($optVal) ? implode(', ', $optVal) : $optVal }}
                            </p>
                        @endforeach
                        @if($manualNote !== '')
                            <p class="text-sm text-gray-500 leading-relaxed">
                                <span class="font-bold text-gray-700">Catatan :</span>
                                {{ $manualNote }}
                            </p>
                        @endif
                    </div>
                @elseif($manualNote !== '')
                    <p class="text-sm text-gray-500 mb-1.5 leading-relaxed">
                        <span class="font-bold text-gray-700">Catatan :</span>
                        {{ $manualNote }}
                    </p>
                @endif

                <p class="text-base font-bold text-gray-900 mb-3">
                    Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                </p>
                @if(!empty($item['addon_price']) && $item['addon_price'] > 0)
                    <p class="text-xs text-gray-400 -mt-3 mb-3">
                        Rp {{ number_format($item['base_price'], 0, ',', '.') }} + Rp {{ number_format($item['addon_price'], 0, ',', '.') }} tambahan
                    </p>
                @endif

                {{-- Edit + qty row --}}
                <div class="flex items-center justify-between">
                    @php $menuItemForEdit = \App\Models\MenuItem::find($item['id'] ?? null); @endphp
                    @if($menuItemForEdit)
                        <a href="{{ route('menu.show', $menuItemForEdit->slug) }}?edit_cart_key={{ urlencode($cartKey) }}"
                           class="flex items-center gap-1.5 text-gray-500 text-sm border border-gray-300 rounded-full px-3 py-1.5 hover:border-primary hover:text-primary transition-colors active:scale-95">
                            <span class="material-symbols-outlined" style="font-size:15px;">edit</span>
                            Edit
                        </a>
                    @else
                        <div></div>
                    @endif

                    <div class="flex items-center gap-3">
                        <button type="button"
                                onclick="updateCart('{{ $cartKey }}', {{ max(0, $item['qty'] - 1) }})"
                                class="w-9 h-9 flex items-center justify-center rounded-full border-2 border-gray-300 text-gray-500 hover:border-primary hover:text-primary active:scale-90 transition-all">
                            <span class="material-symbols-outlined" style="font-size:18px;">
                                {{ $item['qty'] <= 1 ? 'delete' : 'remove' }}
                            </span>
                        </button>
                        <span class="text-base font-bold text-gray-900 min-w-[1.5rem] text-center">{{ $item['qty'] }}</span>
                        <button type="button"
                                onclick="updateCart('{{ $cartKey }}', {{ $item['qty'] + 1 }})"
                                class="w-9 h-9 flex items-center justify-center rounded-full bg-primary text-white active:scale-90 transition-transform">
                            <span class="material-symbols-outlined" style="font-size:18px;">add</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Ada lagi yang mau dibeli? --}}
        <div class="px-4 py-4 flex items-center justify-between border-b border-gray-100">
            <div>
                <p class="text-base font-bold text-gray-900">Ada lagi yang mau dibeli?</p>
                <p class="text-sm text-gray-500">Masih bisa nambah menu lain, ya.</p>
            </div>
            <a href="{{ route('menu.index') }}"
               class="flex-shrink-0 border-2 border-primary text-primary text-sm font-bold px-5 py-2 rounded-full hover:bg-primary/5 active:scale-95 transition-all">
                Tambah
            </a>
        </div>

        {{-- Divider --}}
        <div class="h-2 bg-gray-100 my-0"></div>

        {{-- ── Informasi Pelanggan ────────────────────────────────────────── --}}
        <div class="px-4 py-5">
            <h2 class="text-base font-bold text-gray-900 mb-4">Informasi Pelanggan</h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Nama</span>
                    <span class="text-sm font-bold text-gray-900">{{ session('customer_name') ?? 'Tamu' }}</span>
                </div>
                @if(session('customer_phone'))
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Telepon</span>
                    <span class="text-sm text-gray-800">{{ session('customer_phone') }}</span>
                </div>
                @endif
                @if($orderTable ?? $table ?? null)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Meja</span>
                    <span class="text-sm font-bold text-gray-900">{{ ($orderTable ?? $table)->table_number }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Divider --}}
        <div class="h-2 bg-gray-100"></div>

        {{-- Divider --}}
        <div class="h-2 bg-gray-100"></div>

        {{-- ── Metode Pembayaran ──────────────────────────────────────────── --}}
        <div class="px-4 py-5">
            <h2 class="text-base font-bold text-gray-900 mb-4">Metode Pembayaran</h2>
            <div id="payment-error" class="hidden mb-3 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600 flex items-center gap-2">
                <span class="material-symbols-outlined" style="font-size:18px;">error</span>
                <span id="payment-error-text">Pilih metode pembayaran terlebih dahulu.</span>
            </div>

            {{-- Row 1: QRIS + VA --}}
            <div class="grid grid-cols-2 gap-3 mb-3">
                {{-- QRIS --}}
                <label class="relative flex flex-col gap-1 px-4 py-3.5 border-2 border-primary bg-primary/5 rounded-2xl cursor-pointer transition-all"
                       id="payment-qris-label">
                    <input checked class="hidden" name="payment_method" type="radio" value="qris"
                           onclick="selectPayment('qris')"/>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary" id="qris-icon" style="font-size:24px;">qr_code_2</span>
                        <span class="text-sm font-bold text-gray-900" id="qris-label-text">QRIS</span>
                    </div>
                    <span class="text-xs text-gray-500 pl-8" id="qris-desc">Bayar via QR Code</span>
                    <span class="material-symbols-outlined text-primary absolute top-2 right-2" id="qris-check"
                          style="font-size:18px;font-variation-settings:'FILL' 1;">check_circle</span>
                </label>

                {{-- Virtual Account --}}
                <label class="relative flex flex-col gap-1 px-4 py-3.5 border-2 border-gray-200 bg-white rounded-2xl cursor-pointer transition-all hover:border-gray-300"
                       id="payment-va-label">
                    <input class="hidden" name="payment_method" type="radio" value="va"
                           onclick="selectPayment('va')"/>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gray-400" id="va-icon" style="font-size:24px;">account_balance</span>
                        <span class="text-sm font-bold text-gray-500" id="va-label-text">Transfer VA</span>
                    </div>
                    <span class="text-xs text-gray-400 pl-8" id="va-desc">Virtual Account</span>
                    <span class="material-symbols-outlined text-primary absolute top-2 right-2 hidden" id="va-check"
                          style="font-size:18px;font-variation-settings:'FILL' 1;">check_circle</span>
                </label>
            </div>

            {{-- Row 2: Kasir (full width) --}}
            <div class="mb-3">
                <label class="relative flex flex-col gap-1 px-4 py-3.5 border-2 border-gray-200 bg-white rounded-2xl cursor-pointer transition-all hover:border-gray-300"
                       id="payment-cashier-label">
                    <input class="hidden" name="payment_method" type="radio" value="cashier"
                           onclick="selectPayment('cashier')"/>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gray-400" id="cashier-icon" style="font-size:24px;">point_of_sale</span>
                        <span class="text-sm font-bold text-gray-500" id="cashier-label-text">Kasir</span>
                    </div>
                    <span class="text-xs text-gray-400 pl-8" id="cashier-desc">Bayar langsung ke kasir</span>
                    <span class="material-symbols-outlined text-primary absolute top-2 right-2 hidden" id="cashier-check"
                          style="font-size:18px;font-variation-settings:'FILL' 1;">check_circle</span>
                </label>
            </div>

            {{-- Dropdown bank VA (muncul saat VA dipilih) --}}
            <div id="va-bank-dropdown" class="hidden">
                <input type="hidden" name="va_bank" id="va-bank-input" value="">
                <div class="border-2 border-primary rounded-2xl overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-3 bg-primary/5 border-b border-primary/20 cursor-pointer select-none"
                         onclick="toggleVaBankList()">
                        <div class="flex items-center gap-3" id="va-bank-header-content">
                            <span class="material-symbols-outlined text-primary" style="font-size:20px;">account_balance</span>
                            <span class="text-sm font-bold text-gray-900" id="va-bank-selected-text">Pilih Bank</span>
                        </div>
                        <span class="material-symbols-outlined text-primary transition-transform duration-200" id="va-bank-chevron" style="font-size:20px;">expand_more</span>
                    </div>

                    {{-- Logo bank yang dipilih, tersembunyi sampai user pilih --}}
                    @php
                        $allBanksForHeader = [
                            'bca'     => 'components.bank-logo.bca',
                            'bri'     => 'components.bank-logo.bri',
                            'bni'     => 'components.bank-logo.bni',
                            'permata' => 'components.bank-logo.permata',
                            'cimb'    => 'components.bank-logo.cimb',
                            'mandiri' => 'components.bank-logo.mandiri',
                            'danamon' => 'components.bank-logo.danamon',
                            'bsi'     => 'components.bank-logo.bsi',
                            'seabank' => 'components.bank-logo.seabank',
                        ];
                    @endphp
                    @foreach($allBanksForHeader as $bKey => $bView)
                    <div id="va-header-logo-{{ $bKey }}" class="hidden">
                        @include($bView)
                    </div>
                    @endforeach
                    <div id="va-bank-list" class="hidden divide-y divide-gray-100 bg-white">
                        @php
                            $vaBanks = [
                                ['value' => 'bca',      'label' => 'BCA VA'],
                                ['value' => 'bri',      'label' => 'BRI VA'],
                                ['value' => 'bni',      'label' => 'BNI VA'],
                                ['value' => 'permata',  'label' => 'Permata VA'],
                                ['value' => 'cimb',     'label' => 'CIMB VA'],
                                ['value' => 'mandiri',  'label' => 'Mandiri Bill'],
                                ['value' => 'danamon',  'label' => 'Danamon VA'],
                                ['value' => 'bsi',      'label' => 'BSI VA'],
                                ['value' => 'seabank',  'label' => 'SeaBank VA'],
                            ];
                        @endphp
                        @foreach($vaBanks as $bank)
                        <button type="button"
                                class="va-bank-option w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 active:bg-gray-100 transition-colors"
                                data-value="{{ $bank['value'] }}"
                                data-label="{{ $bank['label'] }}"
                                onclick="selectVaBank('{{ $bank['value'] }}', '{{ $bank['label'] }}')">
                            <div class="w-20 flex-shrink-0 flex items-center">
                                @include('components.bank-logo.' . $bank['value'])
                            </div>
                            <span class="text-sm text-gray-800 font-medium">{{ $bank['label'] }}</span>
                            <span class="material-symbols-outlined text-primary ml-auto hidden va-bank-check-{{ $bank['value'] }}"
                                  style="font-size:18px;font-variation-settings:'FILL' 1;">check_circle</span>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="h-2 bg-gray-100"></div>

        {{-- ── Ringkasan Pembayaran ───────────────────────────────────────── --}}
        <div class="px-4 py-5">
            <h2 class="text-base font-bold text-gray-900 mb-4">Ringkasan Pembayaran</h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">Subtotal</span>
                    <span class="text-sm text-gray-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                    <span class="text-base font-bold text-gray-900">Total Pembayaran</span>
                    <span class="text-base font-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </form>
    @endif
</main>

@if(session('cart') && count(session('cart')) > 0)
{{-- ── Sticky Bottom ──────────────────────────────────────────────────────── --}}
<div class="sticky bottom-0 left-0 w-full z-50 bg-white border-t border-gray-100 shadow-[0px_-4px_24px_rgba(0,0,0,0.08)] px-4 pt-3 pb-7">
    <div class="flex items-center justify-between mb-3">
        <div>
            <p class="text-xs text-gray-500">Total Pembayaran</p>
            <p class="text-lg font-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>
        <p class="text-sm text-gray-400">{{ $totalItems }} item</p>
    </div>
    <button type="submit" form="order-form" id="btn-order-submit"
            class="w-full bg-primary text-white py-4 rounded-2xl text-base font-bold shadow-lg shadow-primary/20 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
        <span class="material-symbols-outlined" id="btn-order-icon" style="font-size:20px;">receipt_long</span>
        <span id="btn-order-text">Pesan Sekarang</span>
    </button>
</div>
@endif

<script>
    function updateCart(cartKey, quantity) {
        fetch('{{ route('order.cart.update') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ cart_key: cartKey, quantity: quantity })
        }).then(res => {
            if (res.ok) window.location.reload();
        });
    }

    // ── Payment method cards config ─────────────────────────────────────────
    const PAYMENT_CARDS = {
        qris:    { label: 'payment-qris-label',    check: 'qris-check',    icon: 'qris-icon',    text: 'qris-label-text',    desc: 'qris-desc' },
        va:      { label: 'payment-va-label',       check: 'va-check',      icon: 'va-icon',      text: 'va-label-text',      desc: 'va-desc' },
        cashier: { label: 'payment-cashier-label',  check: 'cashier-check', icon: 'cashier-icon', text: 'cashier-label-text', desc: 'cashier-desc' },
    };

    const ACTIVE_LABEL   = 'relative flex flex-col gap-1 px-4 py-3.5 border-2 border-primary bg-primary/5 rounded-2xl cursor-pointer transition-all';
    const INACTIVE_LABEL = 'relative flex flex-col gap-1 px-4 py-3.5 border-2 border-gray-200 bg-white rounded-2xl cursor-pointer transition-all hover:border-gray-300';

    function selectPayment(method) {
        // Sembunyikan error
        document.getElementById('payment-error').classList.add('hidden');

        // Reset semua card
        Object.keys(PAYMENT_CARDS).forEach(key => {
            const card = PAYMENT_CARDS[key];
            document.getElementById(card.label).className = INACTIVE_LABEL;
            document.getElementById(card.check).classList.add('hidden');
            document.getElementById(card.icon).className  = 'material-symbols-outlined text-gray-400';
            document.getElementById(card.text).className  = 'text-sm font-bold text-gray-500';
            document.getElementById(card.desc).className  = 'text-xs text-gray-400 pl-8';
        });

        // Aktifkan card yang dipilih
        const active = PAYMENT_CARDS[method];
        document.getElementById(active.label).className = ACTIVE_LABEL;
        document.getElementById(active.check).classList.remove('hidden');
        document.getElementById(active.icon).className  = 'material-symbols-outlined text-primary';
        document.getElementById(active.text).className  = 'text-sm font-bold text-gray-900';
        document.getElementById(active.desc).className  = 'text-xs text-gray-500 pl-8';

        // Toggle dropdown VA
        const vaDropdown = document.getElementById('va-bank-dropdown');
        if (method === 'va') {
            vaDropdown.classList.remove('hidden');
            // Buka list jika bank belum dipilih
            if (!document.getElementById('va-bank-input').value) {
                openVaBankList();
            }
        } else {
            vaDropdown.classList.add('hidden');
            closVaBankList();
        }
    }

    // ── VA Bank dropdown helpers ─────────────────────────────────────────────
    function toggleVaBankList() {
        const list = document.getElementById('va-bank-list');
        list.classList.contains('hidden') ? openVaBankList() : closVaBankList();
    }

    function openVaBankList() {
        document.getElementById('va-bank-list').classList.remove('hidden');
        document.getElementById('va-bank-chevron').style.transform = 'rotate(180deg)';
    }

    function closVaBankList() {
        document.getElementById('va-bank-list').classList.add('hidden');
        document.getElementById('va-bank-chevron').style.transform = 'rotate(0deg)';
    }

    function selectVaBank(value, label) {
        // Set hidden input
        document.getElementById('va-bank-input').value = value;

        // Update header: sembunyikan icon default, tampilkan logo bank
        const headerContent = document.getElementById('va-bank-header-content');
        headerContent.innerHTML =
            '<div class="w-20 flex items-center">' +
            (document.getElementById('va-header-logo-' + value)?.innerHTML ?? '') +
            '</div>' +
            '<span class="text-sm font-bold text-gray-900">' + label + '</span>';

        // Reset semua checkmark bank
        document.querySelectorAll('[class*="va-bank-check-"]').forEach(el => el.classList.add('hidden'));
        // Tampilkan checkmark bank yang dipilih
        const checkEl = document.querySelector('.va-bank-check-' + value);
        if (checkEl) checkEl.classList.remove('hidden');

        // Tutup list
        closVaBankList();

        // Hilangkan error jika ada
        document.getElementById('payment-error').classList.add('hidden');
    }

    // Validasi client-side sebelum submit
    document.getElementById('order-form').addEventListener('submit', function(e) {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        if (!selected) {
            e.preventDefault();
            const errEl = document.getElementById('payment-error');
            document.getElementById('payment-error-text').textContent = 'Pilih metode pembayaran terlebih dahulu.';
            errEl.classList.remove('hidden');
            errEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // Validasi bank jika VA dipilih
        if (selected.value === 'va') {
            const vaBank = document.getElementById('va-bank-input').value;
            if (!vaBank) {
                e.preventDefault();
                const errEl = document.getElementById('payment-error');
                document.getElementById('payment-error-text').textContent = 'Pilih bank untuk Virtual Account terlebih dahulu.';
                errEl.classList.remove('hidden');
                openVaBankList();
                errEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
        }

        // Loading state — cegah double submit
        const btn     = document.getElementById('btn-order-submit');
        const btnIcon = document.getElementById('btn-order-icon');
        const btnText = document.getElementById('btn-order-text');

        btn.disabled = true;
        btn.classList.add('opacity-80', 'cursor-not-allowed');
        btnIcon.innerHTML = '<svg class="animate-spin" style="width:20px;height:20px;" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';

        const loadingText = { qris: 'Membuat pesanan...', va: 'Memproses VA...', cashier: 'Memproses...' };
        btnText.textContent = loadingText[selected.value] ?? 'Memproses...';
    });
</script>
@endsection
