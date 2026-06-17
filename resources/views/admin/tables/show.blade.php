@extends('layouts.admin')

@section('title', 'Detail Meja #' . $restaurantTable->table_number)
@section('page-title', 'Detail Meja')

@section('content')

{{-- ── Header bar ── --}}
<div class="mb-6 flex items-center justify-between gap-3">
    <a href="{{ route('admin.tables.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        Kembali ke Daftar Meja
    </a>

    <div class="flex items-center gap-2">
        {{-- Generate / Regenerate QR --}}
        <form method="POST" action="{{ route('admin.tables.qr.generate', $restaurantTable) }}">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-orange-200 bg-orange-50 px-4 py-2.5 text-sm font-semibold text-orange-700 hover:bg-orange-100 transition-colors shadow-theme-xs">
                <i class="fa-solid fa-qrcode text-xs"></i>
                {{ $restaurantTable->qr_code_url ? 'Regenerate QR' : 'Generate QR' }}
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── Kolom kiri: Info meja + QR ── --}}
    <div class="lg:col-span-1 flex flex-col gap-4">

        {{-- Meja card --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs overflow-hidden">
            {{-- Banner --}}
            <div class="h-20 flex items-end px-5 pb-3"
                 style="background: linear-gradient(135deg, #fff7ed, #ffedd5);">
            </div>

            <div class="px-5 pb-5 -mt-8">
                <div class="flex items-end justify-between mb-3">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl border-4 border-white shadow-theme-sm font-bold text-2xl bg-orange-100 text-orange-700">
                        {{ $restaurantTable->table_number }}
                    </span>
                    {{-- Status badge --}}
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $restaurantTable->status->badgeClass() }}">
                        <span class="w-1.5 h-1.5 rounded-full
                            {{ $restaurantTable->status->value === 'available' ? 'bg-green-500' : ($restaurantTable->status->value === 'occupied' ? 'bg-red-500' : 'bg-yellow-500') }}">
                        </span>
                        {{ $restaurantTable->status->label() }}
                    </span>
                </div>

                <h2 class="text-lg font-bold text-gray-800 leading-tight">
                    Meja #{{ $restaurantTable->table_number }}
                </h2>
            </div>
        </div>

        {{-- QR Code card --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">QR Code Pemesanan</h3>

            <div class="bg-gray-50 rounded-xl p-4 flex items-center justify-center min-h-[180px] mb-4">
                @if ($restaurantTable->qr_code_url)
                    <img src="{{ $restaurantTable->qr_code_url }}"
                         alt="QR Meja #{{ $restaurantTable->table_number }}"
                         class="w-full max-w-[160px] aspect-square object-contain" loading="lazy">
                @else
                    <div class="text-center text-gray-400">
                        <i class="fa-solid fa-qrcode text-4xl mb-2 block"></i>
                        <p class="text-xs">QR belum digenerate</p>
                    </div>
                @endif
            </div>

            {{-- URL order --}}
            <div class="bg-gray-50 rounded-lg px-3 py-2 mb-3">
                <p class="text-xs text-gray-500 font-medium mb-1">URL Pemesanan</p>
                <p class="text-xs text-gray-700 break-all font-mono">{{ $orderUrl }}</p>
            </div>

            @if ($restaurantTable->qr_code_url)
                <a href="{{ $restaurantTable->qr_code_url }}"
                   download="qr-meja-{{ $restaurantTable->table_number }}.svg"
                   class="inline-flex items-center justify-center gap-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-download text-xs"></i>
                    Download QR
                </a>
            @endif
        </div>

        {{-- Info singkat --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Info Meja</h3>
            <ul class="space-y-3">
                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-50">
                        <i class="fa-solid fa-hashtag text-xs text-orange-500"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Nomor Meja</p>
                        <p class="text-sm font-semibold text-gray-700">#{{ $restaurantTable->table_number }}</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-50">
                        <i class="fa-solid fa-calendar-plus text-xs text-orange-500"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Dibuat</p>
                        <p class="text-sm font-semibold text-gray-700">{{ $restaurantTable->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-xs text-gray-400">{{ $restaurantTable->created_at->diffForHumans() }}</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-50">
                        <i class="fa-solid fa-pen-to-square text-xs text-orange-500"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Terakhir Diperbarui</p>
                        <p class="text-sm font-semibold text-gray-700">{{ $restaurantTable->updated_at->format('d M Y, H:i') }}</p>
                        <p class="text-xs text-gray-400">{{ $restaurantTable->updated_at->diffForHumans() }}</p>
                    </div>
                </li>
            </ul>
        </div>

    </div>

    {{-- ── Kolom kanan: Riwayat pesanan ── --}}
    <div class="lg:col-span-2 flex flex-col gap-4">

        {{-- Statistik pesanan --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-5" style="border-bottom: 2px solid #E63946; padding-bottom: 12px;">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                    <i class="fa-solid fa-chart-bar text-xs text-brand-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Statistik Pesanan</h3>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="rounded-xl border border-gray-100 p-4 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 mx-auto mb-2">
                        <i class="fa-solid fa-receipt text-orange-500"></i>
                    </span>
                    <p class="text-xs text-gray-400 mb-0.5">Total Pesanan</p>
                    <p class="text-xl font-bold text-gray-800">{{ $orders->total() }}</p>
                </div>
                <div class="rounded-xl border border-gray-100 p-4 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 mx-auto mb-2">
                        <i class="fa-solid fa-circle-check text-green-500"></i>
                    </span>
                    <p class="text-xs text-gray-400 mb-0.5">Selesai</p>
                    <p class="text-xl font-bold text-gray-800">
                        {{ $restaurantTable->orders()->where('status', 'completed')->count() }}
                    </p>
                </div>
                <div class="rounded-xl border border-gray-100 p-4 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 mx-auto mb-2">
                        <i class="fa-solid fa-spinner text-blue-500"></i>
                    </span>
                    <p class="text-xs text-gray-400 mb-0.5">Aktif</p>
                    <p class="text-xl font-bold text-gray-800">
                        {{ $restaurantTable->orders()->whereNotIn('status', ['completed', 'cancelled'])->count() }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Riwayat pesanan --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-5" style="border-bottom: 2px solid #E63946; padding-bottom: 12px;">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                    <i class="fa-solid fa-clock-rotate-left text-xs text-brand-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Riwayat Pesanan</h3>
            </div>

            @forelse ($orders as $order)
                <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100">
                            <i class="fa-solid fa-receipt text-sm text-gray-500"></i>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-brand-500 transition-colors">
                                    Order #{{ $order->id }}
                                </a>
                            </p>
                            <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        @php
                            $statusColors = [
                                'confirmed'  => 'bg-blue-100 text-blue-700',
                                'preparing'  => 'bg-orange-100 text-orange-700',
                                'completed'  => 'bg-green-100 text-green-700',
                                'cancelled'  => 'bg-red-100 text-red-700',
                            ];
                            $sc = $statusColors[$order->status->value ?? $order->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sc }}">
                            {{ $order->status->label() ?? $order->status }}
                        </span>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $order->orderItems->count() }} item
                        </p>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-100 mx-auto mb-2">
                        <i class="fa-solid fa-receipt text-xl text-gray-400"></i>
                    </span>
                    <p class="text-sm text-gray-400">Belum ada pesanan di meja ini.</p>
                </div>
            @endforelse

            {{-- Pagination --}}
            @if ($orders->hasPages())
                <div class="mt-4 pt-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

        {{-- Aksi Cepat --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-5" style="border-bottom: 2px solid #E63946; padding-bottom: 12px;">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                    <i class="fa-solid fa-bolt text-xs text-brand-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Aksi Cepat</h3>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.tables.edit', $restaurantTable) }}"
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold bg-success-50 text-success-700 hover:bg-success-100 border border-green-200 transition-colors">
                    <i class="fa-solid fa-pen text-xs"></i>
                    Edit Meja
                </a>

                <button type="button"
                        onclick="confirmDelete('{{ route('admin.tables.destroy', $restaurantTable) }}', 'Meja #{{ $restaurantTable->table_number }}')"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold bg-error-50 text-error-600 hover:bg-error-100 border border-red-200 transition-colors">
                    <i class="fa-solid fa-trash text-xs"></i>
                    Hapus Meja
                </button>
            </div>
        </div>

    </div>
</div>

{{-- ── Modal Delete ── --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
