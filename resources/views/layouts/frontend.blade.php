<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">


    <script>
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary-fixed-dim": "#ffb4ac",
                      "surface-bright": "#fff8f7",
                      "on-secondary": "#ffffff",
                      "on-background": "#271716",
                      "on-tertiary-fixed": "#001f27",
                      "on-primary-fixed-variant": "#93000d",
                      "on-primary-fixed": "#410002",
                      "tertiary-container": "#008097",
                      "secondary": "#5f5e5e",
                      "secondary-container": "#e2dfde",
                      "on-surface": "#271716",
                      "inverse-surface": "#3e2c2a",
                      "secondary-fixed-dim": "#c8c6c5",
                      "on-secondary-container": "#636262",
                      "background": "#fff8f7",
                      "inverse-on-surface": "#ffedea",
                      "tertiary-fixed-dim": "#72d4ef",
                      "surface-container-high": "#ffe2de",
                      "on-secondary-fixed": "#1b1b1c",
                      "outline": "#906f6c",
                      "surface-dim": "#f1d3d0",
                      "primary": "#b7131a",
                      "tertiary-fixed": "#afecff",
                      "on-surface-variant": "#5b403d",
                      "surface-container": "#ffe9e6",
                      "surface-variant": "#fadcd8",
                      "surface-tint": "#bb171c",
                      "error-container": "#ffdad6",
                      "outline-variant": "#e4beb9",
                      "secondary-fixed": "#e5e2e1",
                      "on-primary-container": "#fffbff",
                      "on-error": "#ffffff",
                      "on-secondary-fixed-variant": "#474746",
                      "primary-container": "#db322f",
                      "surface-container-lowest": "#ffffff",
                      "on-error-container": "#93000a",
                      "primary-fixed": "#ffdad6",
                      "surface-container-highest": "#fadcd8",
                      "inverse-primary": "#ffb4ac",
                      "error": "#ba1a1a",
                      "on-tertiary": "#ffffff",
                      "on-primary": "#ffffff",
                      "surface": "#fff8f7",
                      "tertiary": "#006578",
                      "on-tertiary-container": "#f9fdff",
                      "surface-container-low": "#fff0ee",
                      "on-tertiary-fixed-variant": "#004e5d"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "container-max": "1200px",
                      "xl": "32px",
                      "lg": "24px",
                      "md": "16px",
                      "margin-mobile": "16px",
                      "sm": "12px",
                      "base": "8px",
                      "xxl": "48px",
                      "gutter": "24px",
                      "xs": "4px"
              },
              "fontFamily": {
                      "display-lg": ["Plus Jakarta Sans"],
                      "body-sm": ["Plus Jakarta Sans"],
                      "body-lg": ["Plus Jakarta Sans"],
                      "headline-sm": ["Helvetica Rounded Bold"],
                      "headline-md": ["Helvetica Rounded Bold"],
                      "price-tag": ["Plus Jakarta Sans"],
                      "label-lg": ["Plus Jakarta Sans"],
                      "headline-lg": ["Plus Jakarta Sans"],
                      "label-md": ["Plus Jakarta Sans"],
                      "body-md": ["Plus Jakarta Sans"],
                      "headline-lg-mobile": ["Helvetica Rounded Bold"]
              },
              "fontSize": {
                      "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                      "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                      "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                      "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                      "price-tag": ["20px", {"lineHeight": "24px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                      "label-lg": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                      "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                      "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600"}],
                      "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                      "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}]
              }
            }
          }
        }
    </script>

    <style>
        @font-face {
            font-family: 'Helvetica Rounded Bold';
            src: url('/fonts/HelveticaRoundedBold.woff2') format('woff2'),
                 url('/fonts/HelveticaRoundedBold.woff') format('woff'),
                 url('/fonts/Helvetica Rounded Bold.otf') format('opentype');
            font-weight: bold;
            font-style: normal;
            font-display: swap;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .active-pill-shadow {
            box-shadow: 0px 4px 12px rgba(183, 19, 26, 0.2);
        }
        .safe-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }
        .toast-enter {
            animation: slideIn 0.3s ease-out forwards;
        }
        .toast-exit {
            animation: slideOut 0.3s ease-in forwards;
        }
        @keyframes slideIn {
            from {
                transform: translateX(-50%) translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
            to {
                transform: translateX(-50%) translateY(-100%);
                opacity: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-white text-on-background min-h-screen">

    <!-- Desktop centering wrapper -->
    <div class="desktop-container relative mx-auto bg-white min-h-screen" style="max-width: 480px;">
    <!-- Toast Notification -->
    @if(session('success'))
    <div id="toast" class="absolute top-[80px] z-[999] bg-surface-container-lowest shadow-lg rounded-xl px-6 py-4 flex items-center gap-3 border border-outline-variant toast-enter" style="width:90%;max-width:440px;left:50%;transform:translateX(-50%);">
        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        <span class="font-label-lg text-on-surface">{{ session('success') }}</span>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                setTimeout(() => toast.remove(), 300);
            }
        }, 3000);
    </script>
    @endif

    @if(session('error'))
    <div id="toast" class="absolute top-[80px] z-[999] bg-surface-container-lowest shadow-lg rounded-xl px-6 py-4 flex items-center gap-3 border border-outline-variant toast-enter" style="width:90%;max-width:440px;left:50%;transform:translateX(-50%);">
        <span class="material-symbols-outlined text-error" style="font-variation-settings: 'FILL' 1;">error</span>
        <span class="font-label-lg text-on-surface">{{ session('error') }}</span>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                setTimeout(() => toast.remove(), 300);
            }
        }, 3000);
    </script>
    @endif

    @yield('content')
    @stack('scripts')

    <script>
        // ── Desktop: constrain all fixed elements to the 480px container ──────
        // Di mobile (lebar < 480px) tidak ada efek karena container = viewport.
        function alignFixedToContainer() {
            const container = document.querySelector('.desktop-container');
            if (!container) return;
            const rect = container.getBoundingClientRect();

            // Header & search bar fixed (hanya halaman menu/index)
            ['menu-appbar', 'menu-searchbar'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.left  = rect.left + 'px';
                    el.style.width = rect.width + 'px';
                }
            });

            // FAB button (fixed, centered) — hanya di halaman menu
            const fab = document.getElementById('fab-menu-btn');
            if (fab) {
                fab.style.left      = (rect.left + rect.width / 2) + 'px';
                fab.style.transform = 'translateX(-50%)';
            }

            // Bottom sheet & backdrop — hanya di halaman menu
            ['cat-sheet', 'cat-backdrop'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.left  = rect.left + 'px';
                    el.style.width = rect.width + 'px';
                }
            });
        }

        window.addEventListener('load',   alignFixedToContainer);
        window.addEventListener('resize', alignFixedToContainer);
    </script>

    </div><!-- end desktop centering wrapper -->
</body>
</html>
