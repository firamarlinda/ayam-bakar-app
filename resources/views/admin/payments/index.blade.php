@extends('layouts.admin')

@section('title', $trash ?? false ? 'Trash Transaksi' : 'Pembayaran')
@section('page-title', $trash ?? false ? 'Trash Transaksi' : 'Transaksi Pembayaran')

@section('content')

@php
    use App\Enums\TransactionStatus;
    $trash = $trash ?? false;
@endphp

{{-- ── Header bar ── --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $trash ? 'Trash Transaksi' : 'Transaksi Pembayaran' }}</h2>
        <p class="text-sm text-gray-500 mt-1">
            @if ($trash)
                Transaksi yang telah dihapus. Bisa dipulihkan atau dihapus permanen.
            @else
                Kelola semua transaksi pembayaran (QRIS, Cash, VA).
            @endif
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
    {{-- Tombol Trash --}}
        @if (in_array(auth()->user()?->role?->value, ['admin', 'manager']))
        <a href="{{ $trash ? route('admin.payments.index') : route('admin.payments.index', ['trash' => 1]) }}"
           class="relative inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors
                  {{ $trash ? 'border-gray-800 bg-gray-800 text-white' : 'border-gray-200 bg-white text-error-600 hover:border-error-600' }}">
            <i class="fa-solid fa-trash text-sm"></i>
            <span>{{ $trash ? 'Kembali ke Daftar' : 'Trash' }}</span>
        </a>
        @endif

        @if (!$trash && in_array(auth()->user()?->role?->value, ['admin', 'manager']))
        <a href="{{ route('admin.payments.create') }}"
           class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition-opacity hover:opacity-90"
           style="background: linear-gradient(135deg, #E63946 0%, #c1121f 100%);">
            <i class="fa-solid fa-plus text-sm"></i>
            <span>Tambah Transaksi</span>
        </a>
        @endif
    </div>
</div>

{{-- ── Stats (hanya mode normal) ── --}}
@if (!$trash)
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-2xl border border-success-100 bg-white p-5 shadow-theme-xs dark:border-success-900/30 dark:bg-white/[0.03]">
        <div class="flex items-center gap-2 mb-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success-50">
                <i class="fa-solid fa-circle-check text-success-600 text-sm"></i>
            </span>
            <p class="text-xl font-bold text-success-600 dark:text-success-400">Rp {{ number_format($stats['total_settled'], 0, ',', '.') }}</p>
        </div>
        <p class="text-theme-xs font-medium uppercase tracking-wide text-success-600 dark:text-success-400 ">
            Total Berhasil
        </p>
    </div>
    <div class="rounded-2xl border border-warning-100 bg-white p-5 shadow-theme-xs dark:border-warning-900/30 dark:bg-white/[0.03]">
        <div class="flex items-center gap-2 mb-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning-50">
                <i class="fa-solid fa-clock text-warning-600 text-sm"></i>
            </span>
            <p class="text-xl font-bold text-warning-600 dark:text-warning-400">{{ $stats['total_pending'] }} Total</p>
        </div>
        <p class="text-theme-xs font-medium uppercase tracking-wide text-warning-600 dark:text-warning-400">Pending Transaksi</p>
    </div>
    <div class="rounded-2xl border border-error-100 bg-white p-5 shadow-theme-xs dark:border-error-900/30 dark:bg-white/[0.03]">
        <div class="flex items-center gap-2 mb-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-error-50">
                <i class="fa-solid fa-circle-xmark text-error-500 text-sm"></i>
            </span>
            <p class="text-xl font-bold text-error-500 dark:text-error-400">{{ $stats['total_failed'] }} Total</p>
        </div>
        <p class="text-theme-xs font-medium uppercase tracking-wide text-error-500 dark:text-error-400">Gagal / Batal</p>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center gap-2 mb-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100">
                <i class="fa-solid fa-receipt text-gray-500 text-sm"></i>
            </span>
            <p class="text-xl font-bold text-gray-500 dark:text-gray-400">{{ $stats['unpaid_orders'] }} Total</p>
        </div>
        <p class="text-theme-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Order Belum Bayar</p>
    </div>
</div>
@endif

{{-- ── Transactions DataTable ── --}}
<div class="overflow-hidden rounded-2xl border bg-white
            {{ $trash ? 'border-orange-200' : 'border-gray-200 dark:border-gray-800 dark:bg-white/[0.03]' }}">

    {{-- Card header --}}
    <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5"
         style="border-bottom: 2px solid {{ $trash ? '#f97316' : '#E63946' }};">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg"
                  style="background: {{ $trash ? '#fff7ed' : '#fff5f5' }};">
                <i class="fa-solid {{ $trash ? 'fa-trash' : 'fa-credit-card' }} text-xs"
                   style="color: {{ $trash ? '#f97316' : '#E63946' }};"></i>
            </span>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                {{ $trash ? 'Transaksi Terhapus' : 'Riwayat Transaksi' }}
            </h3>
            <span class="inline-flex min-h-8 min-w-8 shrink-0 items-center justify-center rounded-full bg-red-50 px-2.5 text-sm font-bold leading-none text-red-500">{{ $transactions->count() }}</span>
            @if ($trash)
                <span class="inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-700">
                    {{ $transactions->count() }} item
                </span>
            @endif
        </div>

        @if (!$trash)
        <div class="flex items-center gap-2">
            <button id="btn-export-payments-csv"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-theme-xs font-medium text-green-700 shadow-theme-xs transition hover:bg-green-100">
                <i class="fa-solid fa-file-csv text-sm"></i>
                Export CSV
            </button>
            <button id="btn-print-payments"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-error-200 bg-error-50 px-3 py-2 text-theme-xs font-medium text-error-600 shadow-theme-xs transition hover:bg-error-100">
                <i class="fa-solid fa-file-pdf text-sm"></i>
                Print / PDF
            </button>
        </div>
        @endif
    </div>

    <div class="p-5 sm:p-6">
        <table id="table-payments" class="min-w-full">
                <thead>
                    <tr style="border-bottom: 1px solid #f2f4f7;">
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">No.</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">ID</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Midtrans Order ID</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Order</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Jumlah</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Metode</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">
                            {{ $trash ? 'Dihapus' : 'Dibuat' }}
                        </th>
                        @if (!$trash)
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Terakhir Diperbarui</th>
                        @endif
                        <th class="px-3 py-3 text-center text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($transactions as $trx)
                        @php
                            $ts = $trx->transaction_status;
                            $badgeClass = match($ts) {
                                TransactionStatus::Settlement => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400',
                                TransactionStatus::Pending    => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400',
                                TransactionStatus::Expire,
                                TransactionStatus::Cancel,
                                TransactionStatus::Deny      => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',
                                TransactionStatus::Refund    => 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400',
                                default                      => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors {{ $trash ? 'opacity-75' : '' }}">
                            <td class="payment-row-num px-3 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3 text-left text-theme-sm font-medium text-gray-700 dark:text-white/90">
                                #{{ $trx->id }}
                            </td>
                            <td class="px-3 py-3 text-left font-mono text-theme-xs text-gray-600 dark:text-gray-400 max-w-[10rem] truncate"
                                title="{{ $trx->midtrans_order_id ?? '' }}">
                                {{ $trx->midtrans_order_id ?? '-' }}
                            </td>
                            <td class="px-3 py-3 text-left">
                                @if ($trx->order)
                                    <a href="{{ route('admin.orders.show', $trx->order) }}"
                                       class="text-theme-sm font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400">
                                        #{{ $trx->order->id }}
                                    </a>
                                    <span class="ml-1 text-theme-xs text-gray-400 dark:text-gray-500 truncate">
                                        {{ $trx->order->customer_name ?? 'Anonim' }}
                                    </span>
                                @else
                                    <span class="text-gray-400 dark:text-gray-600">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-left text-theme-sm font-medium text-gray-800 dark:text-white/90 whitespace-nowrap">
                                Rp {{ number_format($trx->gross_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-3 text-left">
                                @if ($trx->payment_method)
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-theme-xs font-medium {{ $trx->payment_method->badgeClass() }}">
                                        {{ $trx->payment_method->label() }}
                                    </span>
                                @else
                                    <span class="text-theme-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-left">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-theme-xs font-medium {{ $badgeClass }}">
                                    {{ $ts?->label() ?? '-' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-left text-theme-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                @if ($trash)
                                    <span class="text-orange-500">{{ $trx->deleted_at->format('d M Y, H:i') }}</span>
                                @else
                                    {{ $trx->created_at->format('d M Y, H:i') }}
                                @endif
                            </td>
                            @if (!$trash)
                            <td class="px-3 py-3 text-left text-theme-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                <span title="{{ $trx->updated_at->format('d M Y, H:i:s') }}">
                                    {{ $trx->updated_at->format('d M Y, H:i') }}
                                </span>
                                <span class="block text-[10px] text-gray-400 mt-0.5">{{ $trx->updated_at->diffForHumans() }}</span>
                            </td>
                            @endif
                            <td class="px-3 py-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    @if ($trash)
                                        {{-- Restore --}}
                                        <form method="POST" action="{{ route('admin.payments.restore', $trx->id) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" title="Pulihkan"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                                <i class="fa-solid fa-rotate-left text-xs"></i>
                                            </button>
                                        </form>
                                        {{-- Force Delete --}}
                                        <button type="button" title="Hapus Permanen"
                                                onclick="confirmForceDelete('{{ route('admin.payments.force-delete', $trx->id) }}', 'Transaksi #{{ $trx->id }}')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    @else
                                        <a href="{{ route('admin.payments.show', $trx) }}" title="Lihat Detail"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                        @if (in_array(auth()->user()?->role?->value, ['admin', 'manager']))
                                        <a href="{{ route('admin.payments.edit', $trx) }}" title="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-100 transition-colors">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </a>
                                        @endif
                                        {{-- Hapus (admin/manager) --}}
                                        @if (in_array(auth()->user()?->role?->value, ['admin', 'manager']))
                                        <button type="button" title="Hapus"
                                                onclick="confirmDelete('{{ route('admin.payments.destroy', $trx) }}', 'Transaksi #{{ $trx->id }}')"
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
                            <td colspan="{{ $trash ? 9 : 10 }}" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-4xl">{{ $trash ? '🗑️' : '💳' }}</span>
                                    <p class="text-sm text-gray-400">
                                        {{ $trash ? 'Tidak ada transaksi yang dihapus.' : 'Belum ada transaksi pembayaran.' }}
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
    function renumberPaymentRows(dt) {
        if (!dt?.body?.rows) return;
        const start = (dt.currentPage - 1) * dt.options.perPage;
        Array.from(dt.body.rows).forEach((row, index) => {
            const cell = row.querySelector('.payment-row-num');
            if (cell) {
                cell.textContent = start + index + 1;
            }
        });
    }

    function bindPaymentRowNumbers(dt) {
        renumberPaymentRows(dt);
        ['datatable.page', 'datatable.sort', 'datatable.search', 'datatable.update'].forEach((event) => {
            dt.on(event, () => renumberPaymentRows(dt));
        });
    }

    @if (!($trash ?? false))
    const dtPayments = new DataTable('#table-payments', {
        searchable: true,
        paging: true,
        perPage: 20,
        perPageSelect: [10, 20, 50, 100],
        sortable: true,
        columns: [{ select: 0, sortable: false }, { select: 9, sortable: false }],
        labels: {
            placeholder: 'Cari transaksi...',
            perPage:     '{select} baris per halaman',
            noRows:      'Tidak ada transaksi ditemukan',
            info:        'Menampilkan {start}–{end} dari {rows} transaksi',
            loading:     'Memuat...',
        },
    });
    bindPaymentRowNumbers(dtPayments);

    const btnExport = document.getElementById('btn-export-payments-csv');
    if (btnExport) {
        btnExport.addEventListener('click', function () {
            exportCSV(dtPayments, {
                download:        true,
                filename:        'transaksi-' + new Date().toISOString().slice(0, 10),
                columnDelimiter: ',',
                lineDelimiter:   '\n',
                skipColumn:      [9],
            });
        });
    }

    const btnPrint = document.getElementById('btn-print-payments');
    if (btnPrint) {
        btnPrint.addEventListener('click', function () {
            window.print();
        });
    }
    @else
    const dtPaymentsTrash = new DataTable('#table-payments', {
        searchable: true,
        paging: true,
        perPage: 20,
        sortable: true,
        columns: [{ select: 0, sortable: false }, { select: 8, sortable: false }],
        labels: {
            placeholder: 'Cari transaksi...',
            noRows:      'Tidak ada transaksi ditemukan',
        },
    });
    bindPaymentRowNumbers(dtPaymentsTrash);
    @endif
});
</script>
@endpush
