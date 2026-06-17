@php
    $trx = $paymentTransaction ?? null;
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label for="order_id" class="mb-1.5 block text-sm font-medium text-gray-700">
            Order <span class="text-error-500">*</span>
        </label>
        <select id="order_id" name="order_id"
                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('order_id') border-error-400 @enderror">
            <option value="">-- Pilih Order --</option>
            @foreach ($orders as $order)
                <option value="{{ $order->id }}"
                    data-total="{{ (int) $order->total_amount }}"
                    {{ (string) old('order_id', $trx?->order_id) === (string) $order->id ? 'selected' : '' }}>
                    #{{ $order->id }} — {{ $order->customer_name ?? 'Anonim' }}
                    (Rp {{ number_format($order->total_amount, 0, ',', '.') }})
                </option>
            @endforeach
        </select>
        @error('order_id')
            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="midtrans_order_id" class="mb-1.5 block text-sm font-medium text-gray-700">
            Midtrans Order ID
            <span class="text-xs font-normal text-gray-400">(opsional)</span>
        </label>
        <input type="text" id="midtrans_order_id" name="midtrans_order_id"
               value="{{ old('midtrans_order_id', $trx?->midtrans_order_id) }}"
               placeholder="Contoh: AYAM-20250530-0001"
               class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm font-mono text-gray-800 placeholder:text-gray-400 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('midtrans_order_id') border-error-400 @enderror" />
        <p class="mt-1 text-xs text-gray-400">
            Isi manual untuk transaksi cash/koreksi. Kosongkan jika belum ada — webhook Midtrans akan mengisi otomatis nanti.
        </p>
        @error('midtrans_order_id')
            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="payment_method" class="mb-1.5 block text-sm font-medium text-gray-700">
            Metode Pembayaran <span class="text-error-500">*</span>
        </label>
        <select id="payment_method" name="payment_method"
                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('payment_method') border-error-400 @enderror">
            <option value="">-- Pilih metode --</option>
            @foreach ($paymentMethods as $pm)
                <option value="{{ $pm->value }}"
                    {{ old('payment_method', $trx?->payment_method?->value) === $pm->value ? 'selected' : '' }}>
                    {{ $pm->label() }}
                </option>
            @endforeach
        </select>
        @error('payment_method')
            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="gross_amount" class="mb-1.5 block text-sm font-medium text-gray-700">
            Jumlah (Rp) <span class="text-error-500">*</span>
        </label>
        <input type="number" id="gross_amount" name="gross_amount" min="0" step="1"
               value="{{ old('gross_amount', $trx?->gross_amount) }}"
               class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('gross_amount') border-error-400 @enderror" />
        <p class="mt-1 text-xs text-gray-400">Otomatis mengikuti total order yang dipilih. Harus sama persis dengan total tagihan.</p>
        @error('gross_amount')
            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="transaction_status" class="mb-1.5 block text-sm font-medium text-gray-700">
            Status Transaksi <span class="text-error-500">*</span>
        </label>
        <select id="transaction_status" name="transaction_status"
                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('transaction_status') border-error-400 @enderror">
            <option value="">-- Pilih status --</option>
            @foreach ($transactionStatuses as $s)
                <option value="{{ $s->value }}"
                    {{ old('transaction_status', $trx?->transaction_status?->value) === $s->value ? 'selected' : '' }}>
                    {{ $s->label() }}
                </option>
            @endforeach
        </select>
        @error('transaction_status')
            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
        @enderror
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const orderSelect = document.getElementById('order_id');
    const grossInput  = document.getElementById('gross_amount');

    if (!orderSelect || !grossInput) {
        return;
    }

    function applyOrderTotal() {
        const total = orderSelect.selectedOptions[0]?.dataset.total;
        if (total !== undefined && total !== '') {
            grossInput.value = total;
        }
    }

    orderSelect.addEventListener('change', applyOrderTotal);

    if (!grossInput.value && orderSelect.value) {
        applyOrderTotal();
    }
});
</script>
@endpush
@endonce
