<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO: Title --}}
    <title>@hasSection('title') @yield('title') @else {{ $seo?->getTitle() ?? config('app.name', 'Ayam Bakarin!') }} @endif</title>

    {{-- SEO: Description --}}
    <meta name="description" content="{{ $seo?->getDescription() ?? 'Rasa Bos, Harga Anak Kos! Ayam bakar lezat dengan bumbu meresap.' }}">

    {{-- SEO: Open Graph --}}
    <meta property="og:site_name" content="{{ $seo?->getSiteName() ?? 'Ayam Bakarin!' }}">
    <meta property="og:title"       content="{{ $seo?->getTitle() ?? config('app.name', 'Ayam Bakarin!') }}">
    <meta property="og:description" content="{{ $seo?->getDescription() ?? 'Rasa Bos, Harga Anak Kos! Ayam bakar lezat dengan bumbu meresap.' }}">
    <meta property="og:image"       content="{{ $seo?->getOgImage() ?? asset('/images/og-image-default.jpeg') }}">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url"         content="{{ $seo?->getOgUrl() ?? url()->current() }}">
    <meta property="og:type"        content="{{ $seo?->getOgType() ?? 'website' }}">

    {{-- SEO: Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $seo?->getTitle() ?? config('app.name', 'Ayam Bakarin!') }}">
    <meta name="twitter:description" content="{{ $seo?->getDescription() ?? 'Rasa Bos, Harga Anak Kos! Ayam bakar lezat dengan bumbu meresap.' }}">
    <meta name="twitter:image"       content="{{ $seo?->getOgImage() ?? asset('/images/og-image-default.jpeg') }}">

    <link rel="icon" type="image/png" href="/images/logo-bakar-abis.svg">

    @vite(['resources/css/frontend.css', 'resources/js/frontend.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-gray-50">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo-ayam-bakarin.svg') }}" alt="Ayam Bakarin! Logo" class="h-8">
            </a>
            <div class="flex gap-6 text-sm font-medium text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-orange-600 transition">Home</a>
                <a href="{{ route('menu.index') }}" class="hover:text-orange-600 transition">Menu</a>
                <a href="{{ route('orders.history') }}" class="hover:text-orange-600 transition">Pesanan</a>
                <a href="{{ route('order.create') }}"
                   class="bg-orange-500 text-white px-4 py-1.5 rounded-full hover:bg-orange-600 transition">
                    Pesan
                </a>
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Main content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-gray-400 text-sm text-center py-6 mt-16">
        <p>© {{ date('Y') }} Ayam Bakarin! — Dibakar Pakai Cinta, Dimakan Sampai Ludes!</p>
    </footer>

    @stack('scripts')
</body>
</html>
