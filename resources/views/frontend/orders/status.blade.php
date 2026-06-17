@extends('layouts.frontend')

@section('title', 'Status Pesanan — Ayam Bakarin!')

@section('content')
@php
    use App\Enums\OrderStatus;
    use App\Enums\PaymentStatus;

    $s = $order->status;

    // Status terminal
    $isCancelled = $s === OrderStatus::Cancelled;
    $isCompleted = $s === OrderStatus::Completed;
    $isFinal     = $isCancelled || $isCompleted;

    // Progress tracker — 3 step
    $progressSteps = [
        ['value' => 'confirmed', 'icon' => 'check_circle', 'label' => 'Dikonfirmasi'],
        ['value' => 'preparing', 'icon' => 'restaurant',   'label' => 'Dibuat'],
        ['value' => 'completed', 'icon' => 'celebration',  'label' => 'Selesai'],
    ];

    // Map semua status ke salah satu dari 3 step di atas
    $statusToStep = [
        'pending'   => -1,         // belum di step manapun
        'confirmed' => 0,
        'preparing' => 1,
        'ready'     => 1,          // masih "Dibuat"
        'served'    => 1,          // masih "Dibuat"
        'completed' => 2,
        'cancelled' => -1,
    ];
    $currentIndex = $statusToStep[$s?->value ?? 'pending'] ?? -1;

    // Icon & warna status header
    $statusIconMap = [
        'pending'   => ['icon' => 'schedule',    'color' => 'text-yellow-500', 'bg' => 'bg-yellow-50',  'border' => 'border-yellow-200'],
        'confirmed' => ['icon' => 'check_circle','color' => 'text-blue-500',   'bg' => 'bg-blue-50',    'border' => 'border-blue-200'],
        'preparing' => ['icon' => 'restaurant',  'color' => 'text-orange-500', 'bg' => 'bg-orange-50',  'border' => 'border-orange-200'],
        'ready'     => ['icon' => 'notifications_active','color' => 'text-purple-500','bg' => 'bg-purple-50','border' => 'border-purple-200'],
        'served'    => ['icon' => 'dining',      'color' => 'text-teal-500',   'bg' => 'bg-teal-50',    'border' => 'border-teal-200'],
        'completed' => ['icon' => 'celebration', 'color' => 'text-green-600',  'bg' => 'bg-green-50',   'border' => 'border-green-200'],
        'cancelled' => ['icon' => 'cancel',      'color' => 'text-red-500',    'bg' => 'bg-red-50',     'border' => 'border-red-200'],
    ];
    $statusStyle = $statusIconMap[$s?->value ?? 'pending'] ?? $statusIconMap['pending'];
@endphp

<!-- Top AppBar -->
<header class="sticky top-0 left-0 w-full z-50 flex items-center justify-between px-4 py-3 bg-white shadow-sm border-b border-gray-100">
    <div class="flex items-center gap-2">
        <a href="{{ route('menu.index') }}"
           class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors active:scale-95">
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

    {{-- ── Status Header ──────────────────────────────────────────────────── --}}
    <section class="px-4 pt-6 pb-4">
        <div class="{{ $statusStyle['bg'] }} {{ $statusStyle['border'] }} border rounded-2xl p-6 text-center">
            <span class="material-symbols-outlined text-[64px] {{ $statusStyle['color'] }} mb-3 block"
                  style="font-variation-settings:'FILL' 1;">
                {{ $statusStyle['icon'] }}
            </span>
            <h2 class="text-xl font-bold text-gray-900 mb-1">{{ $s?->label() ?? 'Memproses' }}</h2>
            <p class="text-sm text-gray-500 mb-3">Pesanan #{{ $order->id }}</p>
            {{-- Badge status pembayaran --}}
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status?->badgeClass() ?? 'bg-gray-100 text-gray-600' }}">
                <span class="material-symbols-outlined" style="font-size:14px;">
                    {{ $order->payment_status?->value === 'paid' ? 'check_circle' : 'pending' }}
                </span>
                {{ $order->payment_status?->label() ?? 'Belum Bayar' }}
            </span>
        </div>
    </section>

    {{-- ── State Terminal: Cancelled ──────────────────────────────────────── --}}
    @if($isCancelled)
    <section class="px-4 pb-4">
        <div class="bg-red-50 border border-red-200 rounded-2xl p-5 flex items-start gap-3">
            <span class="material-symbols-outlined text-red-500 flex-shrink-0" style="font-size:24px;font-variation-settings:'FILL' 1;">cancel</span>
            <div>
                <p class="text-base font-bold text-red-800 mb-1">Pesanan Dibatalkan</p>
                <p class="text-sm text-red-600">Pesananmu telah dibatalkan. Jika ada pertanyaan, silakan hubungi kasir.</p>
            </div>
        </div>
    </section>
    @endif

    {{-- ── State Terminal: Completed ──────────────────────────────────────── --}}
    @if($isCompleted)
    <section class="px-4 pb-4">
        <div class="bg-green-50 border border-green-200 rounded-2xl p-5 flex items-start gap-3">
            <span class="material-symbols-outlined text-green-600 flex-shrink-0" style="font-size:24px;font-variation-settings:'FILL' 1;">celebration</span>
            <div>
                <p class="text-base font-bold text-green-800 mb-1">Pesanan Selesai</p>
                <p class="text-sm text-green-700">Terima kasih sudah makan di Ayam Bakarin! Sampai jumpa lagi 🍗</p>
            </div>
        </div>
    </section>
    @endif

    {{-- ── Progress Tracker (hanya untuk status non-cancelled) ─────────── --}}
    @if(!$isCancelled)
    <section class="px-4 pb-4">
        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
            <p class="text-sm font-bold text-gray-900 mb-4">Progress Pesanan</p>
            <div class="flex items-start justify-between">
                @foreach($progressSteps as $index => $step)
                    @php $isActive = $index <= $currentIndex; @endphp
                    @if($index > 0)
                        {{-- Garis penghubung --}}
                        <div class="flex-1 h-0.5 mt-5 mx-1 rounded-full {{ ($index <= $currentIndex) ? 'bg-primary' : 'bg-gray-200' }}"></div>
                    @endif
                    <div class="flex flex-col items-center" style="min-width:44px;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center
                            {{ $isActive ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400' }}
                            {{ $index === $currentIndex ? 'ring-2 ring-primary ring-offset-2' : '' }}">
                            <span class="material-symbols-outlined" style="font-size:18px;{{ $isActive ? 'font-variation-settings:\'FILL\' 1;' : '' }}">
                                {{ $step['icon'] }}
                            </span>
                        </div>
                        <span class="text-[10px] mt-1.5 text-center leading-tight
                            {{ $isActive ? 'text-gray-900 font-semibold' : 'text-gray-400' }}">
                            {{ $step['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Divider --}}
    <div class="h-2 bg-gray-100"></div>

    {{-- ── Informasi Pesanan ──────────────────────────────────────────────── --}}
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
                <span class="text-sm text-gray-500">Waktu Pesanan</span>
                <span class="text-sm text-gray-800">
                    {{ \Carbon\Carbon::parse($order->created_at)->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Nama Pemesan</span>
                <span class="text-sm font-semibold text-gray-900">{{ $order->customer_name ?? 'Tamu' }}</span>
            </div>
            @if($order->customer_phone)
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Telepon</span>
                <span class="text-sm text-gray-800">{{ $order->customer_phone }}</span>
            </div>
            @endif
        </div>
    </section>

    {{-- Divider --}}
    <div class="h-2 bg-gray-100"></div>

    {{-- ── Daftar Pesanan ─────────────────────────────────────────────────── --}}
    <section class="px-4 py-5">
        <h3 class="text-base font-bold text-gray-900 mb-4">Pesananmu</h3>
        <div class="space-y-3">
            @foreach($order->orderItems as $item)
            <div class="flex items-center gap-3 py-3 border-b border-gray-100 last:border-0">
                <div class="w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-orange-50">
                    @if($item->menuItem?->image)
                        <img alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover"
                             src="{{ asset($item->menuItem->image) }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-2xl">🍗</div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900 leading-snug">{{ $item->menuItem?->name ?? 'Menu' }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">
                        ×{{ $item->quantity }} &times; Rp {{ number_format($item->price_at_order, 0, ',', '.') }}
                    </p>
                    @if($item->special_notes)
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">📝 {{ $item->special_notes }}</p>
                    @endif
                </div>
                <p class="text-sm font-bold text-gray-900 flex-shrink-0">
                    Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                </p>
            </div>
            @endforeach
        </div>

        {{-- Total --}}
        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
            <span class="text-base font-bold text-gray-900">Total Pembayaran</span>
            <span class="text-xl font-black text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
    </section>

    {{-- ── Section Rating (served / completed) ───────────────────────────── --}}
    @if($order->canBeRated())
    <div class="h-2 bg-gray-100"></div>
    <section class="px-4 py-5">
        <h3 class="text-base font-bold text-gray-900 mb-1">Beri Rating</h3>
        <p class="text-sm text-gray-500 mb-4">Bagaimana pengalamanmu? Bantu kami jadi lebih baik.</p>

        @foreach($order->orderItems as $item)
        <div class="mb-5 bg-gray-50 rounded-2xl p-4 border border-gray-100">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 bg-orange-50">
                    @if($item->menuItem?->image)
                        <img alt="{{ $item->menuItem->name }}" class="w-full h-full object-cover"
                             src="{{ asset($item->menuItem->image) }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-lg">🍗</div>
                    @endif
                </div>
                <p class="text-sm font-bold text-gray-900">{{ $item->menuItem?->name ?? 'Menu' }}</p>
            </div>

            @if($item->rating)
                {{-- Sudah dirating — tampilkan read-only --}}
                <div class="flex items-center gap-1 mb-1">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="material-symbols-outlined {{ $i <= $item->rating->rating ? 'text-amber-400' : 'text-gray-300' }}"
                              style="font-size:22px;font-variation-settings:'FILL' 1;">star</span>
                    @endfor
                    <span class="text-sm text-gray-500 ml-1">({{ $item->rating->rating }}/5)</span>
                </div>
                @if($item->rating->comment)
                    <p class="text-sm text-gray-600 italic">"{{ $item->rating->comment }}"</p>
                @endif
                <p class="text-xs text-green-600 font-semibold mt-2 flex items-center gap-1">
                    <span class="material-symbols-outlined" style="font-size:14px;">check_circle</span>
                    Sudah dirating
                </p>
            @else
                {{-- Form rating --}}
                <form method="POST" action="{{ route('order.rating', $order->id) }}">
                    @csrf
                    <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                    <input type="hidden" name="menu_id"       value="{{ $item->menu_item_id }}">
                    <input type="hidden" name="order_id"      value="{{ $order->id }}">

                    {{-- Bintang interaktif --}}
                    <div class="flex items-center gap-1 mb-3" id="stars-{{ $item->id }}">
                        @for($i = 1; $i <= 5; $i++)
                        <button type="button"
                                onclick="setRating({{ $item->id }}, {{ $i }})"
                                class="star-btn text-gray-300 hover:text-amber-400 transition-colors active:scale-90"
                                data-value="{{ $i }}">
                            <span class="material-symbols-outlined" style="font-size:28px;font-variation-settings:'FILL' 1;">star</span>
                        </button>
                        @endfor
                        <input type="hidden" name="rating" id="rating-input-{{ $item->id }}" value="">
                    </div>

                    <textarea name="comment" rows="2"
                              placeholder="Komentar (opsional)..."
                              class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:ring-primary focus:border-primary resize-none mb-3"></textarea>

                    <button type="submit"
                            class="w-full bg-primary text-white py-2.5 rounded-xl text-sm font-bold active:scale-[0.98] transition-all">
                        Kirim Rating
                    </button>
                </form>
            @endif
        </div>
        @endforeach

        {{-- Pesan Lagi --}}
        <a href="{{ route('menu.index') }}"
           class="flex items-center justify-center gap-2 w-full border-2 border-primary text-primary py-3 rounded-2xl text-sm font-bold active:scale-[0.98] transition-all hover:bg-primary/5 mt-2">
            <span class="material-symbols-outlined" style="font-size:20px;">restaurant_menu</span>
            Pesan Lagi
        </a>
    </section>
    @endif

    {{-- ── Auto-refresh (hanya untuk status non-final) ────────────────────── --}}
    @if(!$isFinal)
    <section class="px-4 pb-6">
        <div class="bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 text-center">
            <p class="text-sm text-gray-500">
                Halaman akan diperbarui dalam
                <span id="countdown" class="font-bold text-gray-700">30</span> detik...
            </p>
        </div>
    </section>
    @push('scripts')
    <script>
        let seconds = 30;
        const el = document.getElementById('countdown');
        const timer = setInterval(() => {
            seconds--;
            if (el) el.textContent = seconds;
            if (seconds <= 0) {
                clearInterval(timer);
                location.reload();
            }
        }, 1000);
    </script>
    @endpush
    @endif

</main>

@push('scripts')
<script>
    // Rating bintang interaktif
    function setRating(itemId, value) {
        const container = document.getElementById('stars-' + itemId);
        const input     = document.getElementById('rating-input-' + itemId);
        if (!container || !input) return;

        input.value = value;

        const buttons = container.querySelectorAll('.star-btn');
        buttons.forEach((btn, index) => {
            const star = btn.querySelector('.material-symbols-outlined');
            if (index < value) {
                star.style.color = '#f59e0b'; // amber-400
            } else {
                star.style.color = '#d1d5db'; // gray-300
            }
        });
    }
</script>
@endpush

@endsection
