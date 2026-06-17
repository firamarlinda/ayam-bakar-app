@extends('layouts.app')

@section('title', 'Riwayat Pesanan — Ayam Bakarin!')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-2">Riwayat Pesanan</h1>
    <p class="text-sm text-gray-500 mb-6">
        Masukkan nomor pesanan untuk melihat status atau riwayat pesananmu.
    </p>

    {{-- Lookup form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="POST" action="{{ route('orders.lookup') }}" class="flex gap-3">
            @csrf
            <div class="flex-1">
                <input type="number"
                       name="order_id"
                       value="{{ old('order_id') }}"
                       placeholder="Masukkan nomor pesanan (contoh: 42)"
                       min="1"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 @error('order_id') border-red-400 @enderror">
                @error('order_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition flex-shrink-0">
                Cari
            </button>
        </form>
    </div>

    {{-- Hasil pencarian --}}
    @if ($orders->isNotEmpty())
        <div class="space-y-3">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">
                {{ $orders->count() }} pesanan ditemukan
            </p>

            @foreach ($orders as $order)
                @php
                    $s = $order->status;
                @endphp
                <a href="{{ route('order.status', $order->id) }}"
                   class="block bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:border-orange-200 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-gray-800 text-sm">
                                    Pesanan #{{ $order->id }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $s?->badgeClass() }}">
                                    {{ $s?->label() }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">
                                Meja #{{ $order->restaurantTable?->table_number ?? '-' }}
                                @if ($order->customer_name)
                                    · {{ $order->customer_name }}
                                @endif
                                · {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $order->orderItems->count() }} item
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="font-bold text-orange-600 text-sm">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-orange-400 mt-1">Lihat detail →</p>
                        </div>
                    </div>

                    {{-- Item preview --}}
                    @if ($order->orderItems->isNotEmpty())
                        <div class="mt-3 pt-3 border-t border-gray-50 flex gap-2 overflow-hidden">
                            @foreach ($order->orderItems->take(3) as $item)
                                <div class="flex items-center gap-1.5 text-xs text-gray-500 bg-gray-50 rounded-lg px-2 py-1">
                                    <span>{{ $item->menuItem?->name ?? 'Menu' }}</span>
                                    <span class="text-gray-400">×{{ $item->quantity }}</span>
                                </div>
                            @endforeach
                            @if ($order->orderItems->count() > 3)
                                <span class="text-xs text-gray-400 self-center">
                                    +{{ $order->orderItems->count() - 3 }} lagi
                                </span>
                            @endif
                        </div>
                    @endif
                </a>
            @endforeach
        </div>

    @elseif (request()->filled('ids'))
        <div class="text-center py-12 text-gray-400">
            <p class="text-4xl mb-3">📋</p>
            <p class="font-medium">Pesanan tidak ditemukan.</p>
            <p class="text-sm mt-1">Coba masukkan nomor pesanan yang benar.</p>
        </div>

    @else
        <div class="text-center py-12 text-gray-400">
            <p class="text-4xl mb-3">🔍</p>
            <p class="font-medium">Masukkan nomor pesanan di atas</p>
            <p class="text-sm mt-1">Nomor pesanan ada di struk atau notifikasi yang kamu terima.</p>
        </div>
    @endif

    {{-- CTA --}}
    <div class="mt-8 text-center">
        <a href="{{ route('order.create') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-full transition text-sm">
            Buat Pesanan Baru 🍗
        </a>
    </div>
</div>
@endsection
