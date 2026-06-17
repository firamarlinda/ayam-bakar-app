@extends('layouts.admin')

@section('title', 'Menu')
@section('page-title', 'Manajemen Menu')

@section('content')

{{-- ── Header bar ── --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Manajemen Menu</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $menuItems->count() }} item menu terdaftar.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.menu.create') }}"
           class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
           style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
            <i class="fa-solid fa-plus text-sm"></i>
            <span>Tambah Menu</span>
        </a>
    </div>
</div>

{{-- ── Summary cards per kategori ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
        $catColors = [
            'main'    => ['bg' => '', 'border' => 'border-orange-200', 'icon_bg' => 'bg-orange-100', 'icon' => 'text-orange-600', 'count' => 'text-orange-700', 'label' => 'text-orange-500', 'fa' => 'fa-drumstick-bite'],
            'sides'   => ['bg' => '', 'border' => 'border-yellow-200', 'icon_bg' => 'bg-yellow-100', 'icon' => 'text-yellow-600', 'count' => 'text-yellow-700', 'label' => 'text-yellow-600', 'fa' => 'fa-bowl-rice'],
            'drinks'  => ['bg' => '',   'border' => 'border-blue-200',   'icon_bg' => 'bg-blue-100',   'icon' => 'text-blue-600',   'count' => 'text-blue-700',   'label' => 'text-blue-500',   'fa' => 'fa-beer-mug-empty'],
            'bundles' => ['bg' => '',  'border' => 'border-green-200',  'icon_bg' => 'bg-green-100',  'icon' => 'text-green-600',  'count' => 'text-green-700',  'label' => 'text-green-500',  'fa' => 'fa-gifts'],
        ];
    @endphp

    @foreach ($categories as $cat)
        @php $cs = $catColors[$cat->value] ?? ['bg'=>'bg-gray-50','border'=>'border-gray-200','icon_bg'=>'bg-gray-100','icon'=>'text-gray-600','count'=>'text-gray-700','label'=>'text-gray-500','fa'=>'fa-utensils']; @endphp
        <div class="rounded-2xl {{ $cs['bg'] }} border {{ $cs['border'] }} p-4 shadow-theme-xs flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $cs['icon_bg'] }}">
                <i class="fa-solid {{ $cs['fa'] }} text-base {{ $cs['icon'] }}"></i>
            </span>
            <div>
                <p class="text-2xl font-bold {{ $cs['count'] }}">{{ $byCategory->get($cat->value, collect())->count() }}</p>
                <p class="text-xs font-medium {{ $cs['label'] }} uppercase tracking-wide mt-0.5">{{ $cat->label() }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- ── Tabel per kategori ── --}}
@foreach ($categories as $cat)
    @if ($byCategory->has($cat->value))
        @php $cs = $catColors[$cat->value] ?? ['bg'=>'bg-gray-50','border'=>'border-gray-200','icon_bg'=>'bg-gray-100','icon'=>'text-gray-600','count'=>'text-gray-700','label'=>'text-gray-500','fa'=>'fa-utensils']; @endphp
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">

            {{-- Card header --}}
            <div class="flex items-center justify-between px-5 py-4 sm:px-6 sm:py-5"
                 style="border-bottom: 2px solid #E63946;">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg {{ $cs['icon_bg'] }}">
                        <i class="fa-solid {{ $cs['fa'] }} text-sm {{ $cs['icon'] }}"></i>
                    </span>
                    <h3 class="text-base font-semibold text-gray-800">{{ $cat->label() }}</h3>
                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600">
                        {{ $byCategory[$cat->value]->count() }} item
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Menu</th>
                            <th class="px-5 py-3 text-left">Harga</th>
                            <th class="px-5 py-3 text-left">Rating</th>
                            <th class="px-5 py-3 text-left">Stok</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($byCategory[$cat->value] as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        @if ($item->image)
                                            <img src="{{ $item->image }}" alt="{{ $item->name }}"
                                                 class="w-10 h-10 rounded-lg object-cover flex-shrink-0" loading="lazy">
                                        @else
                                            <div class="w-10 h-10 rounded-lg {{ $cs['icon_bg'] }} flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid {{ $cs['fa'] }} text-base {{ $cs['icon'] }}"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $item->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $item->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 font-medium text-gray-700">
                                    {{ $item->displayPrice() }}
                                </td>
                                <td class="px-5 py-3">
                                    <x-admin.menu-rating-display :item="$item" />
                                </td>
                                <td class="px-5 py-3">
                                  {{ $item->stock }}
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        {{-- Detail --}}
                                        <a href="{{ route('admin.menu.show', $item) }}"
                                           title="Lihat Detail"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                            <i class="fa-solid fa-eye text-sm"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.menu.edit', $item) }}"
                                           title="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                            <i class="fa-solid fa-pen text-sm"></i>
                                        </a>

                                        {{-- Hapus --}}
                                        <button type="button"
                                                title="Hapus"
                                                onclick="confirmDelete('{{ route('admin.menu.destroy', $item) }}', '{{ addslashes($item->name) }}')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endforeach

{{-- Empty state --}}
@if ($menuItems->isEmpty())
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
        <div class="py-16 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 mx-auto mb-3">
                <i class="fa-solid fa-utensils text-2xl text-gray-400"></i>
            </span>
            <p class="text-sm font-medium text-gray-500 mb-1">Belum ada menu.</p>
            <p class="text-xs text-gray-400 mb-4">Mulai tambahkan menu makanan atau minuman.</p>
            <a href="{{ route('admin.menu.create') }}"
               class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
               style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                <i class="fa-solid fa-plus text-sm"></i>
                Tambah Menu Pertama
            </a>
        </div>
    </div>
@endif

{{-- ── Modal Delete ── --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
