@extends('layouts.frontend')

@section('title', 'Menu — Ayam Bakarin!')

@section('content')
@php
    $catList = [
        'all'     => ['label' => 'Semua',          'icon' => 'apps'],
        'bundles' => ['label' => 'Paket Hemat',    'icon' => 'lunch_dining'],
        'main'    => ['label' => 'Hidangan Utama', 'icon' => 'set_meal'],
        'sides'   => ['label' => 'Pelengkap',      'icon' => 'rice_bowl'],
        'drinks'  => ['label' => 'Minuman',        'icon' => 'local_cafe'],
    ];
    $activeCat = request('category', 'all');
@endphp

<!-- Top AppBar -->
<header id="menu-appbar" class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-4 py-3 bg-white shadow-sm border-b border-gray-100">
    <div class="flex items-center gap-2">
        <img src="{{ asset('images/logo-ayam-bakarin.svg') }}" alt="Ayam Bakarin! Logo" class="h-8">
    </div>
    <div class="flex items-center gap-3">
        @if($orderTable ?? null)
            <div class="flex items-center bg-surface-container-low px-3 py-1 rounded-full">
                <span class="material-symbols-outlined text-label-md mr-1" style="font-size: 16px;">table_restaurant</span>
                <span class="font-label-md text-label-md text-on-surface">Table {{ $orderTable->table_number }}</span>
            </div>
        @endif
        <a href="{{ route('order.create') }}" class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors active:scale-95 relative">
            <span class="material-symbols-outlined text-gray-600">shopping_cart</span>
            @if(session('cart') && count(session('cart')) > 0)
                <span class="absolute -top-1 -right-1 w-5 h-5 bg-primary text-white text-xs flex items-center justify-center rounded-full font-bold">
                    {{ count(session('cart')) }}
                </span>
            @endif
        </a>
    </div>
</header>

<!-- Fixed Search Bar only -->
<div id="menu-searchbar" class="fixed top-[63px] left-0 w-full z-40 bg-white pt-3 pb-3 shadow-sm border-b border-gray-100">
    <div class="px-margin-mobile">
        <form method="GET" action="{{ route('menu.index') }}" class="relative flex items-center bg-surface-container-lowest border border-outline-variant rounded-full px-4 py-2.5 shadow-sm">
            <span class="material-symbols-outlined text-secondary mr-2" style="font-size:20px;">search</span>
            <input class="bg-transparent border-none focus:ring-0 w-full font-body-md text-on-surface placeholder:text-secondary-fixed-dim p-0 text-sm"
                   placeholder="Cari menu..." type="text" name="search" value="{{ request('search') }}">
            @if(request('search'))
                <a href="{{ route('menu.index') }}" class="ml-2 text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined" style="font-size:18px;">close</span>
                </a>
            @endif
        </form>
    </div>
</div>

<!-- ── Floating "Menu" Button (GoFood style) ─────────────────────────────── -->
<button type="button"
        onclick="openCategorySheet()"
        id="fab-menu-btn"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-2 bg-primary text-white px-5 py-3 rounded-full shadow-[0px_4px_20px_rgba(183,19,26,0.45)] active:scale-95 transition-all hover:shadow-[0px_6px_24px_rgba(183,19,26,0.55)]">
    <span class="material-symbols-outlined" style="font-size:20px;font-variation-settings:'FILL' 1;">restaurant_menu</span>
    <span class="font-label-md text-sm font-semibold tracking-wide">
        @if($activeCat !== 'all')
            {{ $catList[$activeCat]['label'] }}
        @else
            Menu
        @endif
    </span>
    @if($activeCat !== 'all')
        <span class="material-symbols-outlined" style="font-size:16px;">keyboard_arrow_up</span>
    @else
        <span class="material-symbols-outlined" style="font-size:16px;">keyboard_arrow_up</span>
    @endif
</button>

<!-- ── Category Bottom Sheet ─────────────────────────────────────────────── -->
<!-- Backdrop -->
<div id="cat-backdrop"
     onclick="closeCategorySheet()"
     class="fixed inset-0 z-[60] bg-black/40 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-300"></div>

<!-- Sheet -->
<div id="cat-sheet"
     class="fixed bottom-0 left-0 w-full z-[70] bg-white rounded-t-3xl shadow-[0px_-8px_40px_rgba(0,0,0,0.18)] translate-y-full transition-transform duration-300 ease-out">

    <!-- Handle -->
    <div class="flex justify-center pt-3 pb-1">
        <div class="w-10 h-1 bg-outline-variant rounded-full"></div>
    </div>

    <!-- Header -->
    <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
        <h2 class="font-headline-sm text-gray-900 text-base">Pilih Kategori</h2>
        <button type="button" onclick="closeCategorySheet()"
                class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 hover:bg-gray-200 transition-colors">
            <span class="material-symbols-outlined text-gray-500" style="font-size:18px;">close</span>
        </button>
    </div>

    <!-- Category Grid -->
    <div class="px-5 py-4 grid grid-cols-2 gap-3 pb-10">
        @foreach($catList as $key => $cat)
            @php
                $isActive = $activeCat === $key;
                $url = route('menu.index', array_merge(request()->except('category'), $key !== 'all' ? ['category' => $key] : []));
            @endphp
            <a href="{{ $url }}"
               class="flex items-center gap-3 px-4 py-3.5 rounded-2xl border-2 transition-all active:scale-95
                      {{ $isActive
                          ? 'bg-primary/10 border-primary text-primary'
                          : 'bg-white border-gray-200 text-gray-800 hover:border-primary/40 hover:bg-primary/5' }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
                            {{ $isActive ? 'bg-primary text-white' : 'bg-gray-100 text-gray-500' }}">
                    <span class="material-symbols-outlined" style="font-size:20px;">{{ $cat['icon'] }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-label-md text-sm font-semibold truncate">{{ $cat['label'] }}</p>
                    @if($isActive)
                        <p class="text-xs text-primary/70 font-label-md">Aktif</p>
                    @endif
                </div>
                @if($isActive)
                    <span class="material-symbols-outlined text-primary flex-shrink-0" style="font-size:18px;font-variation-settings:'FILL' 1;">check_circle</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    #cat-sheet { overscroll-behavior: contain; }
</style>

<script>
    const _container = document.querySelector('.desktop-container');

    function openCategorySheet() {
        document.getElementById('cat-backdrop').classList.remove('opacity-0', 'pointer-events-none');
        document.getElementById('cat-backdrop').classList.add('opacity-100');
        document.getElementById('cat-sheet').classList.remove('translate-y-full');
        document.getElementById('cat-sheet').classList.add('translate-y-0');
        // Lock scroll on the container only — never touch body.overflow
        // to avoid layout shift / scrollbar-width jitter
        if (_container) _container.style.overflow = 'hidden';
        // Rotate arrow
        const btn = document.getElementById('fab-menu-btn');
        btn.querySelector('.material-symbols-outlined:last-child').textContent = 'keyboard_arrow_down';
    }

    function closeCategorySheet() {
        document.getElementById('cat-backdrop').classList.add('opacity-0', 'pointer-events-none');
        document.getElementById('cat-backdrop').classList.remove('opacity-100');
        document.getElementById('cat-sheet').classList.add('translate-y-full');
        document.getElementById('cat-sheet').classList.remove('translate-y-0');
        if (_container) _container.style.overflow = '';
        // Restore arrow
        const btn = document.getElementById('fab-menu-btn');
        btn.querySelector('.material-symbols-outlined:last-child').textContent = 'keyboard_arrow_up';
    }

    // Swipe down to close
    (function() {
        const sheet = document.getElementById('cat-sheet');
        let startY = 0;
        sheet.addEventListener('touchstart', e => { startY = e.touches[0].clientY; }, { passive: true });
        sheet.addEventListener('touchend', e => {
            if (e.changedTouches[0].clientY - startY > 60) closeCategorySheet();
        }, { passive: true });
    })();
</script>

<main class="pt-[110px] pb-24 bg-white min-h-screen">
    @php
        $cart = session('cart', []);
    @endphp

    @if($menuItems->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center px-margin-mobile">
            <span class="material-symbols-outlined text-6xl text-outline-variant mb-4">search_off</span>
            <p class="font-headline-sm text-on-surface mb-1">Menu tidak ditemukan</p>
            <p class="font-body-sm text-on-surface-variant">Coba kata kunci lain atau pilih kategori berbeda.</p>
            <a href="{{ route('menu.index') }}" class="mt-4 bg-primary text-on-primary px-5 py-2 rounded-full font-label-lg text-sm">Reset Filter</a>
        </div>
    @else
        @php
            // Group by category for section headers
            $grouped = $menuItems->groupBy(fn($item) => $item->category->value);
            $catLabels = [
                'bundles' => 'Paket Hemat',
                'main'    => 'Hidangan Utama',
                'sides'   => 'Pelengkap',
                'drinks'  => 'Minuman',
            ];
        @endphp

        @foreach($grouped as $catKey => $items)
            <section class="mb-6">
                <!-- Section Header -->
                <div class="px-4 pt-4 pb-2 flex items-center gap-2 bg-white sticky top-[110px] z-30">
                    <div class="h-[3px] w-5 bg-primary rounded-full"></div>
                    <h2 class="text-sm font-bold text-gray-900">{{ $catLabels[$catKey] ?? ucfirst($catKey) }}</h2>
                    <span class="text-xs text-gray-400">({{ $items->count() }})</span>
                </div>

                <!-- Item List — horizontal card style -->
                <div class="flex flex-col gap-3 px-margin-mobile">
                    @foreach($items as $item)
                        @php
                            $inCart = isset($cart[$item->id]);
                            $cartQty = $inCart ? $cart[$item->id]['qty'] : 0;
                        @endphp
                        <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0px_2px_12px_rgba(0,0,0,0.06)] flex gap-0 menu-card" data-category="{{ $item->category->value }}" data-id="{{ $item->id }}">
                            <!-- Image -->
                            <a href="{{ route('menu.show', $item->slug) }}" class="relative flex-shrink-0 w-28 self-stretch overflow-hidden">
                                @if($item->image)
                                    <img alt="{{ $item->name }}" class="w-full h-full object-cover" src="{{ asset($item->image) }}">
                                @else
                                    <div class="w-full h-full bg-orange-50 flex items-center justify-center text-4xl">🍗</div>
                                @endif
                                @if($item->category->value === 'bundles')
                                    <div class="absolute top-1.5 left-1.5 bg-primary text-on-primary px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider">Terlaris</div>
                                @endif
                                @if(!$item->isInStock())
                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">Habis</span>
                                    </div>
                                @endif
                            </a>

                            <!-- Content -->
                            <div class="flex-1 p-3 flex flex-col justify-between min-w-0">
                                <div>
                                    <a href="{{ route('menu.show', $item->slug) }}">
                                        <h3 class="font-headline-sm text-on-surface text-sm leading-tight mb-0.5 truncate">{{ $item->name }}</h3>
                                        <p class="font-body-sm text-on-surface-variant text-xs line-clamp-2 leading-relaxed">{{ $item->short_desc }}</p>
                                    </a>
                                </div>

                                <div class="flex items-center justify-between mt-2">
                                    <span class="font-price-tag text-primary text-sm font-bold">{{ $item->displayPrice() }}</span>

                                    <!-- QTY Selector -->
                                    @if($item->isInStock())
                                        <div class="flex items-center gap-0" id="qty-control-{{ $item->id }}">
                                            @if($inCart && $cartQty > 0)
                                                <!-- Expanded: minus / count / plus -->
                                                <div class="flex items-center bg-surface-container rounded-full p-0.5 gap-0.5" id="qty-expanded-{{ $item->id }}">
                                                    <form method="POST" action="{{ route('order.cart.update') }}" class="m-0">
                                                        @csrf
                                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                                        <input type="hidden" name="quantity" value="{{ max(0, $cartQty - 1) }}">
                                                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-full bg-primary text-white active:scale-90 transition-transform">
                                                            <span class="material-symbols-outlined" style="font-size:16px;">remove</span>
                                                        </button>
                                                    </form>
                                                    <span class="px-2 font-headline-sm text-sm min-w-[1.5rem] text-center">{{ $cartQty }}</span>
                                                    <a href="{{ route('menu.show', $item->slug) }}" class="w-8 h-8 flex items-center justify-center rounded-full bg-primary text-white active:scale-90 transition-transform">
                                                        <span class="material-symbols-outlined" style="font-size:16px;">add</span>
                                                    </a>
                                                </div>
                                            @else
                                                <!-- Collapsed: single add button -->
                                                <a href="{{ route('menu.show', $item->slug) }}"
                                                   class="w-9 h-9 flex items-center justify-center rounded-full bg-primary text-white shadow-sm active:scale-90 transition-transform">
                                                    <span class="material-symbols-outlined" style="font-size:20px;">add</span>
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-on-surface-variant bg-surface-container px-2 py-1 rounded-full">Habis</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif
</main>


@endsection
