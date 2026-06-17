@extends('layouts.admin')

@section('title', 'Tambah Meja')
@section('page-title', 'Tambah Meja')

@section('content')

<div class="max-w-5xl mx-auto">
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs">
        <div class="px-5 py-4 sm:px-6 sm:py-5" style="border-bottom: 2px solid #E63946;">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100">
                    <i class="fa-solid fa-chair text-orange-600"></i>
                </span>
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Tambah Meja Baru</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Isi data meja untuk menambahkan ke daftar.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.tables.store') }}" class="p-5 sm:p-6 space-y-5">
            @csrf

            {{-- Nomor Meja --}}
            <div>
                <label for="table_number" class="mb-1.5 block text-sm font-medium text-gray-700">
                    Nomor Meja <span class="text-error-500">*</span>
                </label>
                <input type="number" id="table_number" name="table_number"
                       value="{{ old('table_number') }}"
                       min="1" placeholder="Contoh: 1"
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
                        <option value="{{ $s->value }}" {{ old('status', 'available') === $s->value ? 'selected' : '' }}>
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
                    Simpan Meja
                </button>
                <a href="{{ route('admin.tables.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
