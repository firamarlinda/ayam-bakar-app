@extends('layouts.frontend')

@section('title', 'Ayam Bakarin! - ' . (($showOrderForm ?? false) && $table ? 'Meja ' . $table->table_number : 'Scan QR Meja'))

@section('content')
<!-- TopAppBar -->
<header class="sticky top-0 left-0 w-full z-50 flex justify-between items-center px-margin-mobile py-base bg-surface shadow-[0px_4px_20px_rgba(0,0,0,0.04)]">
    <div class="flex items-center gap-2">
        <img src="{{ asset('images/logo-ayam-bakarin.svg') }}" alt="Ayam Bakarin! Logo" class="h-8">
    </div>
    @if(($showOrderForm ?? false) && $table)
        <div class="bg-primary-container px-4 py-1.5 rounded-full">
            <span class="font-label-lg text-on-primary-container">Meja {{ $table->table_number }}</span>
        </div>
    @endif
</header>

<main class="flex-1 w-full mt-0 px-margin-mobile pb-[180px] flex flex-col gap-xl">

    @if($devMode ?? false)
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <span class="font-semibold">Mode dev:</span> QR gate nonaktif (<code class="text-xs">ORDERING_QR_GATE_ENABLED=false</code>).
            Meja default #{{ $table?->table_number ?? '—' }} — ganti via <code class="text-xs">/?table=N</code> atau env <code class="text-xs">ORDERING_DEV_DEFAULT_TABLE</code>.
        </div>
    @endif

    @if(!($showOrderForm ?? false))
        {{-- Gate: wajib scan QR --}}
        <section class="flex flex-col items-center text-center py-16 gap-lg">
            <div class="w-24 h-24 rounded-full bg-primary-container flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-5xl">qr_code_scanner</span>
            </div>
            <div class="flex flex-col gap-sm max-w-sm">
                <h1 class="font-headline-md text-on-surface">Scan QR di Meja Anda</h1>
                <p class="font-body-md text-on-surface-variant">
                    Untuk memesan, arahkan kamera ke QR code yang ada di meja. Link manual tanpa QR tidak dapat digunakan.
                </p>
            </div>
            @if(!empty($gateError))
                <div class="w-full max-w-sm rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-800">
                    {{ $gateError }}
                </div>
            @endif
            <a href="{{ route('landing') }}"
               class="text-sm font-semibold text-primary underline underline-offset-2">
                Lihat halaman landing (preview)
            </a>
        </section>
    @else
        <form method="POST" action="{{ route('order.init') }}" class="flex-1 flex flex-col">
            @csrf

            <input type="hidden" name="table_id" value="{{ $table->id }}">

            <section class="relative w-full aspect-[4/3] rounded-xl overflow-hidden shadow-sm">
                <img alt="Ayam Bakar Spesial" class="w-full h-full object-cover"
                     src="{{ asset('images/menu/bundle-01-paket-maba.jpeg') }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-md">
                    <div class="text-white">
                        <p class="font-label-md opacity-90 uppercase tracking-widest">Selamat datang di</p>
                        <h2 class="font-headline-md text-headline-lg-mobile">Meja {{ $table->table_number }}</h2>
                    </div>
                </div>
            </section>

            @if($takeawayEnabled ?? false)
                <section class="flex flex-col gap-md mt-lg">
                    <h3 class="font-headline-sm text-on-surface">Mau makan di mana?</h3>
                    <div class="bg-secondary-container p-1 rounded-full flex relative h-14">
                        <div class="absolute h-[calc(100%-8px)] w-[calc(50%-4px)] bg-primary rounded-full top-1 left-1 transition-all duration-300 active-pill-shadow" id="toggle-bg"></div>
                        <button type="button" class="flex-1 z-10 font-label-lg transition-colors duration-300 text-on-primary" id="btn-dine-in" onclick="setOrderType('dine-in')">
                            Makan di Sini
                        </button>
                        <button type="button" class="flex-1 z-10 font-label-lg transition-colors duration-300 text-on-secondary-container" id="btn-takeaway" onclick="setOrderType('takeaway')">
                            Bawa Pulang
                        </button>
                    </div>
                    <input type="hidden" name="order_type" id="order_type_input" value="dine-in">
                </section>
            @else
                <input type="hidden" name="order_type" value="dine-in">
            @endif

            <section class="flex flex-col gap-3 mt-lg" id="guest-section">
                <div class="flex justify-between items-center">
                    <h3 class="text-sm font-bold text-gray-600">Jumlah orang</h3>
                </div>
                <!-- Stepper Container -->
                <div class="flex flex-row justify-between items-center p-1 bg-white border border-gray-200 rounded-2xl" style="height:58px;">
                    <!-- Minus Button -->
                    <button type="button"
                            onclick="updateGuests(-1)"
                            class="w-12 h-12 flex items-center justify-center rounded-full border border-gray-400 text-gray-400 active:scale-90 transition-transform flex-shrink-0">
                        <span class="material-symbols-outlined" style="font-size:20px;">remove</span>
                    </button>
                    <!-- Count Display -->
                    <span id="guest-count-display"
                          class="text-lg font-bold text-primary" style="min-width:2rem;text-align:center;">1</span>
                    <!-- Plus Button -->
                    <button type="button"
                            onclick="updateGuests(1)"
                            class="w-12 h-12 flex items-center justify-center rounded-full bg-primary text-white active:scale-90 transition-transform flex-shrink-0">
                        <span class="material-symbols-outlined" style="font-size:20px;">add</span>
                    </button>
                </div>
                <p class="text-xs font-medium italic text-gray-500">Kami siapkan peralatan makan sesuai jumlah orang.</p>
                <input type="hidden" name="guest_count" id="guest_count_input" value="1">
            </section>

            <section class="flex flex-col gap-md">
                <div class="flex flex-col gap-sm">
                    <label class="font-headline-sm text-on-surface" for="user-name">Nama Kamu</label>
                    <input class="w-full bg-surface-container-lowest border border-outline-variant p-4 rounded-xl focus:ring-primary focus:border-primary font-body-md text-on-surface"
                           id="user-name" name="customer_name" placeholder="cth. Budi Santoso" type="text" required>
                </div>
                <div class="flex flex-col gap-sm">
                    <label class="font-headline-sm text-on-surface" for="phone-number">Nomor HP</label>
                    <input class="w-full bg-surface-container-lowest border border-outline-variant p-4 rounded-xl focus:ring-primary focus:border-primary font-body-md text-on-surface"
                           id="phone-number" name="customer_phone" placeholder="cth. 08123456789" type="tel">
                </div>
                <p class="font-body-sm text-on-surface-variant italic">Digunakan untuk mengidentifikasi pesananmu.</p>
            </section>

            <section class="sticky bottom-0 left-0 w-full px-margin-mobile pb-lg pt-lg bg-white border-t border-outline-variant/30 z-40">
                <button type="submit" class="w-full bg-primary hover:bg-primary-container text-white py-lg rounded-xl font-headline-sm shadow-lg flex items-center justify-center gap-3 active:scale-95 transition-all duration-150 group">
                    Mulai Pesan
                    <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </button>
            </section>
        </form>
    @endif
</main>

@if($showOrderForm ?? false)
<script>
    let guestCount = 1;
    let orderType = 'dine-in';

    function updateGuests(val) {
        guestCount = Math.max(1, Math.min(10, guestCount + val));
        document.getElementById('guest_count_input').value = guestCount;
        document.getElementById('guest-count-display').innerText = guestCount;
    }

    @if($takeawayEnabled ?? false)
    function setOrderType(type) {
        orderType = type;
        document.getElementById('order_type_input').value = orderType;
        const bg = document.getElementById('toggle-bg');
        const btnDine = document.getElementById('btn-dine-in');
        const btnTake = document.getElementById('btn-takeaway');
        const guestSection = document.getElementById('guest-section');

        if (type === 'dine-in') {
            bg.style.left = '4px';
            btnDine.className = 'flex-1 z-10 font-label-lg transition-colors duration-300 text-on-primary';
            btnTake.className = 'flex-1 z-10 font-label-lg transition-colors duration-300 text-on-secondary-container';
            guestSection.style.opacity = '1';
            guestSection.style.pointerEvents = 'auto';
        } else {
            bg.style.left = 'calc(50% + 0px)';
            btnDine.className = 'flex-1 z-10 font-label-lg transition-colors duration-300 text-on-secondary-container';
            btnTake.className = 'flex-1 z-10 font-label-lg transition-colors duration-300 text-on-primary';
            guestSection.style.opacity = '0.3';
            guestSection.style.pointerEvents = 'none';
        }
    }
    @endif


</script>
@endif
@endsection
