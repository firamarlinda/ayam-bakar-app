@extends('layouts.admin')

@section('title', 'Edit Transaksi #' . $paymentTransaction->id)
@section('page-title', 'Edit Transaksi')

@section('content')

<div class="mb-6 flex items-center justify-between gap-3">
    <a href="{{ route('admin.payments.show', $paymentTransaction) }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        Kembali ke Detail
    </a>
</div>

<div class="max-w-5xl mx-auto">
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs">
        <div class="px-5 py-4 sm:px-6 sm:py-5" style="border-bottom: 2px solid #E63946;">
            <h3 class="text-base font-semibold text-gray-800">Edit Transaksi #{{ $paymentTransaction->id }}</h3>
            <p class="text-sm text-gray-500 mt-0.5">Perbarui data transaksi pembayaran.</p>
        </div>

        <form method="POST" action="{{ route('admin.payments.update', $paymentTransaction) }}" class="p-5 sm:p-6 space-y-5">
            @csrf
            @method('PUT')
            @include('admin.payments._form', ['paymentTransaction' => $paymentTransaction])

            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                        style="background: linear-gradient(135deg, #E63946 0%, #c1121f 100%);">
                    <i class="fa-solid fa-check text-xs"></i>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.payments.show', $paymentTransaction) }}"
                   class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
