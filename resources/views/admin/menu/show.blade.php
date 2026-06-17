@extends('layouts.admin')

@section('title', $menuItem->name)
@section('page-title', 'Detail Menu')

@section('content')

{{-- ── Breadcrumb / back ── --}}
<div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <a href="{{ route('admin.menu.index') }}"
       class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        Kembali ke Daftar Menu
    </a>

    <div class="grid grid-cols-2 sm:flex items-center gap-2 w-full sm:w-auto">
        <a href="{{ route('admin.menu.edit', $menuItem) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors shadow-theme-xs w-full sm:w-auto">
            <i class="fa-solid fa-pen text-sm"></i>
            Edit Menu
        </a>

        <button type="button"
                onclick="confirmDelete('{{ route('admin.menu.destroy', $menuItem) }}', '{{ addslashes($menuItem->name) }}')"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-error-200 bg-error-50 px-4 py-2.5 text-sm font-semibold text-error-600 hover:bg-error-100 transition-colors shadow-theme-xs w-full sm:w-auto">
            <i class="fa-solid fa-trash text-sm"></i>
            Hapus
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── Kolom kiri: gambar + info utama ── --}}
    <div class="lg:col-span-1 space-y-4">

        {{-- Gambar --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            @if ($menuItem->image)
                <img src="{{ $menuItem->image }}" alt="{{ $menuItem->name }}"
                     class="w-full aspect-square object-cover" loading="lazy">
            @else
                <div class="w-full aspect-square flex items-center justify-center bg-orange-50">
                    <i class="fa-solid fa-utensils text-5xl text-orange-300"></i>
                </div>
            @endif
        </div>

        {{-- Statistik cepat --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs p-5 space-y-3">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Statistik</h3>

            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="flex items-center gap-2 text-sm text-gray-500">
                    <i class="fa-solid fa-star text-yellow-400 w-4 text-center"></i>
                    Rating
                </span>
                <x-admin.menu-rating-display :item="$menuItem" :showCount="false" />
            </div>

            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="flex items-center gap-2 text-sm text-gray-500">
                    <i class="fa-solid fa-comments text-blue-400 w-4 text-center"></i>
                    Ulasan
                </span>
                <span class="text-sm font-semibold text-gray-800">
                    {{ $menuItem->customerRatingsCount() }} ulasan
                </span>
            </div>

            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="flex items-center gap-2 text-sm text-gray-500">
                    <i class="fa-solid fa-cubes text-green-400 w-4 text-center"></i>
                    Stok
                </span>
                <span class="text-sm font-semibold text-gray-800">
                    @if ($menuItem->stock >= 999)
                        <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                            <i class="fa-solid fa-infinity text-[10px]"></i> Unlimited
                        </span>
                    @elseif ($menuItem->stock > 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                            {{ $menuItem->stock }} unit
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                            <i class="fa-solid fa-ban text-[10px]"></i> Habis
                        </span>
                    @endif
                </span>
            </div>

            <div class="flex items-center justify-between py-2">
                <span class="flex items-center gap-2 text-sm text-gray-500">
                    <i class="fa-solid fa-calendar text-gray-400 w-4 text-center"></i>
                    Ditambahkan
                </span>
                <span class="text-sm font-semibold text-gray-800">
                    {{ $menuItem->created_at->format('d M Y') }}
                </span>
            </div>
        </div>
    </div>

    {{-- ── Kolom kanan: detail ── --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Info utama --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="flex items-center justify-between px-5 py-4 sm:px-6 sm:py-5"
                 style="border-bottom: 2px solid #E63946;">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-orange-50">
                        <i class="fa-solid fa-circle-info text-sm text-orange-500"></i>
                    </span>
                    <h3 class="text-base font-semibold text-gray-800">Informasi Menu</h3>
                </div>
                @php
                    $catColors = [
                        'main'    => 'bg-orange-100 text-orange-700',
                        'sides'   => 'bg-yellow-100 text-yellow-700',
                        'drinks'  => 'bg-blue-100 text-blue-700',
                        'bundles' => 'bg-green-100 text-green-700',
                    ];
                    $badgeColor = $catColors[$menuItem->category?->value] ?? 'bg-gray-100 text-gray-700';
                @endphp
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeColor }}">
                    {{ $menuItem->category?->label() }}
                </span>
            </div>

            <div class="p-5 sm:p-6 space-y-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $menuItem->name }}</h1>
                    @if ($menuItem->tagline)
                        <p class="text-sm text-gray-500 mt-1 italic">"{{ $menuItem->tagline }}"</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-tag text-orange-400"></i>
                    <span class="text-xl font-bold text-orange-600">{{ $menuItem->displayPrice() }}</span>
                    @if ($menuItem->savings)
                        <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                            <i class="fa-solid fa-scissors text-[10px]"></i>
                            Hemat {{ $menuItem->savings }}
                        </span>
                    @endif
                </div>

                @if ($menuItem->short_desc)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Deskripsi Singkat</p>
                        <p class="text-sm text-gray-700">{{ $menuItem->short_desc }}</p>
                    </div>
                @endif

                @if ($menuItem->full_desc)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Deskripsi Lengkap</p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $menuItem->full_desc }}</p>
                    </div>
                @endif

                @if ($menuItem->ingredients && count($menuItem->ingredients) > 0)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Bahan-bahan</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($menuItem->ingredients as $ingredient)
                                <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 border border-orange-200 px-2.5 py-0.5 text-xs font-medium text-orange-700">
                                    <i class="fa-solid fa-leaf text-[10px]"></i>
                                    {{ $ingredient }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-2 border-t border-gray-50">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Slug</p>
                    <code class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-lg">{{ $menuItem->slug }}</code>
                </div>
            </div>
        </div>

        {{-- Ulasan terbaru --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="flex items-center gap-2 px-5 py-4 sm:px-6 sm:py-5"
                 style="border-bottom: 2px solid #E63946;">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-yellow-50">
                    <i class="fa-solid fa-star text-sm text-yellow-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Ulasan Terbaru</h3>
                <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600">
                    {{ $menuItem->ratings->count() }}
                </span>
            </div>

            <div class="p-5 sm:p-6">
                @if ($menuItem->ratings->isEmpty())
                    <div class="py-8 text-center">
                        <i class="fa-regular fa-star text-3xl text-gray-300 mb-2"></i>
                        <p class="text-sm text-gray-400">Belum ada ulasan untuk menu ini.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($menuItem->ratings->take(5) as $rating)
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-gray-50">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600 font-semibold text-sm">
                                    {{ strtoupper(substr($rating->order->customer_name ?? 'A', 0, 1)) }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-medium text-gray-800 truncate">
                                            {{ $rating->order->customer_name ?? 'Pelanggan' }}
                                        </p>
                                        <div class="flex items-center gap-0.5 shrink-0">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fa-solid fa-star text-[10px] {{ $i <= $rating->rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    @if ($rating->comment)
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $rating->comment }}</p>
                                    @endif
                                    <p class="text-xs text-gray-400 mt-1">{{ $rating->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach

                        @if ($menuItem->ratings->count() > 5)
                            <p class="text-xs text-center text-gray-400 pt-1">
                                + {{ $menuItem->ratings->count() - 5 }} ulasan lainnya
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- ── Modal Delete ── --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
