@extends('layouts.frontend')

@section('title', $menuItem->name . ' — Ayam Bakarin!')

@section('content')
@php
    // Pre-fill data dari cart jika mode edit
    $editCartKey  = request('edit_cart_key');
    $editCartItem = $editCartKey ? (session('cart', [])[$editCartKey] ?? null) : null;
    $prefillQty   = $editCartItem ? $editCartItem['qty'] : 1;
    $prefillNotes = '';
    if ($editCartItem && !empty($editCartItem['notes'])) {
        // Ambil bagian "Catatan: ..." dari notes string
        foreach (explode(' | ', $editCartItem['notes']) as $part) {
            if (str_starts_with(trim($part), 'Catatan:')) {
                $prefillNotes = trim(substr(trim($part), strlen('Catatan:')));
            }
        }
        // Jika notes tidak punya format key:val, ambil seluruhnya
        if ($prefillNotes === '' && !str_contains($editCartItem['notes'], ':')) {
            $prefillNotes = $editCartItem['notes'];
        }
    }
@endphp
<!-- Top AppBar -->
<header class="sticky top-0 left-0 w-full z-50 flex items-center justify-between px-4 py-3 bg-white shadow-sm border-b border-gray-100">
    <a href="{{ route('menu.index') }}" class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors active:scale-95">
        <span class="material-symbols-outlined text-gray-600">arrow_back</span>
    </a>
    <span class="text-base font-bold text-gray-900 truncate mx-3 flex-1 text-center">{{ $menuItem->name }}</span>
    <div class="w-10"></div>
</header>

<main class="pt-0 pb-[200px] bg-white min-h-screen">
    <!-- Hero Image -->
    <div class="w-full aspect-[4/3]">
        @if ($menuItem->image)
            <img class="w-full h-full object-cover" src="{{ asset($menuItem->image) }}" alt="{{ $menuItem->name }}">
        @else
            <div class="w-full h-full bg-orange-50 flex items-center justify-center text-8xl">🍗</div>
        @endif
    </div>

    <div class="px-4 pt-5 pb-2">
        @if ($menuItem->category->value === 'bundles')
            <span class="inline-block bg-primary text-white px-3 py-1 rounded-md font-bold uppercase tracking-wider mb-2 text-xs">Terlaris</span>
        @endif

        @if (!$menuItem->isInStock())
            <span class="inline-block bg-gray-100 text-gray-500 px-3 py-1 rounded-md font-bold uppercase tracking-wider mb-2 text-xs">Stok Habis</span>
        @endif

        <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $menuItem->name }}</h1>
        <div class="flex items-center gap-3 mb-3">
            <p class="text-xl font-bold text-primary">{{ $menuItem->displayPrice() }}</p>
            @if($menuItem->hasCustomerRatings())
                <div class="flex items-center gap-1 text-amber-500">
                    <span class="material-symbols-outlined text-sm" style="font-size:16px;font-variation-settings:'FILL' 1;">star</span>
                    <span class="text-sm font-semibold text-gray-800">{{ $menuItem->displayRatingFormatted() }}</span>
                    <span class="text-xs text-gray-400">({{ $menuItem->customerRatingsCount() }})</span>
                </div>
            @endif
        </div>
        <p class="text-sm text-gray-500 leading-relaxed">
            {{ $menuItem->full_desc ?? $menuItem->short_desc }}
        </p>
    </div>

    <div class="px-4 mt-4 space-y-0" id="options-container">

        {{-- ─── OPTION GROUPS ─────────────────────────────────────────────────
             Setiap group adalah section terpisah.
             Tipe: 'radio' = pilih satu, 'checkbox' = pilih banyak
             Semua pilihan disimpan ke special_notes sebagai JSON.
        ──────────────────────────────────────────────────────────────────── --}}

        @php
            /**
             * Option groups dikonfigurasi per kategori menu.
             * Format: [ 'label', 'key', 'type' (radio|checkbox), 'required', 'options' => [['label','value']] ]
             *
             * Untuk production, ini bisa dipindah ke DB (menu_item_options table).
             * Saat ini hardcoded per kategori sebagai proof-of-concept.
             */
            $optionGroups = [];

            if ($menuItem->category->value === 'bundles') {
                $optionGroups = [
                    [
                        'label'    => 'Pilihan Ayam',
                        'key'      => 'pilihan_ayam',
                        'type'     => 'radio',
                        'required' => true,
                        'options'  => [
                            ['label' => 'Paha Atas', 'value' => 'paha_atas'],
                            ['label' => 'Paha Bawah', 'value' => 'paha_bawah'],
                            ['label' => 'Dada', 'value' => 'dada'],
                            ['label' => 'Sayap', 'value' => 'sayap'],
                        ],
                    ],
                    [
                        'label'    => 'Pilihan Sambal',
                        'key'      => 'pilihan_sambal',
                        'type'     => 'radio',
                        'required' => true,
                        'options'  => [
                            ['label' => 'Sambal Matah', 'value' => 'sambal_matah'],
                            ['label' => 'Sambal Bawang', 'value' => 'sambal_bawang'],
                            ['label' => 'Sambal Hijau', 'value' => 'sambal_hijau'],
                            ['label' => 'Tanpa Sambal', 'value' => 'tanpa_sambal'],
                        ],
                    ],
                    [
                        'label'    => 'Pilihan Minuman',
                        'key'      => 'pilihan_minuman',
                        'type'     => 'radio',
                        'required' => true,
                        'options'  => [
                            ['label' => 'Es Teh Manis', 'value' => 'es_teh_manis'],
                            ['label' => 'Es Teh Tawar', 'value' => 'es_teh_tawar'],
                            ['label' => 'Es Jeruk', 'value' => 'es_jeruk'],
                            ['label' => 'Air Mineral', 'value' => 'air_mineral'],
                        ],
                    ],
                    [
                        'label'    => 'Tambahan (opsional)',
                        'key'      => 'tambahan',
                        'type'     => 'checkbox',
                        'required' => false,
                        'options'  => [
                            ['label' => 'Nasi Tambah',    'value' => 'nasi_tambah',    'price' => 3000],
                            ['label' => 'Ekstra Sambal',  'value' => 'ekstra_sambal',  'price' => 1000],
                            ['label' => 'Kerupuk',        'value' => 'kerupuk',        'price' => 2000],
                        ],
                    ],
                ];
            } elseif ($menuItem->category->value === 'main') {
                $optionGroups = [
                    [
                        'label'    => 'Pilihan Potongan',
                        'key'      => 'pilihan_potongan',
                        'type'     => 'radio',
                        'required' => true,
                        'options'  => [
                            ['label' => 'Paha Atas', 'value' => 'paha_atas'],
                            ['label' => 'Paha Bawah', 'value' => 'paha_bawah'],
                            ['label' => 'Dada', 'value' => 'dada'],
                            ['label' => 'Sayap', 'value' => 'sayap'],
                        ],
                    ],
                    [
                        'label'    => 'Tingkat Kepedasan',
                        'key'      => 'kepedasan',
                        'type'     => 'radio',
                        'required' => true,
                        'options'  => [
                            ['label' => 'Level 1 — Tidak Pedas', 'value' => 'level_1'],
                            ['label' => 'Level 2 — Sedang', 'value' => 'level_2'],
                            ['label' => 'Level 3 — Pedas', 'value' => 'level_3'],
                            ['label' => 'Level 4 — Sangat Pedas', 'value' => 'level_4'],
                            ['label' => 'Level 5 — Maut', 'value' => 'level_5'],
                        ],
                    ],
                ];
            } elseif ($menuItem->category->value === 'drinks') {
                // Menu yang tidak punya gula — skip opsi tingkat kemanisan
                $noSugarSlugs = ['air-mineral', 'air-putih', 'mineral-water'];
                $isNoSugar    = in_array($menuItem->slug, $noSugarSlugs);

                $optionGroups = [];

                if (!$isNoSugar) {
                    $optionGroups[] = [
                        'label'    => 'Tingkat Kemanisan',
                        'key'      => 'kemanisan',
                        'type'     => 'radio',
                        'required' => true,
                        'options'  => [
                            ['label' => 'Normal', 'value' => 'normal'],
                            ['label' => 'Kurang Manis', 'value' => 'kurang_manis'],
                            ['label' => 'Tanpa Gula', 'value' => 'tanpa_gula'],
                            ['label' => 'Extra Manis', 'value' => 'extra_manis'],
                        ],
                    ];
                }

                $optionGroups[] = [
                    'label'    => 'Suhu',
                    'key'      => 'suhu',
                    'type'     => 'radio',
                    'required' => true,
                    'options'  => [
                        ['label' => 'Es (Dingin)', 'value' => 'es'],
                        ['label' => 'Hangat', 'value' => 'hangat'],
                    ],
                ];
            } elseif ($menuItem->category->value === 'sides') {
                $optionGroups = [
                    [
                        'label'    => 'Tingkat Kepedasan',
                        'key'      => 'kepedasan',
                        'type'     => 'radio',
                        'required' => false,
                        'options'  => [
                            ['label' => 'Tidak Pedas', 'value' => 'tidak_pedas'],
                            ['label' => 'Sedang', 'value' => 'sedang'],
                            ['label' => 'Pedas', 'value' => 'pedas'],
                        ],
                    ],
                ];
            }
        @endphp

        @foreach($optionGroups as $group)
        <section class="border-b border-gray-100 py-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-bold text-gray-900">{{ $group['label'] }}</h3>
                @if($group['required'])
                    <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-semibold">Wajib</span>
                @else
                    <span class="bg-gray-100 text-gray-500 px-2.5 py-0.5 rounded-full text-xs font-semibold">Opsional</span>
                @endif
            </div>

            <div class="space-y-2" role="{{ $group['type'] === 'radio' ? 'radiogroup' : 'group' }}" aria-label="{{ $group['label'] }}">
                @foreach($group['options'] as $opt)
                    @php $inputId = 'opt_' . $group['key'] . '_' . $opt['value']; @endphp
                    <label for="{{ $inputId }}"
                           class="option-label flex items-center gap-3 p-3 rounded-xl border-2 border-gray-200 bg-white cursor-pointer transition-all hover:border-primary/40 hover:bg-primary/5 has-[:checked]:border-primary has-[:checked]:bg-primary/8"
                           data-group="{{ $group['key'] }}"
                           data-type="{{ $group['type'] }}">
                        <input
                            type="{{ $group['type'] }}"
                            id="{{ $inputId }}"
                            name="options[{{ $group['key'] }}]{{ $group['type'] === 'checkbox' ? '[]' : '' }}"
                            value="{{ $opt['value'] }}"
                            class="sr-only option-input"
                            data-group="{{ $group['key'] }}"
                            data-label="{{ $opt['label'] }}"
                            data-group-label="{{ $group['label'] }}"
                            data-price="{{ $opt['price'] ?? 0 }}"
                            {{ $group['required'] && $loop->first && $group['type'] === 'radio' ? 'checked' : '' }}
                        >
                        <!-- Custom radio/checkbox indicator -->
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 flex-shrink-0 flex items-center justify-center transition-all
                                    {{ $group['type'] === 'checkbox' ? 'rounded-md' : 'rounded-full' }}
                                    option-indicator" data-group="{{ $group['key'] }}" data-value="{{ $opt['value'] }}">
                            <div class="w-2.5 h-2.5 rounded-full bg-primary scale-0 transition-transform option-dot
                                        {{ $group['type'] === 'checkbox' ? 'rounded-sm' : 'rounded-full' }}"></div>
                        </div>
                        <span class="font-body-md text-on-surface text-sm flex-1">{{ $opt['label'] }}</span>
                        @if(!empty($opt['price']) && $opt['price'] > 0)
                            <span class="text-xs font-semibold text-primary">+Rp {{ number_format($opt['price'], 0, ',', '.') }}</span>
                        @endif
                        <!-- Checkmark for selected -->
                        <span class="material-symbols-outlined text-primary text-[18px] opacity-0 transition-opacity option-check" style="font-variation-settings:'FILL' 1;">check_circle</span>
                    </label>
                @endforeach
            </div>
        </section>
        @endforeach

        <!-- Order Notes -->
        <section class="py-5">
            <h3 class="text-base font-bold text-gray-900 mb-3">Catatan Tambahan</h3>
            <textarea id="notes-input"
                      class="w-full h-24 p-4 bg-gray-50 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary transition-all resize-none text-sm placeholder:text-gray-400"
                      placeholder="Contoh: Tanpa timun, nasi setengah, dll.">{{ $prefillNotes }}</textarea>
        </section>
    </div>
</main>

<!-- Fixed Footer -->
<div class="sticky bottom-0 left-0 w-full bg-white border-t border-gray-100 shadow-[0px_-4px_20px_rgba(0,0,0,0.08)] z-40">
    <div class="px-4 pt-4 pb-6">
        <!-- QTY + Total -->
        <div class="flex items-center justify-between mb-4 {{ !$menuItem->isInStock() ? 'opacity-50 pointer-events-none' : '' }}">
            <div class="flex items-center bg-gray-100 rounded-full p-1">
                <button type="button"
                        class="w-10 h-10 flex items-center justify-center bg-primary rounded-full text-white active:scale-90 transition-transform"
                        onclick="adjustQty(-1)"
                        {{ !$menuItem->isInStock() ? 'disabled' : '' }}>
                    <span class="material-symbols-outlined" style="font-size:20px;">remove</span>
                </button>
                <span class="px-5 text-base font-bold text-gray-900 min-w-[3rem] text-center" id="qty-display">1</span>
                <button type="button"
                        class="w-10 h-10 flex items-center justify-center bg-primary rounded-full text-white active:scale-90 transition-transform"
                        onclick="adjustQty(1)"
                        {{ !$menuItem->isInStock() ? 'disabled' : '' }}>
                    <span class="material-symbols-outlined" style="font-size:20px;">add</span>
                </button>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-0.5">Total</p>
                <h4 class="text-xl font-bold text-gray-900" id="total-display">{{ $menuItem->displayPrice() }}</h4>
            </div>
        </div>

        <!-- Add to Cart Form -->
        <form method="POST" action="{{ route('menu.add-to-cart', $menuItem) }}" id="add-to-cart-form">
            @csrf
            <input type="hidden" name="quantity"      id="qty-input"          value="{{ $prefillQty }}">
            <input type="hidden" name="notes"         id="notes-hidden">
            <input type="hidden" name="options_json"  id="options-json-input">
            <input type="hidden" name="addon_price"   id="addon-price-input"  value="0">
            <input type="hidden" name="edit_cart_key" id="edit-cart-key"
                   value="{{ request('edit_cart_key') }}">

            @if ($menuItem->isInStock())
                <button type="submit" id="submit-btn"
                        class="w-full bg-primary text-white py-4 rounded-2xl font-headline-sm shadow-lg shadow-primary/25 active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                    <span class="material-symbols-outlined" style="font-size:20px;">shopping_cart</span>
                    <span id="submit-label">{{ request('edit_cart_key') ? 'Simpan Perubahan' : 'Tambah ke Keranjang' }}</span>
                </button>
            @else
                <button type="button" disabled
                        class="w-full bg-gray-200 text-gray-400 py-4 rounded-2xl font-headline-sm flex items-center justify-center gap-3 cursor-not-allowed">
                    <span class="material-symbols-outlined" style="font-size:20px;">block</span>
                    <span>Maaf, Stok Habis</span>
                </button>
            @endif
        </form>
    </div>
</div>

<style>
    /* When input is checked, show the dot and checkmark via JS — CSS :has() handles the border/bg */
    .option-label:has(input:checked) .option-indicator {
        border-color: #b7131a;
    }
    .option-label:has(input:checked) .option-dot {
        transform: scale(1);
    }
    .option-label:has(input:checked) .option-check {
        opacity: 1;
    }
    .option-label:has(input:checked) {
        border-color: #b7131a;
        background-color: rgba(183, 19, 26, 0.06);
    }
</style>

<script>
    const BASE_PRICE = {{ $menuItem->price }};
    let currentQty = {{ $prefillQty }};

    // ── QTY ──────────────────────────────────────────────────────────────────
    function adjustQty(delta) {
        currentQty = Math.max(1, currentQty + delta);
        document.getElementById('qty-display').textContent = currentQty;
        document.getElementById('qty-input').value = currentQty;
        updateTotal();
    }

    // ── ADDON PRICE ───────────────────────────────────────────────────────────
    function getAddonPrice() {
        let addon = 0;
        document.querySelectorAll('.option-input[type="checkbox"]:checked').forEach(input => {
            addon += parseInt(input.dataset.price || 0, 10);
        });
        return addon;
    }

    function updateTotal() {
        const addonPrice = getAddonPrice();
        const unitPrice  = BASE_PRICE + addonPrice;
        const total      = unitPrice * currentQty;
        document.getElementById('total-display').textContent =
            'Rp ' + total.toLocaleString('id-ID');
        // Simpan addon price ke hidden input agar dikirim ke server
        document.getElementById('addon-price-input').value = addonPrice;
    }

    // Trigger updateTotal setiap kali checkbox addon berubah
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('option-input') && e.target.type === 'checkbox') {
            updateTotal();
        }
    });

    // ── OPTIONS ───────────────────────────────────────────────────────────────
    /**
     * Collect all selected options into a readable object.
     * Returns { groupKey: 'label' } for radio, { groupKey: ['label1','label2'] } for checkbox.
     */
    function collectOptions() {
        const result = {};
        const inputs = document.querySelectorAll('.option-input');

        inputs.forEach(input => {
            if (!input.checked) return;
            const group      = input.dataset.group;
            const price      = parseInt(input.dataset.price || 0, 10);
            const label      = price > 0
                ? input.dataset.label + ' (+Rp ' + price.toLocaleString('id-ID') + ')'
                : input.dataset.label;
            const groupLabel = input.dataset.groupLabel;

            if (input.type === 'radio') {
                result[groupLabel] = label;
            } else {
                if (!result[groupLabel]) result[groupLabel] = [];
                result[groupLabel].push(label);
            }
        });

        return result;
    }

    /**
     * Build a human-readable notes string from options + manual notes.
     * e.g. "Pilihan Ayam: Paha Atas | Pilihan Sambal: Sambal Matah | Catatan: tanpa timun"
     */
    function buildNotesString(options, manualNotes) {
        const parts = Object.entries(options).map(([key, val]) => {
            const valStr = Array.isArray(val) ? val.join(', ') : val;
            return `${key}: ${valStr}`;
        });
        if (manualNotes && manualNotes.trim()) {
            parts.push('Catatan: ' + manualNotes.trim());
        }
        return parts.join(' | ');
    }

    // ── FORM SUBMIT ───────────────────────────────────────────────────────────
    document.getElementById('add-to-cart-form').addEventListener('submit', function(e) {
        const options = collectOptions();
        const manualNotes = document.getElementById('notes-input').value;

        // Store as JSON for structured display in cart
        document.getElementById('options-json-input').value = JSON.stringify(options);

        // Also build human-readable notes for special_notes field
        const notesStr = buildNotesString(options, manualNotes);
        document.getElementById('notes-hidden').value = notesStr;
    });

    // ── VALIDATION: required radio groups ────────────────────────────────────
    @php
        $requiredGroups = array_filter($optionGroups, fn($g) => $g['required'] && $g['type'] === 'radio');
        $requiredGroupKeys = array_column(array_values($requiredGroups), 'key');
    @endphp

    const requiredGroups = @json($requiredGroupKeys);

    document.getElementById('add-to-cart-form').addEventListener('submit', function(e) {
        // Already handled above, but validate required groups
        for (const groupKey of requiredGroups) {
            const checked = document.querySelector(`.option-input[data-group="${groupKey}"]:checked`);
            if (!checked) {
                e.preventDefault();
                // Scroll to the group
                const firstInGroup = document.querySelector(`.option-input[data-group="${groupKey}"]`);
                if (firstInGroup) {
                    firstInGroup.closest('section').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInGroup.closest('section').classList.add('ring-2', 'ring-red-400', 'rounded-xl');
                    setTimeout(() => firstInGroup.closest('section').classList.remove('ring-2', 'ring-red-400', 'rounded-xl'), 2000);
                }
                return;
            }
        }
    }, true); // capture phase so it runs before the first listener

    // ── INIT (mode edit: update qty display & total) ──────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('qty-display').textContent = currentQty;
        updateTotal();
    });
</script>
@endsection
