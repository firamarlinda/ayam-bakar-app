@extends('layouts.admin')

@section('title', 'Manajemen Meja')
@section('page-title', 'Manajemen Meja')

@section('content')

{{-- ── Header bar ── --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Daftar Meja</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola meja restoran, status, dan QR code pemesanan.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        {{-- Print QR --}}
        <a href="{{ route('admin.tables.qr.print') }}"
           class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl border border-blue-700 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition-colors shadow-theme-xs">
            <i class="fa-solid fa-print text-sm"></i>
            <span>Print QR</span>
        </a>

        {{-- Generate All QR --}}
        <form method="POST" action="{{ route('admin.tables.qr.generate-all') }}" class="flex-1 sm:flex-none">
            @csrf
            <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-orange-200 bg-orange-50 px-4 py-2.5 text-sm font-semibold text-orange-700 hover:bg-orange-100 transition-colors shadow-theme-xs">
                <i class="fa-solid fa-qrcode text-sm"></i>
                <span><span class="hidden sm:inline">Generate Semua</span> QR</span>
            </button>
        </form>

        {{-- Tambah Meja --}}
        <a href="{{ route('admin.tables.create') }}"
           class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
           style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
            <i class="fa-solid fa-plus text-sm"></i>
            <span>Tambah <span class="hidden sm:inline">Meja</span></span>
        </a>
    </div>
</div>

{{-- ── Status summary cards ── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    @php
        $statusCards = [
            'available' => [
                'border'     => 'border-green-200',
                'icon_bg'    => 'bg-green-100',
                'icon'       => 'text-green-600',
                'icon_class' => 'fa-building-circle-check',
                'count'      => 'text-green-700',
                'label'      => 'text-green-500',
                'label_text' => 'Tersedia',
            ],
            'occupied' => [
                'border'     => 'border-red-200',
                'icon_bg'    => 'bg-red-100',
                'icon'       => 'text-red-600',
                'icon_class' => 'fa-user-check',
                'count'      => 'text-red-700',
                'label'      => 'text-red-500',
                'label_text' => 'Terisi',
            ],
        ];
        $totalTables = $tables->count();
    @endphp

    {{-- Total --}}
    <div class="rounded-2xl border border-orange-200 p-4 shadow-theme-xs flex items-center gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100">
            <i class="fa-solid fa-grip text-base text-orange-600"></i>
        </span>
        <div>
            <p class="text-2xl font-bold text-orange-700">{{ $totalTables }}</p>
            <p class="text-xs font-medium text-orange-500 uppercase tracking-wide mt-0.5">Total Meja</p>
        </div>
    </div>

    @foreach ($statusCards as $key => $cs)
        <div class="rounded-2xl border {{ $cs['border'] }} p-4 shadow-theme-xs flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $cs['icon_bg'] }}">
                <i class="fa-solid {{ $cs['icon_class'] }} text-base {{ $cs['icon'] }}"></i>
            </span>
            <div>
                <p class="text-2xl font-bold {{ $cs['count'] }}">{{ $stats[$key] ?? 0 }}</p>
                <p class="text-xs font-medium {{ $cs['label'] }} uppercase tracking-wide mt-0.5">{{ $cs['label_text'] }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- ── Grid Meja ── --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">

    {{-- Card header --}}
    <div class="flex items-center justify-between px-5 py-4 sm:px-6 sm:py-5"
         style="border-bottom: 2px solid #E63946;">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-50">
                <i class="fa-solid fa-grip text-sm text-brand-500"></i>
            </span>
            <h3 class="text-base font-semibold text-gray-800">Daftar Meja</h3>
        </div>

        {{-- Inisialisasi meja default --}}
        @if ($totalTables === 0)
            <form method="POST" action="{{ route('admin.tables.initialize') }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
                        style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                    <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
                    Inisialisasi 15 Meja
                </button>
            </form>
        @endif
    </div>

    <div class="p-5 sm:p-6">
        @if ($tables->isEmpty())
            {{-- Empty state --}}
            <div class="py-16 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 mx-auto mb-3">
                    <i class="fa-solid fa-chair text-2xl text-gray-400"></i>
                </span>
                <p class="text-sm font-medium text-gray-500 mb-1">Belum ada meja.</p>
                <p class="text-xs text-gray-400 mb-4">Tambah meja baru atau gunakan inisialisasi 15 meja default.</p>
                <form method="POST" action="{{ route('admin.tables.initialize') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
                            style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                        <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
                        Inisialisasi 15 Meja
                    </button>
                </form>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($tables as $table)
                    @php
                        $statusStyle = match($table->status->value) {
                            'available' => [
                                'card_bg' => 'bg-green-50',
                                'border'  => 'border-green-300',
                                'num_bg'  => 'bg-white',
                                'num_text'=> 'text-green-700',
                                'dot'     => 'bg-green-500',
                                'badge'   => 'bg-green-100 text-green-700',
                                'divider' => 'border-green-200',
                            ],
                            'occupied' => [
                                'card_bg' => 'bg-red-50',
                                'border'  => 'border-red-300',
                                'num_bg'  => 'bg-white',
                                'num_text'=> 'text-red-700',
                                'dot'     => 'bg-red-500',
                                'badge'   => 'bg-red-100 text-red-700',
                                'divider' => 'border-red-200',
                            ],
                            'reserved' => [
                                'card_bg' => 'bg-yellow-50',
                                'border'  => 'border-yellow-300',
                                'num_bg'  => 'bg-white',
                                'num_text'=> 'text-yellow-700',
                                'dot'     => 'bg-yellow-500',
                                'badge'   => 'bg-yellow-100 text-yellow-700',
                                'divider' => 'border-yellow-200',
                            ],
                            default => [
                                'card_bg' => 'bg-gray-50',
                                'border'  => 'border-gray-200',
                                'num_bg'  => 'bg-white',
                                'num_text'=> 'text-gray-600',
                                'dot'     => 'bg-gray-400',
                                'badge'   => 'bg-gray-100 text-gray-600',
                                'divider' => 'border-gray-200',
                            ],
                        };
                    @endphp

                    <div class="group relative rounded-2xl border {{ $statusStyle['border'] }} {{ $statusStyle['card_bg'] }} shadow-theme-xs hover:shadow-theme-md transition-shadow overflow-hidden flex flex-col">

                        {{-- Header: nomor meja + badge status --}}
                        <div class="flex items-center justify-between px-4 pt-4 pb-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $statusStyle['num_bg'] }} {{ $statusStyle['num_text'] }} font-bold text-xl shadow-sm">
                                {{ $table->table_number }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyle['badge'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusStyle['dot'] }}"></span>
                                {{ $table->status->label() }}
                            </span>
                        </div>

                        {{-- Info — semua teks netral agar mudah dibaca di atas bg berwarna --}}
                        <div class="px-4 pb-3 flex-1">
                            <p class="text-sm font-semibold text-gray-800">Meja #{{ $table->table_number }}</p>

                            {{-- QR status --}}
                            <div class="mt-2">
                                @if ($table->qr_code_url)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                        <i class="fa-solid fa-qrcode text-[10px]"></i>
                                        QR Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-error-200 px-2.5 py-0.5 text-xs font-semibold text-error-500">
                                        <i class="fa-solid fa-ban text-[10px]"></i>
                                        QR Belum Ada
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div class="border-t {{ $statusStyle['divider'] }} mx-4"></div>

                        {{-- Aksi — footer putih semi-transparan --}}
                        <div class="bg-white/60 flex items-center justify-between px-4 py-3 gap-1">
                            {{-- Detail --}}
                            <a href="{{ route('admin.tables.show', $table) }}"
                               title="Lihat Detail"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('admin.tables.edit', $table) }}"
                               title="Edit"
                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                <i class="fa-solid fa-pen text-sm"></i>
                            </a>

                            {{-- Generate QR --}}
                            <form method="POST" action="{{ route('admin.tables.qr.generate', $table) }}">
                                @csrf
                                <button type="submit"
                                        title="{{ $table->qr_code_url ? 'Regenerate QR' : 'Generate QR' }}"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-100 transition-colors">
                                    <i class="fa-solid fa-qrcode text-sm"></i>
                                </button>
                            </form>

                            {{-- Hapus --}}
                            <button type="button"
                                    title="Hapus"
                                    onclick="confirmDelete('{{ route('admin.tables.destroy', $table) }}', 'Meja #{{ $table->table_number }}')"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                <i class="fa-solid fa-trash text-sm"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ── Modal Delete ── --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
