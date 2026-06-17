@extends('layouts.admin')

@section('title', 'Detail Transaksi #' . $paymentTransaction->id)
@section('page-title', 'Detail Transaksi')

@section('content')

@php
    use App\Enums\TransactionStatus;

    $ts = $paymentTransaction->transaction_status;
    $badgeClass = match($ts) {
        TransactionStatus::Settlement => 'bg-success-50 text-success-700',
        TransactionStatus::Pending    => 'bg-warning-50 text-warning-700',
        TransactionStatus::Expire,
        TransactionStatus::Cancel,
        TransactionStatus::Deny      => 'bg-error-50 text-error-600',
        TransactionStatus::Refund    => 'bg-blue-50 text-blue-600',
        default                      => 'bg-gray-100 text-gray-600',
    };
    $isAdminOrManager = in_array(auth()->user()?->role?->value, ['admin', 'manager']);
@endphp

{{-- ── Breadcrumb + Action bar ── --}}
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.payments.index') }}" class="hover:text-brand-500 transition-colors">Pembayaran</a>
        <i class="fa-solid fa-chevron-right text-xs text-gray-300"></i>
        <span class="font-medium text-gray-800">Transaksi #{{ $paymentTransaction->id }}</span>
    </div>

    @if ($isAdminOrManager)
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.payments.edit', $paymentTransaction) }}"
           class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-theme-xs hover:border-brand-300 hover:text-brand-600 transition-colors">
            <i class="fa-solid fa-pen text-xs"></i>
            Edit
        </a>
        <button type="button"
                onclick="confirmDelete('{{ route('admin.payments.destroy', $paymentTransaction) }}', 'Transaksi #{{ $paymentTransaction->id }}')"
                class="inline-flex items-center gap-1.5 rounded-xl border border-error-200 bg-error-50 px-4 py-2 text-sm font-medium text-error-600 shadow-theme-xs hover:bg-error-100 transition-colors">
            <i class="fa-solid fa-trash text-xs"></i>
            Hapus
        </button>
    </div>
    @endif
</div>

{{-- ── Ringkasan ── --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Status</p>
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
            {{ $ts?->label() ?? 'Belum ada status' }}
        </span>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Jumlah Dibayar</p>
        <p class="text-xl font-bold text-orange-600">
            Rp {{ number_format($paymentTransaction->gross_amount, 0, ',', '.') }}
        </p>
    </div>

    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Metode Pembayaran</p>
        @if ($paymentTransaction->payment_method)
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $paymentTransaction->payment_method->badgeClass() }}">
                {{ $paymentTransaction->payment_method->label() }}
            </span>
        @else
            <p class="text-sm text-gray-400">Belum ditentukan</p>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 space-y-6">

        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4 sm:px-6" style="border-bottom: 2px solid #E63946;">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                        <i class="fa-solid fa-money-bill-wave text-xs text-brand-500"></i>
                    </span>
                    <h3 class="text-base font-semibold text-gray-800">Informasi Transaksi</h3>
                </div>
            </div>

            <div class="px-5 py-5 sm:px-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">No. Transaksi</p>
                        <p class="text-sm font-semibold text-gray-800">#{{ $paymentTransaction->id }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Transaksi ID</p>
                        @if ($paymentTransaction->midtrans_order_id)
                            <p class="font-mono text-sm text-gray-800 break-all">{{ $paymentTransaction->midtrans_order_id }}</p>
                        @else
                            <p class="text-sm text-gray-400">Belum ada (transaksi manual)</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Order Terkait</p>
                        @if ($paymentTransaction->order)
                            <a href="{{ route('admin.orders.show', $paymentTransaction->order) }}"
                               class="text-sm font-semibold text-brand-500 hover:text-brand-600">
                                Pesanan #{{ $paymentTransaction->order->id }}
                            </a>
                        @else
                            <p class="text-sm text-gray-400">-</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Metode Pembayaran</p>
                        @if ($paymentTransaction->payment_method)
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $paymentTransaction->payment_method->badgeClass() }}">
                                {{ $paymentTransaction->payment_method->label() }}
                            </span>
                        @else
                            <p class="text-sm text-gray-400">-</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Jumlah</p>
                        <p class="text-lg font-bold text-orange-600">
                            Rp {{ number_format($paymentTransaction->gross_amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Dibuat</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $paymentTransaction->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $paymentTransaction->created_at->diffForHumans() }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Terakhir Diperbarui</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $paymentTransaction->updated_at->format('d M Y, H:i') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $paymentTransaction->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($paymentTransaction->order?->orderItems->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4 sm:px-6" style="border-bottom: 2px solid #f97316;">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-orange-50">
                            <i class="fa-solid fa-utensils text-xs text-orange-500"></i>
                        </span>
                        <h3 class="text-base font-semibold text-gray-800">Item Pesanan</h3>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-semibold text-orange-700">
                        {{ $paymentTransaction->order->orderItems->count() }} item
                    </span>
                </div>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach ($paymentTransaction->order->orderItems as $item)
                <div class="flex items-center gap-4 px-5 py-3 sm:px-6">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800">{{ $item->menuItem?->name ?? 'Menu dihapus' }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $item->quantity }}× Rp {{ number_format($item->price_at_order, 0, ',', '.') }}</p>
                    </div>
                    <p class="text-sm font-bold text-gray-800 whitespace-nowrap">
                        Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                    </p>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-3 sm:px-6 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <p class="text-sm text-gray-500">Total Tagihan</p>
                <p class="text-lg font-bold text-orange-600">
                    Rp {{ number_format($paymentTransaction->order->total_amount, 0, ',', '.') }}
                </p>
            </div>
        </div>
        @endif

    </div>

    <div class="space-y-5">

        @if ($paymentTransaction->order)
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4" style="border-bottom: 2px solid #E63946;">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-800">Pesanan</h3>
                    <a href="{{ route('admin.orders.show', $paymentTransaction->order) }}"
                       class="text-xs font-medium text-brand-500 hover:text-brand-600 transition-colors">
                        Detail →
                    </a>
                </div>
            </div>
            <div class="px-5 py-4 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-bold text-white text-sm"
                          style="background:#E63946;">
                        {{ $paymentTransaction->order->restaurantTable?->table_number ?? '?' }}
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Meja</p>
                        <p class="text-sm font-semibold text-gray-800">#{{ $paymentTransaction->order->id }}</p>
                    </div>
                </div>
                <div class="border-t border-gray-50"></div>
                <div class="space-y-2.5 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Pelanggan</span>
                        <span class="font-medium text-gray-800">{{ $paymentTransaction->order->customer_name ?? 'Anonim' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Total</span>
                        <span class="font-bold text-gray-800">Rp {{ number_format($paymentTransaction->order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Status Pesanan</span>
                        <span>@include('admin.orders._status_badge', ['status' => $paymentTransaction->order->status])</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">Pembayaran Order</span>
                        @php $ps = $paymentTransaction->order->payment_status; @endphp
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $ps?->badgeClass() }}">
                            {{ $ps?->label() ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4" style="border-bottom: 2px solid #e5e7eb;">
                <h3 class="text-sm font-semibold text-gray-800">Audit Waktu</h3>
            </div>
            <div class="px-5 py-4 space-y-3 text-sm">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-gray-500 shrink-0">Dibuat</span>
                    <span class="text-right font-medium text-gray-800">
                        {{ $paymentTransaction->created_at->format('d M Y, H:i:s') }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-2">
                    <span class="text-gray-500 shrink-0">Terakhir diperbarui</span>
                    <span class="text-right font-medium text-gray-800">
                        {{ $paymentTransaction->updated_at->format('d M Y, H:i:s') }}
                    </span>
                </div>
                @if ($paymentTransaction->midtrans_order_id)
                <div class="pt-2 border-t border-gray-50">
                    <p class="text-xs text-gray-400 mb-1">Transaksi ID</p>
                    <p class="font-mono text-xs text-gray-700 break-all">{{ $paymentTransaction->midtrans_order_id }}</p>
                </div>
                @endif
            </div>
        </div>

        @if ($isAdminOrManager)
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4" style="border-bottom: 2px solid #f97316;">
                <h3 class="text-sm font-semibold text-gray-800">Ubah Status</h3>
            </div>
            <div class="px-5 py-4">
                <form method="POST" action="{{ route('admin.payments.update', $paymentTransaction) }}">
                    @csrf @method('PATCH')
                    <select name="transaction_status"
                            class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-sm text-gray-800 mb-3 focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10">
                        @foreach (TransactionStatus::cases() as $s)
                            <option value="{{ $s->value }}" {{ $ts === $s ? 'selected' : '' }}>
                                {{ $s->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="w-full rounded-xl py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                            style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);">
                        Simpan Status
                    </button>
                </form>
            </div>
        </div>
        @endif

    </div>

</div>

<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
