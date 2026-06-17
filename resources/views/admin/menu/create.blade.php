@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu Baru')

@section('content')

<div class="max-w-7xl mx-auto">
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-theme-xs">

        {{-- Card header --}}
        <div class="flex items-center gap-2 px-5 py-4 sm:px-6 sm:py-5"
             style="border-bottom: 2px solid #E63946;">

            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-orange-50">
                <i class="fa-solid fa-plus text-sm text-orange-500"></i>
            </span>

            <h3 class="text-base font-semibold text-gray-800">
                Form Tambah Menu
            </h3>
        </div>

        <div class="p-5 sm:p-6">

            <form method="POST"
                  action="{{ route('admin.menu.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- LEFT CONTENT --}}
                    <div class="lg:col-span-2 space-y-5">

                        <div class="grid grid-cols-2 gap-4">

                            {{-- Nama --}}
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nama Menu
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                        <i class="fa-solid fa-utensils text-sm"></i>
                                    </span>

                                    <input type="text"
                                           name="name"
                                           value="{{ old('name') }}"
                                           required
                                           placeholder="Contoh: Ayam Bakar Spesial"
                                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 @error('name') border-red-400 @enderror">
                                </div>

                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Kategori --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Kategori
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                        <i class="fa-solid fa-layer-group text-sm"></i>
                                    </span>

                                    <select name="category"
                                            required
                                            class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 appearance-none">

                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->value }}"
                                                {{ old('category') === $cat->value ? 'selected' : '' }}>
                                                {{ $cat->label() }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                @error('category')
                                    <p class="text-red-500 text-xs mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Harga --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Harga (Rp)
                                    <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                        <i class="fa-solid fa-tag text-sm"></i>
                                    </span>

                                    <input type="number"
                                           name="price"
                                           value="{{ old('price', 0) }}"
                                           min="0"
                                           step="500"
                                           required
                                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                                </div>

                                @error('price')
                                    <p class="text-red-500 text-xs mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Tagline --}}
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Tagline
                                </label>

                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                        <i class="fa-solid fa-quote-left text-sm"></i>
                                    </span>

                                    <input type="text"
                                           name="tagline"
                                           value="{{ old('tagline') }}"
                                           placeholder="Slogan singkat menu ini..."
                                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                                </div>
                            </div>

                            {{-- Deskripsi Singkat --}}
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Deskripsi Singkat
                                </label>

                                <textarea name="short_desc"
                                          rows="2"
                                          placeholder="Deskripsi singkat yang tampil di halaman menu..."
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('short_desc') }}</textarea>
                            </div>

                            {{-- Deskripsi Lengkap --}}
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Deskripsi Lengkap
                                </label>

                                <textarea name="full_desc"
                                          rows="4"
                                          placeholder="Deskripsi detail menu, cara penyajian, dll..."
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('full_desc') }}</textarea>
                            </div>

                            {{-- Stok --}}
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Stok
                                    <span class="text-xs text-gray-400 font-normal">
                                        (999 = unlimited)
                                    </span>
                                </label>

                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                        <i class="fa-solid fa-cubes text-sm"></i>
                                    </span>

                                    <input type="number"
                                           name="stock"
                                           value="{{ old('stock', 999) }}"
                                           min="0"
                                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- RIGHT IMAGE --}}
                    <div class="lg:col-span-1">

                        <div class="sticky top-6 rounded-2xl border border-gray-100 bg-gray-50 p-5">

                            <h4 class="text-sm font-semibold text-gray-800 mb-4">
                                Preview Menu
                            </h4>

                            <div class="aspect-square overflow-hidden rounded-2xl border border-gray-200 bg-white">

                                <img id="preview-img"
                                     src="https://placehold.co/600x600?text=Upload+Image"
                                     alt="Preview"
                                     class="w-full h-full object-cover" loading="lazy">

                            </div>

                            <div class="mt-5">

                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Upload Gambar
                                </label>

                                <input type="file"
                                       name="image"
                                       accept="image/*"
                                       id="image-input"
                                       class="w-full text-sm text-gray-500
                                              file:mr-3
                                              file:py-2
                                              file:px-4
                                              file:rounded-xl
                                              file:border-0
                                              file:text-xs
                                              file:font-semibold
                                              file:bg-orange-50
                                              file:text-orange-600
                                              hover:file:bg-orange-100">

                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="fa-solid fa-circle-info text-[10px]"></i>
                                    JPEG, PNG, WebP — maks. 5MB
                                </p>

                                @error('image')
                                    <p class="text-red-500 text-xs mt-1">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex gap-3 pt-6 mt-6 border-t border-gray-100">

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl px-6 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
                            style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">

                        <i class="fa-solid fa-floppy-disk text-sm"></i>
                        Simpan Menu

                    </button>

                    <a href="{{ route('admin.menu.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-6 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors shadow-theme-xs">

                        <i class="fa-solid fa-xmark text-sm"></i>
                        Batal

                    </a>

                </div>

            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('image-input').addEventListener('change', function (e) {

        const file = e.target.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (ev) {
            document.getElementById('preview-img').src = ev.target.result;
        };

        reader.readAsDataURL(file);
    });
</script>
@endpush

@endsection