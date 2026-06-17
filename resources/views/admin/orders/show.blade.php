@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->id)
@section('page-title', 'Detail Pesanan #' . $order->id)

@section('content')

@php
    use App\Enums\OrderStatus;
    use App\Enums\PaymentStatus;
    use App\Enums\PaymentMethod;

    $isAdminOrManager = in_array(auth()->user()?->role?->value, ['admin', 'manager']);
    $isStaff          = auth()->user()?->role?->value === 'staff';
    $isCashier        = auth()->user()?->role?->value === 'cashier';
    $canUpdateStatus  = $isAdminOrManager || $isStaff;
    $canUpdatePayment = $isAdminOrManager || $isCashier;

    $ratedCount = $order->orderItems->filter(fn($i) => $i->rating)->count();
    $totalItems = $order->orderItems->count();
    $avgRating  = $ratedCount > 0
        ? round($order->orderItems->filter(fn($i) => $i->rating)->avg(fn($i) => $i->rating->rating), 1)
        : null;
@endphp

{{-- ── Breadcrumb + Action bar ── --}}
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.orders.index') }}" class="hover:text-brand-500 transition-colors">Pesanan</a>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span class="font-medium text-gray-800">Pesanan #{{ $order->id }}</span>
    </div>
    @if ($isAdminOrManager)
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.orders.edit', $order) }}"
           class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium bg-success-500 text-white shadow-theme-xs hover:bg-success-700  transition-colors">
            <i class="fa-solid fa-pen text-xs text-white"></i>
            Edit Pesanan
        </a>
        <button type="button"
                onclick="confirmDelete('{{ route('admin.orders.destroy', $order) }}', 'Pesanan #{{ $order->id }}')"
                class="inline-flex items-center gap-1.5 rounded-xl border border-error-200 bg-error-50 px-4 py-2 text-sm font-medium text-error-600 shadow-theme-xs hover:bg-error-100 transition-colors">
            <i class="fa-solid fa-trash text-xs"></i>
            Hapus
        </button>
    </div>
    @endif
</div>

{{-- ── Summary stat cards ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Status Pesanan --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Status Pesanan</p>
        @include('admin.orders._status_badge', ['status' => $order->status])
        <p class="mt-2 text-xs text-gray-400">{{ $order->updated_at->diffForHumans() }}</p>
    </div>

    {{-- Status Pembayaran --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Pembayaran</p>
        @php $ps = $order->payment_status; @endphp
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $ps?->badgeClass() }}">
            {{ $ps?->label() ?? '-' }}
        </span>
        @if ($order->payment_method)
        <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $order->payment_method->badgeClass() }}">
                {{ $order->payment_method->label() }}
            </span>
        </p>
        @endif
    </div>

    {{-- Total --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Total Tagihan</p>
        <p class="text-xl font-bold text-orange-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-gray-400">{{ $totalItems }} item pesanan</p>
    </div>

    {{-- Rating --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-4 shadow-theme-xs">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-2">Rating Customer</p>
        @if ($avgRating !== null)
            <div class="flex items-center gap-1.5">
                <span class="text-xl font-bold text-yellow-500">{{ $avgRating }}</span>
                <div class="flex text-yellow-400 text-sm">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= floor($avgRating))
                            <i class="fa-solid fa-star text-xs"></i>
                        @elseif ($i - $avgRating < 1)
                            <i class="fa-solid fa-star-half-stroke text-xs"></i>
                        @else
                            <i class="fa-regular fa-star text-xs"></i>
                        @endif
                    @endfor
                </div>
            </div>
            <p class="mt-1 text-xs text-gray-400">{{ $ratedCount }}/{{ $totalItems }} item dirating</p>
        @else
            <p class="text-sm text-gray-400">Belum ada rating</p>
            <p class="mt-1 text-xs text-gray-400">{{ $order->canBeRated() ? 'Customer bisa rating' : 'Belum bisa dirating' }}</p>
        @endif
    </div>
</div>

{{-- ── Main grid: kiri (items + transaksi) | kanan (info + actions) ── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ════ KOLOM KIRI (2/3) ════ --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- ── Item Pesanan ── --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4 sm:px-6" style="border-bottom: 2px solid #E63946;">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-800">Item Pesanan</h3>
                    <span class="inline-flex items-center rounded-full bg-orange-50 px-2.5 py-0.5 text-xs font-semibold text-orange-700">
                        {{ $totalItems }} item
                    </span>
                </div>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse ($order->orderItems as $item)
                <div class="flex items-start gap-4 px-5 py-4 sm:px-6 hover:bg-gray-50/50 transition-colors">
                    {{-- Gambar menu --}}
                    @if ($item->menuItem?->image)
                        <img src="{{ $item->menuItem->image }}" alt="{{ $item->menuItem->name }}"
                             class="w-16 h-16 rounded-xl object-cover flex-shrink-0 border border-gray-100" loading="lazy">
                    @else
                        <div class="w-16 h-16 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center text-2xl flex-shrink-0">🍗</div>
                    @endif

                    {{-- Info item --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm leading-tight">
                                    {{ $item->menuItem?->name ?? 'Menu dihapus' }}
                                </p>
                                @if ($item->menuItem?->category)
                                    <span class="inline-block mt-0.5 text-xs text-gray-400">
                                        {{ $item->menuItem->category->label() }}
                                    </span>
                                @endif
                            </div>
                            {{-- Subtotal --}}
                            <div class="text-right flex-shrink-0">
                                <p class="font-bold text-sm text-gray-800">
                                    Rp {{ number_format($item->subtotal(), 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $item->quantity }}× Rp {{ number_format($item->price_at_order, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        {{-- Catatan khusus --}}
                        @if ($item->special_notes)
                            <div class="mt-2 flex items-start gap-1.5 rounded-lg bg-amber-50 border border-amber-100 px-2.5 py-1.5">
                                <i class="fa-solid fa-note-sticky text-amber-400 text-xs mt-0.5 flex-shrink-0"></i>
                                <p class="text-xs text-amber-700">{{ $item->special_notes }}</p>
                            </div>
                        @endif

                        {{-- Rating item --}}
                        @if ($item->rating)
                            <div class="mt-2 flex items-center gap-2">
                                <div class="flex text-yellow-400">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= $item->rating->rating ? 'solid' : 'regular' }} fa-star text-xs"></i>
                                    @endfor
                                </div>
                                @if ($item->rating->comment)
                                    <p class="text-xs text-gray-500 italic">"{{ $item->rating->comment }}"</p>
                                @endif
                            </div>
                        @else
                            @if ($order->canBeRated())
                                <p class="mt-1.5 text-xs text-gray-300 italic">Belum dirating</p>
                            @endif
                        @endif
                    </div>
                </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-gray-400">Tidak ada item pesanan.</div>
                @endforelse
            </div>

            {{-- Total row --}}
            <div class="px-5 py-4 sm:px-6 bg-gray-50 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        {{ $totalItems }} item &times; subtotal
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 mb-0.5">Total Tagihan</p>
                        <p class="text-xl font-bold text-orange-600">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Riwayat Transaksi Midtrans ── --}}
        @if ($order->paymentTransactions->isNotEmpty())
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4 sm:px-6" style="border-bottom: 2px solid #22c55e;">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-800">Riwayat Transaksi</h3>
                    <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                        {{ $order->paymentTransactions->count() }} transaksi
                    </span>
                </div>
            </div>

            <div class="divide-y divide-gray-50">
                @foreach ($order->paymentTransactions as $trx)
                <div class="px-5 py-4 sm:px-6">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            {{-- Status icon --}}
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                                {{ $trx->transaction_status?->isSuccess() ? 'bg-green-100' : 'bg-gray-100' }}">
                                @if ($trx->transaction_status?->isSuccess())
                                    <i class="fa-solid fa-check text-green-600 text-sm"></i>
                                @elseif ($trx->transaction_status?->value === 'pending')
                                    <i class="fa-solid fa-clock text-yellow-500 text-sm"></i>
                                @else
                                    <i class="fa-solid fa-xmark text-red-500 text-sm"></i>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $trx->transaction_status?->label() ?? 'Tidak diketahui' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $trx->payment_method?->label() ?? 'Metode belum dicatat' }}
                                </p>
                                @if ($trx->midtrans_order_id)
                                <p class="text-xs text-gray-500 mt-1 font-mono truncate max-w-[14rem]" title="{{ $trx->midtrans_order_id }}">
                                    {{ $trx->midtrans_order_id }}
                                </p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-sm text-gray-800">
                                Rp {{ number_format($trx->gross_amount, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">Dibuat {{ $trx->created_at->format('d M Y, H:i') }}</p>
                            <p class="text-xs text-gray-400">Diperbarui {{ $trx->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    {{-- Link ke detail transaksi --}}
                    <div class="mt-3">
                        <a href="{{ route('admin.payments.show', $trx) }}"
                           class="text-xs font-medium text-brand-500 hover:text-brand-600 transition-colors">
                            Lihat detail transaksi →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
    {{-- /KOLOM KIRI --}}

    {{-- ════ KOLOM KANAN (1/3) ════ --}}
    <div class="space-y-5">

        {{-- ── Info Customer & Meja ── --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4" style="border-bottom: 2px solid #E63946;">
                <h3 class="text-base font-semibold text-gray-800">Informasi Pesanan</h3>
            </div>
            <div class="px-5 py-4 space-y-3">

                {{-- Meja --}}
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-bold text-white text-sm"
                          style="background:#E63946;">
                        {{ $order->restaurantTable?->table_number ?? '?' }}
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Meja</p>
                        <p class="text-sm font-semibold text-gray-800">
                            Meja #{{ $order->restaurantTable?->table_number ?? '-' }}
                            @if ($order->restaurantTable?->capacity)
                                <span class="text-xs font-normal text-gray-400">({{ $order->restaurantTable->capacity }} kursi)</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="border-t border-gray-50"></div>

                {{-- Customer --}}
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50">
                        <i class="fa-solid fa-user text-blue-500 text-sm"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Customer</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $order->customer_name ?? 'Anonim' }}</p>
                    </div>
                </div>

                @if ($order->customer_phone)
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-50">
                        <i class="fa-solid fa-phone text-green-500 text-sm"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Telepon</p>
                        <a href="tel:{{ $order->customer_phone }}"
                           class="text-sm font-medium text-brand-500 hover:underline">{{ $order->customer_phone }}</a>
                    </div>
                </div>
                @endif

                @if ($order->customer_email)
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-purple-50">
                        <i class="fa-solid fa-envelope text-purple-500 text-sm"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Email</p>
                        <p class="text-sm font-medium text-gray-700 break-all">{{ $order->customer_email }}</p>
                    </div>
                </div>
                @endif

                <div class="border-t border-gray-50"></div>

                {{-- Waktu --}}
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <p class="text-gray-400 mb-0.5">Dibuat</p>
                        <p class="font-medium text-gray-700">{{ $order->created_at->format('d M Y') }}</p>
                        <p class="text-gray-400">{{ $order->created_at->format('H:i') }} WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-400 mb-0.5">Diperbarui</p>
                        <p class="font-medium text-gray-700">{{ $order->updated_at->format('d M Y') }}</p>
                        <p class="text-gray-400">{{ $order->updated_at->format('H:i') }} WIB</p>
                    </div>
                </div>

                {{-- Catatan --}}
                @if ($order->notes)
                <div class="border-t border-gray-50 pt-3">
                    <p class="text-xs text-gray-400 mb-1.5">Catatan Pesanan</p>
                    <div class="rounded-xl bg-amber-50 border border-amber-100 px-3 py-2.5">
                        <p class="text-xs text-amber-800 leading-relaxed">{{ $order->notes }}</p>
                    </div>
                </div>
                @endif

            </div>
        </div>

        {{-- ── Update Status Pesanan ── --}}
        @if ($canUpdateStatus)
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4" style="border-bottom: 2px solid #f97316;">
                <h3 class="text-sm font-semibold text-gray-800">Update Status Pesanan</h3>
            </div>
            <div class="px-5 py-4">
                <div class="mb-3">
                    @include('admin.orders._status_badge', ['status' => $order->status])
                </div>
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                    @csrf @method('PATCH')
                    <select name="status"
                            class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-sm text-gray-800 mb-3 focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10">
                        @foreach ($orderStatuses as $s)
                            <option value="{{ $s->value }}" {{ $order->status === $s ? 'selected' : '' }}>
                                {{ $s->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="w-full rounded-xl py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                            style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- ── Update Pembayaran ── --}}
        @if ($canUpdatePayment)
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">
            <div class="px-5 py-4" style="border-bottom: 2px solid #22c55e;">
                <h3 class="text-sm font-semibold text-gray-800">Update Pembayaran</h3>
            </div>
            <div class="px-5 py-4">
                <div class="mb-3 flex items-center gap-2">
                    @php $ps = $order->payment_status; @endphp
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $ps?->badgeClass() }}">
                        {{ $ps?->label() ?? '-' }}
                    </span>
                    @if ($order->payment_method)
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $order->payment_method->badgeClass() }}">
                            {{ $order->payment_method->label() }}
                        </span>
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.orders.update-payment', $order) }}">
                    @csrf @method('PATCH')
                    <div class="space-y-2.5">
                        <select name="payment_status"
                                class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-sm text-gray-800 focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10">
                            @foreach ($paymentStatuses as $ps)
                                <option value="{{ $ps->value }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>
                                    {{ $ps->label() }}
                                </option>
                            @endforeach
                        </select>
                        <select name="payment_method"
                                class="h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-sm text-gray-800 focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10">
                            <option value="">-- Pilih Metode --</option>
                            @foreach ($paymentMethods as $pm)
                                <option value="{{ $pm->value }}" {{ $order->payment_method?->value === $pm->value ? 'selected' : '' }}>
                                    {{ $pm->label() }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="w-full rounded-xl py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                                style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);">
                            Update Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

    </div>
    {{-- /KOLOM KANAN --}}

</div>
{{-- /Main grid --}}

{{-- Modal konfirmasi hapus --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
