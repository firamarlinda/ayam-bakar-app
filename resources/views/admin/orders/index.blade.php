@extends('layouts.admin')

@section('title', $trash ? 'Trash Pesanan' : 'Pesanan')
@section('page-title', $trash ? 'Trash Pesanan' : 'Manajemen Pesanan')

@section('content')

@php use App\Enums\OrderStatus; @endphp

{{-- ── Header bar ── --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $trash ? 'Trash Pesanan' : 'Pesanan' }}</h2>
        @if ($trash)
            <p class="text-sm text-gray-500 mt-1">Pesanan yang telah dihapus. Bisa dipulihkan atau dihapus permanen.</p>
        @else
            <p class="text-sm text-gray-500 mt-1">Kelola semua pesanan masuk.</p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-3">
        {{-- Tombol Trash --}}
        <a href="{{ $trash ? route('admin.orders.index') : route('admin.orders.index', ['trash' => 1]) }}"
           class="relative inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors
                  {{ $trash ? 'border-gray-800 bg-gray-800 text-white' : 'border-gray-200 bg-white text-error-600 hover:border-error-600' }}">
            <i class="fa-solid fa-trash text-sm"></i>
            <span>{{ $trash ? 'Kembali ke Daftar' : 'Trash' }}</span>
            @if (!$trash && $trashedCount > 0)
                <span class="absolute -top-1.5 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error-500 text-white text-[10px] font-bold leading-none">
                    {{ $trashedCount > 9 ? '9+' : $trashedCount }}
                </span>
            @endif
        </a>

        {{-- Tombol Tambah (hanya mode normal, admin/manager) --}}
        @if (!$trash)
            @if (in_array(auth()->user()?->role?->value, ['admin', 'manager']))
            <a href="{{ route('admin.orders.create') }}"
               class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
               style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Tambah Pesanan</span>
            </a>
            @endif
        @endif
    </div>
</div>

{{-- ── Filter tabs (hanya mode normal) ── --}}
@if (!$trash)
<div class="mb-6 flex flex-wrap gap-2">
    <a href="{{ route('admin.orders.index') }}"
       class="rounded-full px-4 py-1.5 text-theme-sm font-medium transition
              {{ !request('status') ? 'bg-brand-500 text-white' : 'border border-gray-200 bg-white text-gray-600 hover:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400' }}">
        Semua
        <span class="ml-1 text-xs opacity-70">({{ $counts['all'] }})</span>
    </a>
    @foreach (OrderStatus::cases() as $s)
        <a href="{{ route('admin.orders.index', ['status' => $s->value]) }}"
           class="rounded-full px-4 py-1.5 text-theme-sm font-medium transition
                  {{ request('status') === $s->value ? 'bg-brand-500 text-white' : 'border border-gray-200 bg-white text-gray-600 hover:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400' }}">
            {{ $s->label() }}
            <span class="ml-1 text-xs opacity-70">({{ $counts[$s->value] ?? 0 }})</span>
        </a>
    @endforeach
</div>
@endif

{{-- ── Orders DataTable ── --}}
<div class="overflow-hidden rounded-2xl border bg-white
            {{ $trash ? 'border-orange-200' : 'border-gray-200 dark:border-gray-800 dark:bg-white/[0.03]' }}">
    {{-- Card header --}}
    <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5"
         style="border-bottom: 2px solid {{ $trash ? '#f97316' : '#E63946' }};">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg"
                  style="background: {{ $trash ? '#fff7ed' : '#fff5f5' }};">
                <i class="fa-solid {{ $trash ? 'fa-trash' : 'fa-receipt' }} text-xs"
                   style="color: {{ $trash ? '#f97316' : '#E63946' }};"></i>
            </span>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                {{ $trash ? 'Pesanan Terhapus' : 'Daftar Pesanan' }}
            </h3>
            <span class="inline-flex min-h-8 min-w-8 shrink-0 items-center justify-center rounded-full bg-red-50 px-2.5 text-sm font-bold leading-none text-red-500">{{ $orders->count() }}</span>
            @if ($trash)
                <span class="inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-700">
                    {{ $orders->count() }} item
                </span>
            @endif
        </div>

        @if (!$trash)
        <div class="flex items-center gap-2">
            <button id="btn-export-orders-csv"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-theme-xs font-medium text-green-700 shadow-theme-xs transition hover:bg-green-100 hover:text-green-800 dark:border-green-700/30 dark:bg-green-500/10 dark:text-green-400 dark:hover:bg-green-500/20">
                <i class="fa-solid fa-file-csv text-sm"></i>
                Export CSV
            </button>
            <button id="btn-print-orders"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-error-200 bg-error-50 px-3 py-2 text-theme-xs font-medium text-error-600 shadow-theme-xs transition hover:bg-error-100 hover:text-error-700 dark:border-error-700/30 dark:bg-error-500/10 dark:text-error-400 dark:hover:bg-error-500/20">
                <i class="fa-solid fa-file-pdf"></i>
                Print / PDF
            </button>
        </div>
        @endif
    </div>

    <div class="border-t border-gray-100 p-5 dark:border-gray-800 sm:p-6">
        <table id="table-orders" class="min-w-full">
                <colgroup>
                    <col class="w-10">
                    <col class="w-20">
                    <col class="w-36">
                    <col class="w-16">
                    <col class="w-32">
                    <col class="w-28">
                    <col class="w-28">
                    <col class="w-32">
                    <col class="w-24">
                </colgroup>
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800">
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">No.</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">Meja</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">Customer</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">Items</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">Total</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">Pembayaran</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ $trash ? 'Dihapus' : 'Waktu' }}
                        </th>
                        <th class="px-3 py-3 text-center text-theme-xs font-medium text-gray-500 dark:text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($orders as $order)
                        <tr class="{{ $trash ? 'opacity-75' : '' }}">
                            <td class="px-3 text-left py-3 text-theme-xs font-medium text-gray-500 dark:text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-3 text-left py-3 text-theme-sm font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1">
                                    <span class="w-5 h-5 rounded flex items-center justify-center text-xs font-bold text-white"
                                          style="background:#E63946;">
                                        {{ $order->restaurantTable?->table_number ?? '-' }}
                                    </span>
                                </span>
                            </td>
                            <td class="px-3 text-left py-3 text-theme-sm text-gray-700 dark:text-gray-300 max-w-[9rem] truncate">
                                {{ $order->customer_name ?? 'Anonim' }}
                            </td>
                            <td class="px-3 text-left py-3 text-theme-sm text-gray-500 dark:text-gray-400 text-center">
                                {{ $order->orderItems->count() }}
                            </td>
                            <td class="px-3 text-left py-3 text-theme-sm font-medium text-gray-800 dark:text-white/90 whitespace-nowrap">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-3 text-left py-3">
                                @include('admin.orders._status_badge', ['status' => $order->status])
                            </td>
                            <td class="px-3 text-left py-3">
                                @php $ps = $order->payment_status; @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-theme-xs font-medium {{ $ps?->badgeClass() }}">
                                    {{ $ps?->label() ?? '-' }}
                                </span>
                                @if ($order->payment_method)
                                    <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-theme-xs font-medium {{ $order->payment_method->badgeClass() }}">
                                        {{ $order->payment_method->label() }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 text-left py-3 text-theme-xs text-gray-400 dark:text-gray-500 whitespace-nowrap">
                                @if ($trash)
                                    <span class="text-orange-500">{{ $order->deleted_at->diffForHumans() }}</span>
                                @else
                                    {{ $order->created_at->diffForHumans() }}
                                @endif
                            </td>
                            <td class="px-3 text-center py-3">
                                <div class="flex items-center justify-center gap-1">
                                    @if ($trash)
                                        {{-- Restore --}}
                                        <form method="POST" action="{{ route('admin.orders.restore', $order->id) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" title="Pulihkan"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                                <i class="fa-solid fa-rotate-left text-xs"></i>
                                            </button>
                                        </form>

                                        {{-- Force Delete --}}
                                        <button type="button" title="Hapus Permanen"
                                                onclick="confirmForceDelete('{{ route('admin.orders.force-delete', $order->id) }}', 'Pesanan #{{ $order->id }}')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    @else
                                        {{-- Detail --}}
                                        <a href="{{ route('admin.orders.show', $order) }}" title="Lihat Detail"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>

                                        {{-- Edit (admin/manager) --}}
                                        @if (in_array(auth()->user()?->role?->value, ['admin', 'manager']))
                                        <a href="{{ route('admin.orders.edit', $order) }}" title="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </a>

                                        {{-- Soft Delete --}}
                                        <button type="button" title="Hapus"
                                                onclick="confirmDelete('{{ route('admin.orders.destroy', $order) }}', 'Pesanan #{{ $order->id }}')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-4xl">{{ $trash ? '🗑️' : '🍽️' }}</span>
                                    <p class="text-sm text-gray-400">
                                        {{ $trash ? 'Tidak ada pesanan yang dihapus.' : 'Tidak ada pesanan ditemukan.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
    </div>
</div>

{{-- Modal konfirmasi --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />
<x-admin.modal-force-delete />

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if (!$trash)
    const dtOrders = new DataTable('#table-orders', {
        searchable: true,
        paging: true,
        perPage: 20,
        perPageSelect: [10, 20, 50, 100],
        sortable: true,
        columns: [{ select: 0, sortable: false }, { select: 8, sortable: false }],
        labels: {
            placeholder: 'Cari pesanan...',
            perPage:     '{select} baris per halaman',
            noRows:      'Tidak ada pesanan ditemukan',
            info:        'Menampilkan {start}–{end} dari {rows} pesanan',
            loading:     'Memuat...',
        },
    });

    const btnExport = document.getElementById('btn-export-orders-csv');
    if (btnExport) {
        btnExport.addEventListener('click', function () {
            exportCSV(dtOrders, {
                download:        true,
                filename:        'pesanan-' + new Date().toISOString().slice(0, 10),
                columnDelimiter: ',',
                lineDelimiter:   '\n',
                skipColumn:      [8],
            });
        });
    }

    const btnPrint = document.getElementById('btn-print-orders');
    if (btnPrint) {
        btnPrint.addEventListener('click', function () {
            window.print();
        });
    }
    @else
    new DataTable('#table-orders', {
        searchable: true,
        paging: true,
        perPage: 20,
        sortable: true,
        columns: [{ select: 0, sortable: false }, { select: 8, sortable: false }],
        labels: {
            placeholder: 'Cari pesanan...',
            noRows:      'Tidak ada pesanan ditemukan',
        },
    });
    @endif
});
</script>
@endpush
