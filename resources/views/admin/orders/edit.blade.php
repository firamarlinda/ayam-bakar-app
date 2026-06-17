@extends('layouts.admin')

@section('title', 'Edit Pesanan #' . $order->id)
@section('page-title', 'Edit Pesanan #' . $order->id)

@section('content')

<div class="max-w-5xl mx-auto" x-data="orderEditForm()">
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs">
        <div class="px-5 py-4 sm:px-6 sm:py-5" style="border-bottom: 2px solid #E63946;">
            <h3 class="text-base font-semibold text-gray-800">Edit Pesanan #{{ $order->id }}</h3>
            <p class="text-sm text-gray-500 mt-0.5">Perbarui data pesanan dan item menu.</p>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="p-5 sm:p-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- ── Info Pesanan ── --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3 pb-2 border-b border-gray-100">Informasi Pesanan</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Meja --}}
                    <div>
                        <label for="table_id" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Meja <span class="text-error-500">*</span>
                        </label>
                        <select id="table_id" name="table_id"
                                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('table_id') border-error-400 @enderror">
                            <option value="">-- Pilih Meja --</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}"
                                        {{ old('table_id', $order->table_id) == $table->id ? 'selected' : '' }}>
                                    Meja #{{ $table->table_number }} (Kapasitas: {{ $table->capacity }})
                                </option>
                            @endforeach
                        </select>
                        @error('table_id')
                            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Customer --}}
                    <div>
                        <label for="customer_name" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Nama Customer
                        </label>
                        <input type="text" id="customer_name" name="customer_name"
                               value="{{ old('customer_name', $order->customer_name) }}"
                               placeholder="Opsional"
                               class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 placeholder:text-gray-400 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10" />
                    </div>

                    {{-- No. Telepon --}}
                    <div>
                        <label for="customer_phone" class="mb-1.5 block text-sm font-medium text-gray-700">
                            No. Telepon
                        </label>
                        <input type="text" id="customer_phone" name="customer_phone"
                               value="{{ old('customer_phone', $order->customer_phone) }}"
                               placeholder="Opsional"
                               class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 placeholder:text-gray-400 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10" />
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="customer_email" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Email
                        </label>
                        <input type="email" id="customer_email" name="customer_email"
                               value="{{ old('customer_email', $order->customer_email) }}"
                               placeholder="Opsional"
                               class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 placeholder:text-gray-400 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10" />
                    </div>

                    {{-- Status Pesanan --}}
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Status Pesanan <span class="text-error-500">*</span>
                        </label>
                        <select id="status" name="status"
                                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('status') border-error-400 @enderror">
                            @foreach ($orderStatuses as $s)
                                <option value="{{ $s->value }}"
                                        {{ old('status', $order->status?->value) === $s->value ? 'selected' : '' }}>
                                    {{ $s->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Pembayaran --}}
                    <div>
                        <label for="payment_status" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Status Pembayaran <span class="text-error-500">*</span>
                        </label>
                        <select id="payment_status" name="payment_status"
                                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('payment_status') border-error-400 @enderror">
                            @foreach ($paymentStatuses as $ps)
                                <option value="{{ $ps->value }}"
                                        {{ old('payment_status', $order->payment_status?->value) === $ps->value ? 'selected' : '' }}>
                                    {{ $ps->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_status')
                            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div>
                        <label for="payment_method" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Metode Pembayaran
                        </label>
                        <select id="payment_method" name="payment_method"
                                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('payment_method') border-error-400 @enderror">
                            <option value="">-- Pilih Metode --</option>
                            @foreach ($paymentMethods as $pm)
                                @php $currentMethod = old('payment_method') ?? $order->payment_method?->value; @endphp
                                <option value="{{ $pm->value }}"
                                        {{ $currentMethod === $pm->value ? 'selected' : '' }}>
                                    {{ $pm->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method')
                            <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div class="sm:col-span-2">
                        <label for="notes" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Catatan
                        </label>
                        <textarea id="notes" name="notes" rows="2"
                                  placeholder="Catatan tambahan untuk pesanan ini..."
                                  class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10">{{ old('notes', $order->notes) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── Item Pesanan ── --}}
            <div>
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-700">Item Pesanan</h4>
                    <button type="button" @click="addItem()"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-white transition-opacity hover:opacity-90"
                            style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                        <i class="fa-solid fa-plus text-xs"></i>
                        Tambah Item
                    </button>
                </div>

                @error('items')
                    <p class="mb-3 text-xs text-error-600">{{ $message }}</p>
                @enderror

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-gray-50 p-3">
                            {{-- Menu --}}
                            <div class="flex-1 min-w-0">
                                <label class="mb-1 block text-xs font-medium text-gray-600">Menu</label>
                                <select :name="`items[${index}][menu_id]`"
                                        x-model="item.menu_id"
                                        @change="updatePrice(index)"
                                        class="h-9 w-full rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-800 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-500/10">
                                    <option value="">-- Pilih Menu --</option>
                                    @foreach ($menuItems as $menu)
                                        <option value="{{ $menu->id }}"
                                                data-price="{{ $menu->price }}">
                                            {{ $menu->name }} — {{ $menu->displayPrice() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Qty --}}
                            <div class="w-20 shrink-0">
                                <label class="mb-1 block text-xs font-medium text-gray-600">Qty</label>
                                <input type="number" :name="`items[${index}][quantity]`"
                                       x-model.number="item.quantity"
                                       @input="updatePrice(index)"
                                       min="1"
                                       class="h-9 w-full rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-800 focus:border-brand-400 focus:outline-none focus:ring-2 focus:ring-brand-500/10" />
                            </div>

                            {{-- Subtotal --}}
                            <div class="w-28 shrink-0">
                                <label class="mb-1 block text-xs font-medium text-gray-600">Subtotal</label>
                                <p class="h-9 flex items-center text-sm font-medium text-gray-700"
                                   x-text="formatRupiah(item.subtotal)">Rp 0</p>
                            </div>

                            {{-- Hapus --}}
                            <div class="pt-5 shrink-0">
                                <button type="button" @click="removeItem(index)"
                                        x-show="items.length > 1"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </template>

                    <template x-for="(item, index) in items" :key="'notes-' + index">
                        <input type="hidden" :name="`items[${index}][special_notes]`" :value="item.special_notes ?? ''" />
                    </template>
                </div>

                {{-- Total --}}
                <div class="mt-4 flex justify-end">
                    <div class="rounded-xl bg-orange-50 border border-orange-100 px-5 py-3 text-right">
                        <p class="text-xs text-gray-500 mb-0.5">Total Estimasi</p>
                        <p class="text-lg font-bold text-orange-600" x-text="formatRupiah(grandTotal)">Rp 0</p>
                    </div>
                </div>
            </div>

            {{-- ── Actions ── --}}
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
                        style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                    <i class="fa-solid fa-floppy-disk text-sm"></i>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
@php
    $existingItemsData = $order->orderItems->map(fn($i) => [
        'menu_id'       => (string) $i->menu_id,
        'quantity'      => $i->quantity,
        'subtotal'      => (float) $i->price_at_order * $i->quantity,
        'special_notes' => $i->special_notes ?? '',
    ])->values()->all();
@endphp
<script>
const menuPrices = @json($menuItems->pluck('price', 'id'));

// Data existing order items dari server
const existingItems = @json($existingItemsData);

function orderEditForm() {
    return {
        items: existingItems.length ? existingItems : [{ menu_id: '', quantity: 1, subtotal: 0, special_notes: '' }],

        get grandTotal() {
            return this.items.reduce((sum, item) => sum + (item.subtotal || 0), 0);
        },

        addItem() {
            this.items.push({ menu_id: '', quantity: 1, subtotal: 0, special_notes: '' });
        },

        removeItem(index) {
            if (this.items.length > 1) this.items.splice(index, 1);
        },

        updatePrice(index) {
            const item  = this.items[index];
            const price = parseFloat(menuPrices[item.menu_id] || 0);
            const qty   = parseInt(item.quantity) || 0;
            item.subtotal = price * qty;
        },

        formatRupiah(value) {
            return 'Rp ' + Math.round(value || 0).toLocaleString('id-ID');
        },
    };
}
</script>
@endpush
