@extends('layouts.admin')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.payments.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        Kembali ke Daftar Transaksi
    </a>
</div>

<div class="max-w-5xl mx-auto">
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs">
        <div class="px-5 py-4 sm:px-6 sm:py-5" style="border-bottom: 2px solid #E63946;">
            <h3 class="text-base font-semibold text-gray-800">Tambah Transaksi Pembayaran</h3>
            <p class="text-sm text-gray-500 mt-0.5">Catat transaksi manual, termasuk Midtrans Order ID jika perlu audit.</p>
        </div>

        <form method="POST" action="{{ route('admin.payments.store') }}" class="p-5 sm:p-6 space-y-5">
            @csrf
            @include('admin.payments._form')

            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                        style="background: linear-gradient(135deg, #E63946 0%, #c1121f 100%);">
                    <i class="fa-solid fa-check text-xs"></i>
                    Simpan Transaksi
                </button>
                <a href="{{ route('admin.payments.index') }}"
                   class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
