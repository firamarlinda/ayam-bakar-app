@extends('layouts.admin')

@section('title', $trash ? 'Trash Rating' : 'Analytics Rating')
@section('page-title', $trash ? 'Trash Rating' : 'Analytics Rating')

@section('content')

@php
    $filterParams = request()->only(['menu_id', 'rating', 'date_from', 'date_to', 'search']);
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $trash ? 'Trash Rating' : 'Analytics Rating' }}</h2>
        <p class="text-sm text-gray-500 mt-1">
            @if ($trash)
                Rating yang dihapus. Bisa dipulihkan atau dihapus permanen.
            @else
                Lihat ulasan pelanggan, filter data, dan moderasi rating bermasalah.
            @endif
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ $trash ? route('admin.ratings.index', $filterParams) : route('admin.ratings.index', array_merge($filterParams, ['trash' => 1])) }}"
           class="relative inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors
                  {{ $trash ? 'border-gray-800 bg-gray-800 text-white' : 'border-gray-200 bg-white text-error-600 hover:border-error-600' }}">
            <i class="fa-solid fa-trash text-sm"></i>
            <span>{{ $trash ? 'Kembali ke Daftar' : 'Trash' }}</span>
            @if (!$trash && $trashedCount > 0)
                <span class="absolute -top-1.5 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error-500 text-[10px] font-bold text-white">
                    {{ $trashedCount > 9 ? '9+' : $trashedCount }}
                </span>
            @endif
        </a>

        @if (!$trash)
            <a href="{{ route('admin.ratings.export', $filterParams) }}"
               class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl border border-green-200 bg-green-50 px-4 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                <i class="fa-solid fa-file-csv text-sm"></i>
                <span>Export CSV</span>
            </a>
        @endif
    </div>
</div>

@if (!$trash)
    {{-- Filter form --}}
    <form method="GET" action="{{ route('admin.ratings.index') }}"
          class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="menu_id" class="mb-1.5 block text-theme-xs font-medium text-gray-600">Menu</label>
                <select name="menu_id" id="menu_id"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <option value="">Semua menu</option>
                    @foreach ($menuItems as $menu)
                        <option value="{{ $menu->id }}" @selected(request('menu_id') == $menu->id)>{{ $menu->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="rating" class="mb-1.5 block text-theme-xs font-medium text-gray-600">Bintang</label>
                <select name="rating" id="rating"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <option value="">Semua</option>
                    @for ($s = 5; $s >= 1; $s--)
                        <option value="{{ $s }}" @selected(request('rating') == (string) $s)>{{ $s }} bintang</option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="date_from" class="mb-1.5 block text-theme-xs font-medium text-gray-600">Dari tanggal</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div>
                <label for="date_to" class="mb-1.5 block text-theme-xs font-medium text-gray-600">Sampai tanggal</label>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div>
                <label for="search" class="mb-1.5 block text-theme-xs font-medium text-gray-600">Cari</label>
                <input type="search" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Nama pelanggan / komentar"
                       class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                <i class="fa-solid fa-filter text-xs"></i>
                Terapkan Filter
            </button>
            <a href="{{ route('admin.ratings.index') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 hover:border-gray-300">
                Reset
            </a>
        </div>
    </form>

    {{-- Quick filter bintang --}}
    @php $filterWithoutStars = collect($filterParams)->except('rating')->all(); @endphp
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.ratings.index', $filterWithoutStars) }}"
           class="rounded-full px-4 py-1.5 text-theme-sm font-medium transition
                  {{ !request('rating') ? 'bg-brand-500 text-white' : 'border border-gray-200 bg-white text-gray-600 hover:border-brand-300' }}">
            Semua bintang
        </a>
        @for ($s = 5; $s >= 1; $s--)
            <a href="{{ route('admin.ratings.index', array_merge($filterParams, ['rating' => $s])) }}"
               class="rounded-full px-4 py-1.5 text-theme-sm font-medium transition
                      {{ request('rating') == (string) $s ? 'bg-brand-500 text-white' : 'border border-gray-200 bg-white text-gray-600 hover:border-brand-300' }}">
                {{ $s }} <span class="text-yellow-500">★</span>
            </a>
        @endfor
    </div>
@endif

<div class="grid grid-cols-1 {{ $trash ? '' : 'lg:grid-cols-3' }} gap-6">

    @if (!$trash)
        {{-- Top rated menu --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="font-semibold text-gray-800 mb-4">Menu Terbaik <span class="font-bold text-brand-500">(Top {{ $topRated->count() }})</span></h2>
            <div class="space-y-3">
                @forelse ($topRated as $i => $item)
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-400 w-5">{{ $i + 1 }}</span>
                        @if ($item->image)
                            <img src="{{ $item->image }}" alt="{{ $item->name }}"
                                 class="w-9 h-9 rounded-lg object-cover flex-shrink-0" loading="lazy">
                        @else
                            <div class="w-9 h-9 rounded-lg bg-orange-50 flex items-center justify-center text-base flex-shrink-0">🍗</div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $item->name }}</p>
                            <p class="text-xs text-gray-400">{{ $item->customerRatingsCount() }} ulasan</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <x-admin.menu-rating-display :item="$item" :showCount="false" />
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada rating.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- All ratings --}}
    <div class="{{ $trash ? '' : 'lg:col-span-2' }} bg-white rounded-xl shadow-sm border {{ $trash ? 'border-orange-200' : 'border-gray-100' }}">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-2">
            <h2 class="flex items-center gap-2.5 font-semibold text-gray-800">
                <span>{{ $trash ? 'Rating Terhapus' : 'Semua Rating' }}</span>
                <span class="inline-flex min-h-8 min-w-8 shrink-0 items-center justify-center rounded-full bg-brand-500 px-2.5 text-sm font-bold leading-none text-white">
                    {{ $ratings->total() }}
                </span>
            </h2>
            @if ($trash)
                <span class="inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-700">
                    {{ $ratings->total() }} item
                </span>
            @endif
        </div>

        <div class="divide-y divide-gray-50">
            @forelse ($ratings as $rating)
                <div class="px-6 py-4 flex gap-4 {{ $trash ? 'bg-orange-50/30' : '' }}">
                    @if ($rating->menuItem?->image)
                        <img src="{{ $rating->menuItem->image }}" alt="{{ $rating->menuItem->name }}"
                             class="w-12 h-12 rounded-lg object-cover flex-shrink-0" loading="lazy">
                    @else
                        <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center text-xl flex-shrink-0">🍗</div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $rating->menuItem?->name ?? 'Menu dihapus' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    ulasan oleh {{ $rating->order?->customer_name ?? 'Anonim' }}
                                    · {{ ($trash ? $rating->deleted_at : $rating->created_at)?->diffForHumans() }}
                                    @if ($trash)
                                        <span class="text-orange-600">(dihapus)</span>
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <span class="text-yellow-400 text-sm">
                                    {{ str_repeat('★', $rating->rating) }}{{ str_repeat('☆', 5 - $rating->rating) }}
                                </span>

                                @if ($trash)
                                    <form method="POST" action="{{ route('admin.ratings.restore', $rating->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border border-green-200 bg-green-50 px-2 py-1 text-xs font-medium text-green-700 hover:bg-green-100"
                                                title="Pulihkan">
                                            <i class="fa-solid fa-rotate-left"></i>
                                        </button>
                                    </form>
                                    <button type="button"
                                            onclick="confirmForceDelete('{{ route('admin.ratings.force-delete', $rating->id) }}', 'Rating #{{ $rating->id }}')"
                                            class="rounded-lg border border-error-200 bg-error-50 px-2 py-1 text-xs font-medium text-error-600 hover:bg-error-100"
                                            title="Hapus permanen">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                @else
                                    @php
                                        $destroyUrl = route('admin.ratings.destroy', $rating);
                                        if (! empty($filterParams)) {
                                            $destroyUrl .= '?' . http_build_query($filterParams);
                                        }
                                        $deleteLabel = 'Rating ' . ($rating->menuItem?->name ?? '#' . $rating->id);
                                    @endphp
                                    <button type="button"
                                            onclick="confirmDelete('{{ $destroyUrl }}', '{{ addslashes($deleteLabel) }}')"
                                            class="rounded-lg border border-gray-200 bg-white px-2 py-1 text-xs font-medium text-gray-500 hover:border-error-300 hover:text-error-600"
                                            title="Hapus (moderasi)">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                        @if ($rating->comment)
                            <p class="text-sm text-gray-600 mt-1.5 bg-gray-50 rounded-lg px-3 py-2">
                                "{{ $rating->comment }}"
                            </p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-gray-500">
                    @if ($trash)
                        <p>Trash kosong.</p>
                    @else
                        <p class="font-medium text-gray-600">Belum ada ulasan pelanggan.</p>
                        <p class="mt-2 text-sm text-gray-400 max-w-md mx-auto">
                            Ulasan muncul setelah pelanggan submit rating, atau jalankan
                            <code class="text-xs bg-gray-100 px-1 rounded">php artisan db:seed --class=OrderItemRatingSeeder</code>
                            untuk data demo.
                        </p>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($ratings->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $ratings->links() }}
            </div>
        @endif
    </div>
</div>

<x-admin.modal-scripts />
<x-admin.modal-delete />
<x-admin.modal-force-delete />

@endsection
