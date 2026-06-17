@extends('layouts.admin')

@section('title', 'Edit Meja #' . $restaurantTable->table_number)
@section('page-title', 'Edit Meja')

@section('content')

{{-- ── Header bar ── --}}
<div class="mb-6 flex items-center justify-between gap-3">
    <a href="{{ route('admin.tables.show', $restaurantTable) }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        Kembali ke Detail Meja
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── Form edit ── --}}
    <div class="lg:col-span-2">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs">
            <div class="px-5 py-4 sm:px-6 sm:py-5" style="border-bottom: 2px solid #E63946;">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 font-bold text-orange-700">
                        {{ $restaurantTable->table_number }}
                    </span>
                    <div>
                        <h3 class="text-base font-semibold text-gray-800">Edit Meja #{{ $restaurantTable->table_number }}</h3>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.tables.update', $restaurantTable) }}" class="p-5 sm:p-6 space-y-5">
                @csrf
                @method('PUT')

                {{-- Nomor Meja --}}
                <div>
                    <label for="table_number" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Nomor Meja <span class="text-error-500">*</span>
                    </label>
                    <input type="number" id="table_number" name="table_number"
                           value="{{ old('table_number', $restaurantTable->table_number) }}"
                           min="1"
                           class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 placeholder:text-gray-400 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('table_number') border-error-400 @enderror" />
                    @error('table_number')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Status
                    </label>
                    <select id="status" name="status"
                            class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 transition-colors focus:border-brand-400 focus:bg-white focus:outline-none focus:ring-3 focus:ring-brand-500/10 @error('status') border-error-400 @enderror">
                        @foreach ($statuses as $s)
                            <option value="{{ $s->value }}"
                                {{ old('status', $restaurantTable->status?->value) === $s->value ? 'selected' : '' }}>
                                {{ $s->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
                            style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                        <i class="fa-solid fa-floppy-disk text-xs"></i>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.tables.show', $restaurantTable) }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ── QR Code panel ── --}}
    <div class="flex flex-col gap-4">
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">QR Code Meja</h3>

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
            <div class="bg-gray-50 rounded-lg px-3 py-2 mb-4">
                <p class="text-xs text-gray-500 font-medium mb-1">URL Pemesanan</p>
                <p class="text-xs text-gray-700 break-all font-mono">{{ $orderUrl }}</p>
            </div>

            {{-- Generate / Regenerate QR --}}
            <form method="POST" action="{{ route('admin.tables.qr.generate', $restaurantTable) }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
                        style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                    <i class="fa-solid fa-qrcode text-xs"></i>
                    {{ $restaurantTable->qr_code_url ? 'Regenerate QR' : 'Generate QR' }}
                </button>
            </form>

            @if ($restaurantTable->qr_code_url)
                <a href="{{ $restaurantTable->qr_code_url }}"
                   download="qr-meja-{{ $restaurantTable->table_number }}.svg"
                   class="mt-2 inline-flex items-center justify-center gap-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-download text-xs"></i>
                    Download QR
                </a>
            @endif
        </div>
    </div>

</div>

@endsection
