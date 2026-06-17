<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>403 — Akses Ditolak | Ayam Bakarin!</title>
    <link rel="icon" type="image/png" href="/images/logo-bakar-abis.svg">
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/tailadmin.css', 'resources/js/tailadmin.js'])
</head>
<body class="font-outfit bg-gray-50">

<div class="fixed inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
    <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full"
         style="background: radial-gradient(circle, rgba(230,57,70,0.10) 0%, transparent 70%);"></div>
    <div class="absolute top-0 left-0 right-0 h-1"
         style="background: linear-gradient(90deg, #E63946 0%, #F5B73B 100%);"></div>
</div>

<div class="relative min-h-screen flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <div class="mb-6 flex justify-center">
            <span class="inline-flex items-center justify-center w-20 h-20 rounded-2xl"
                  style="background:#fff5f5;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M12 1.25C6.063 1.25 1.25 6.063 1.25 12S6.063 22.75 12 22.75 22.75 17.937 22.75 12 17.937 1.25 12 1.25ZM12 7a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5A.75.75 0 0 1 12 7Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                          fill="#E63946"/>
                </svg>
            </span>
        </div>

        <p class="text-6xl font-bold mb-2" style="color:#E63946;">403</p>
        <h1 class="text-xl font-semibold text-gray-800 mb-2">Akses Ditolak</h1>
        <p class="text-sm text-gray-500 mb-8">
            Anda tidak memiliki izin untuk mengakses halaman ini.<br>
            Hubungi admin jika Anda merasa ini adalah kesalahan.
        </p>

        <div class="flex items-center justify-center gap-3">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
               style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M5.5 3.25A2.25 2.25 0 0 0 3.25 5.5V9a2.25 2.25 0 0 0 2.25 2.25H9A2.25 2.25 0 0 0 11.25 9V5.5A2.25 2.25 0 0 0 9 3.25H5.5Zm0 9.5A2.25 2.25 0 0 0 3.25 15v3.5A2.25 2.25 0 0 0 5.5 20.75H9A2.25 2.25 0 0 0 11.25 18.5V15A2.25 2.25 0 0 0 9 12.75H5.5Zm9.25-9.5A2.25 2.25 0 0 0 12.75 5.5V9A2.25 2.25 0 0 0 15 11.25h3.5A2.25 2.25 0 0 0 20.75 9V5.5A2.25 2.25 0 0 0 18.5 3.25H15Zm0 9.5A2.25 2.25 0 0 0 12.75 15v3.5A2.25 2.25 0 0 0 15 20.75h3.5A2.25 2.25 0 0 0 20.75 18.5V15A2.25 2.25 0 0 0 18.5 12.75H15Z"
                          fill="white"/>
                </svg>
                Ke Dashboard
            </a>
            <a href="javascript:history.back()"
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Kembali
            </a>
        </div>
    </div>
</div>

</body>
</html>
