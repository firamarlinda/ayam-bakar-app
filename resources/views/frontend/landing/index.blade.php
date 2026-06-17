@extends('layouts.frontend')

@section('title', 'Ayam Bakarin! — Landing Preview')

@section('content')
<header class="sticky top-0 w-full z-50 flex justify-between items-center px-4 py-3 bg-surface shadow-sm">
    <img src="{{ asset('images/logo-ayam-bakarin.svg') }}" alt="Ayam Bakarin!" class="h-8">
    <span class="text-xs font-semibold text-on-surface-variant bg-surface-container-high px-3 py-1 rounded-full">Preview</span>
</header>

<main class="px-4 py-10 max-w-lg mx-auto flex flex-col gap-8 text-center">
    <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest p-8">
        <span class="material-symbols-outlined text-5xl text-primary mb-3">web</span>
        <h1 class="font-headline-md text-on-surface mb-2">Landing Page (Placeholder)</h1>
        <p class="font-body-md text-on-surface-variant">
            Halaman ini untuk tim desain/marketing. Alur pesan customer tetap dimulai dari scan QR ke route
            <code class="text-sm bg-surface px-1 rounded">/</code>, bukan dari sini.
        </p>
    </div>

    <div class="text-left rounded-xl bg-primary-container/30 p-4 text-sm text-on-surface">
        <p class="font-semibold mb-2">Alur untuk testing fitur QR:</p>
        <ol class="list-decimal list-inside space-y-1 text-on-surface-variant">
            <li>Admin → Meja → generate QR (atau print QR)</li>
            <li>Scan QR → redirect ke onboarding meja</li>
            <li>Isi nama → Mulai Pesan → menu & checkout</li>
        </ol>
        <p class="mt-3 text-on-surface-variant">
            Tim frontend local: set <code class="text-xs bg-surface px-1 rounded">ORDERING_QR_GATE_ENABLED=false</code> di <code class="text-xs">.env</code>
            agar bisa buka <code class="text-xs">/</code> dan <code class="text-xs">/menu</code> tanpa URL QR.
        </p>
    </div>

    <a href="{{ route('home') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary text-white py-4 px-6 font-semibold">
        Ke halaman pemesanan (tanpa QR)
        <span class="material-symbols-outlined text-lg">arrow_forward</span>
    </a>
    <p class="text-xs text-on-surface-variant">
        Tanpa scan QR, Anda akan melihat layar “Scan QR di Meja Anda”.
    </p>
</main>
@endsection
