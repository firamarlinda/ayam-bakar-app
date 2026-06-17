<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') | Ayam Bakarin!</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link rel="icon" type="image/png" href="/images/logo-white.svg">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    @vite(['resources/css/tailadmin.css', 'resources/js/tailadmin.js'])
    @stack('styles')
</head>
<body
    x-data="{
        darkMode: $persist(false),
        sidebarToggle: false,
        sidebarOpen: false
    }"
    :class="{ 'dark': darkMode }"
    class="font-outfit bg-gray-50 dark:bg-gray-900"
    @keydown.escape.window="sidebarOpen = false"
>

{{-- ===== Page Wrapper ===== --}}
<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR OVERLAY (mobile) ===== --}}
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-[9998] bg-gray-900/50 lg:hidden"
        style="display:none"
    ></div>

    {{-- ===== SIDEBAR ===== --}}
    <aside
        :class="[
            sidebarOpen  ? 'translate-x-0' : '-translate-x-full',
            sidebarToggle ? 'lg:w-[90px]' : 'lg:w-[290px]',
            'sidebar fixed left-0 top-0 z-[9999] flex h-screen flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900 lg:static lg:translate-x-0'
        ]"
    >
        {{-- Sidebar Header --}}
        <div
            :class="sidebarToggle ? 'justify-center' : 'justify-between'"
            class="sidebar-header flex items-center gap-2 pt-8 pb-7"
        >
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                {{-- Full logo (shown when sidebar is expanded) --}}
                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="logo flex items-center gap-2">
                    <span class="font-bold text-gray-900 dark:text-white text-lg leading-tight">
                        Ayam <span class="text-brand-500">Bakarin!</span>
                    </span>
                </span>
                {{-- Icon only (shown when sidebar is collapsed) --}}
                <span
                    :class="sidebarToggle ? 'lg:flex' : 'hidden'"
                    class="logo-icon hidden items-center justify-center"
                >
                    <img src="/images/logo-bakar-abis.svg" alt="Ayam Bakarin!" class="h-9 w-9 object-contain">
                </span>
            </a>
        </div>
        {{-- /Sidebar Header --}}


        {{-- Scrollable nav area --}}
        <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
            <nav x-data="{ selected: $persist('') }">

                {{-- ── MENU GROUP ── --}}
                <div>

                    <ul class="flex flex-col gap-4 mb-6">

                        {{-- Dashboard --}}
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                               class="menu-item group {{ request()->routeIs('admin.dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-chart-simple w-6 text-center text-base {{ request()->routeIs('admin.dashboard') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Dashboard</span>
                            </a>
                        </li>

                        {{-- Manajemen User — admin only --}}
                        @if (auth()->user()->hasRole(\App\Enums\UserRole::Admin))
                        <li>
                            <a href="{{ route('admin.users.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.users.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-users w-6 text-center text-base {{ request()->routeIs('admin.users.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Manajemen User</span>
                            </a>
                        </li>
                        @endif

                        {{-- Pesanan — semua role --}}
                        <li>
                            <a href="{{ route('admin.orders.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.orders.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-receipt w-6 text-center text-base {{ request()->routeIs('admin.orders.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Pesanan</span>
                            </a>
                        </li>

                        {{-- Pembayaran — admin, manager, cashier --}}
                        @if (auth()->user()->hasRole(\App\Enums\UserRole::Admin) || auth()->user()->hasRole(\App\Enums\UserRole::Manager) || auth()->user()->hasRole(\App\Enums\UserRole::Cashier))
                        <li>
                            <a href="{{ route('admin.payments.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.payments.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-credit-card w-6 text-center text-base {{ request()->routeIs('admin.payments.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Pembayaran</span>
                            </a>
                        </li>
                        @endif

                        {{-- Meja — semua role --}}
                        <li>
                            <a href="{{ route('admin.tables.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.tables.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-grip w-6 text-center text-base {{ request()->routeIs('admin.tables.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Meja</span>
                            </a>
                        </li>

                        {{-- Menu Makanan — semua role --}}
                        <li>
                            <a href="{{ route('admin.menu.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.menu.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-utensils w-6 text-center text-base {{ request()->routeIs('admin.menu.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Menu</span>
                            </a>
                        </li>

                        {{-- Rating — admin, manager --}}
                        @if (auth()->user()->isAdminOrManager())
                        <li>
                            <a href="{{ route('admin.ratings.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.ratings.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-ranking-star w-6 text-center text-base {{ request()->routeIs('admin.ratings.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Rating</span>
                            </a>
                        </li>
                        @endif

                        {{-- Reports — admin, manager --}}
                        @if (auth()->user()->isAdminOrManager())
                        <li>
                            <a href="{{ route('admin.reports.index') }}"
                               class="menu-item group {{ request()->routeIs('admin.reports.*') ? 'menu-item-active' : 'menu-item-inactive' }}">
                                <i class="fa-solid fa-money-bill-trend-up w-6 text-center text-base {{ request()->routeIs('admin.reports.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"></i>
                                <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text">Laporan Keuangan</span>
                            </a>
                        </li>
                        @endif

                    </ul>
                </div>
                {{-- /MENU GROUP --}}

            </nav>
        </div>
        {{-- /Scrollable nav --}}

        {{-- Sidebar Footer — Logout --}}
        <div class="mt-auto border-t border-gray-200 dark:border-gray-800 pt-4 pb-6">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="menu-item menu-item-inactive group w-full text-brand-500">
                    <i class="fa-solid fa-right-from-bracket w-6 text-center text-base menu-item-icon-inactive text-brand-500"></i>
                    <span :class="sidebarToggle ? 'lg:hidden' : ''" class="menu-item-text text-brand-500">Logout</span>
                </button>
            </form>
        </div>

    </aside>
    {{-- /SIDEBAR --}}


    {{-- ===== MAIN CONTENT AREA ===== --}}
    <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">

        {{-- ===== HEADER ===== --}}
        <header
            x-data="{ userDropdown: false, notifDropdown: false, notifying: true }"
            @click.outside="userDropdown = false; notifDropdown = false"
            class="sticky top-0 z-[999] flex w-full border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900"
        >
            <div class="flex grow items-center justify-between px-4 py-3 lg:px-6">

                {{-- Left: hamburger + page title --}}
                <div class="flex items-center gap-3">
                    {{-- Hamburger --}}
                    <button
                        type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-brand-500 hover:bg-gray-100 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-gray-800"
                        @click="sidebarToggle = !sidebarToggle; sidebarOpen = !sidebarOpen"
                    >
                        {{-- Desktop: collapse icon --}}
                        <svg class="hidden fill-current lg:block" width="16" height="12" viewBox="0 0 16 12"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.583 1a.75.75 0 0 1 .75-.75h13.333a.75.75 0 0 1 0 1.5H1.333A.75.75 0 0 1 .583 1Zm0 10a.75.75 0 0 1 .75-.75h13.333a.75.75 0 0 1 0 1.5H1.333A.75.75 0 0 1 .583 11ZM1.333 5.25a.75.75 0 0 0 0 1.5H8a.75.75 0 0 0 0-1.5H1.333Z" fill=""/></svg>
                        {{-- Mobile: open icon --}}
                        <svg :class="sidebarOpen ? 'hidden' : 'block lg:hidden'" class="fill-current" width="24" height="24" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M3.25 6a.75.75 0 0 1 .75-.75h16a.75.75 0 0 1 0 1.5H4A.75.75 0 0 1 3.25 6Zm0 12a.75.75 0 0 1 .75-.75h16a.75.75 0 0 1 0 1.5H4a.75.75 0 0 1-.75-.75ZM4 11.25a.75.75 0 0 0 0 1.5h8a.75.75 0 0 0 0-1.5H4Z" fill=""/></svg>
                        {{-- Mobile: close icon --}}
                        <svg :class="sidebarOpen ? 'block lg:hidden' : 'hidden'" class="fill-current" width="24" height="24" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.22 7.28a.75.75 0 0 1 1.06-1.06L12 10.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L13.06 12l4.72 4.72a.75.75 0 1 1-1.06 1.06L12 13.06l-4.72 4.72a.75.75 0 0 1-1.06-1.06L10.94 12 6.22 7.28Z" fill=""/></svg>
                    </button>

                    {{-- Page title (desktop) --}}
                    <h1 class="hidden text-base font-semibold text-brand-500 dark:text-white/90 lg:block">
                        @yield('page-title', 'Dashboard')
                    </h1>
                </div>

                {{-- Right: dark mode + notif + user --}}
                <div class="flex items-center gap-2">

                    {{-- Dark mode toggle --}}
                    <button
                        type="button"
                        @click="darkMode = !darkMode"
                        class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                    >
                        <svg class="hidden fill-current dark:block" width="20" height="20" viewBox="0 0 20 20"><path fill-rule="evenodd" clip-rule="evenodd" d="M10 1.54a.75.75 0 0 1 .75.75v1.25a.75.75 0 0 1-1.5 0V2.29a.75.75 0 0 1 .75-.75Zm0 5.25a3.21 3.21 0 1 0 0 6.42 3.21 3.21 0 0 0 0-6.42ZM5.294 10a4.71 4.71 0 1 1 9.42 0 4.71 4.71 0 0 1-9.42 0Zm10.687-4.92a.75.75 0 0 0-1.06-1.06l-.884.884a.75.75 0 1 0 1.06 1.06l.884-.884ZM18.458 10a.75.75 0 0 0-.75-.75h-1.25a.75.75 0 0 0 0 1.5h1.25a.75.75 0 0 0 .75-.75Zm-3.417 4.92a.75.75 0 0 0 1.06-1.06l-.884-.884a.75.75 0 1 0-1.06 1.06l.884.884ZM10 15.71a.75.75 0 0 1 .75.75v1.25a.75.75 0 0 1-1.5 0v-1.25a.75.75 0 0 1 .75-.75Zm-4.92-1.85a.75.75 0 0 0 1.06 1.06l.884-.884a.75.75 0 1 0-1.06-1.06l-.884.884ZM1.542 10a.75.75 0 0 0 .75.75h1.25a.75.75 0 0 0 0-1.5h-1.25a.75.75 0 0 0-.75.75Zm3.832-4.92a.75.75 0 0 0-1.06 1.06l.884.884a.75.75 0 1 0 1.06-1.06l-.884-.884Z" fill="currentColor"/></svg>
                        <svg class="fill-current dark:hidden" width="20" height="20" viewBox="0 0 20 20"><path d="M17.455 11.97a.75.75 0 0 0-.511-.643 6.5 6.5 0 0 1-8.27-8.27.75.75 0 0 0-.96-.96A8 8 0 1 0 18 10a7.97 7.97 0 0 0-.545-2.03Z" fill="currentColor"/></svg>
                    </button>


                    {{-- User dropdown --}}
                    <div class="relative" @click.outside="userDropdown = false">
                        <button
                            type="button"
                            @click="userDropdown = !userDropdown"
                            class="flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-brand-600 font-semibold text-sm dark:bg-brand-900/30 dark:text-brand-400">
                                {{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <span class="hidden sm:block max-w-[120px] truncate">
                                {{ auth()->user()->full_name ?? auth()->user()->name }}
                            </span>
                            <svg class="fill-current text-gray-400" width="16" height="16" viewBox="0 0 16 16"><path d="M3.833 5.917 8 10.083l4.167-4.166" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
                        </button>

                        {{-- Dropdown panel --}}
                        <div
                            x-show="userDropdown"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-56 origin-top-right rounded-xl border border-gray-200 bg-white shadow-theme-lg dark:border-gray-800 dark:bg-gray-900"
                            style="display:none"
                        >
                            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90 truncate">
                                    {{ auth()->user()->full_name ?? auth()->user()->name }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5">
                                    {{ auth()->user()->email }}
                                </p>
                                @php
                                    $roleBadgeColors = [
                                        'admin'   => 'bg-red-100 text-red-700',
                                        'manager' => 'bg-blue-100 text-blue-700',
                                        'staff'   => 'bg-green-100 text-green-700',
                                        'cashier' => 'bg-yellow-100 text-yellow-700',
                                    ];
                                    $badgeColor = $roleBadgeColors[auth()->user()->role->value] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="mt-1.5 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $badgeColor }}">
                                    {{ auth()->user()->role->label() }}
                                </span>
                            </div>
                            <div class="p-2 space-y-0.5">
                                {{-- Edit Profil --}}
                                <a href="{{ route('admin.profile.edit') }}"
                                   class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 {{ request()->routeIs('admin.profile.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-900/20 dark:text-brand-400' : '' }}">
                                    <svg class="fill-current shrink-0" width="16" height="16" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8ZM6.5 8a5.5 5.5 0 1 1 11 0 5.5 5.5 0 0 1-11 0ZM3.75 20a8.25 8.25 0 0 1 16.5 0 .75.75 0 0 1-1.5 0 6.75 6.75 0 0 0-13.5 0 .75.75 0 0 1-1.5 0Z" fill=""/></svg>
                                    Edit Profil
                                </a>

                                {{-- Divider --}}
                                <div class="my-1 border-t border-gray-100 dark:border-gray-800"></div>

                                {{-- Logout --}}
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10">
                                        <svg class="fill-current shrink-0" width="16" height="16" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 4.75A2.25 2.25 0 0 0 5.25 7v10A2.25 2.25 0 0 0 7.5 19.25H12a.75.75 0 0 1 0 1.5H7.5A3.75 3.75 0 0 1 3.75 17V7A3.75 3.75 0 0 1 7.5 3.25H12a.75.75 0 0 1 0 1.5H7.5Zm9.72 3.22a.75.75 0 0 1 1.06 0l3.5 3.5a.75.75 0 0 1 0 1.06l-3.5 3.5a.75.75 0 1 1-1.06-1.06l2.22-2.22H9a.75.75 0 0 1 0-1.5h10.44l-2.22-2.22a.75.75 0 0 1 0-1.06Z" fill=""/></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    {{-- /User dropdown --}}

                </div>
                {{-- /Right --}}
            </div>
        </header>
        {{-- /HEADER --}}


        {{-- ===== FLASH MESSAGES ===== --}}
        @if (session('success') || session('error') || $errors->any())
            <div class="px-4 pt-4 lg:px-6 space-y-2">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show"
                         class="flex items-start gap-3 rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700 dark:border-success-700/30 dark:bg-success-500/10 dark:text-success-400">
                        <svg class="mt-0.5 shrink-0 fill-current" width="16" height="16" viewBox="0 0 16 16"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13ZM0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8Zm11.78-2.47a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L4.22 8.59a.75.75 0 1 1 1.06-1.06L7 9.25l3.72-3.72a.75.75 0 0 1 1.06 0Z" fill=""/></svg>
                        <span class="flex-1">{{ session('success') }}</span>
                        <button @click="show = false" class="shrink-0 text-success-500 hover:text-success-700">
                            <svg class="fill-current" width="14" height="14" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.22 7.28a.75.75 0 0 1 1.06-1.06L12 10.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L13.06 12l4.72 4.72a.75.75 0 1 1-1.06 1.06L12 13.06l-4.72 4.72a.75.75 0 0 1-1.06-1.06L10.94 12 6.22 7.28Z" fill=""/></svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show"
                         class="flex items-start gap-3 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-700/30 dark:bg-error-500/10 dark:text-error-400">
                        <svg class="mt-0.5 shrink-0 fill-current" width="16" height="16" viewBox="0 0 16 16"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13ZM0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8Zm8-3.5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 8 4.5Zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" fill=""/></svg>
                        <span class="flex-1">{{ session('error') }}</span>
                        <button @click="show = false" class="shrink-0 text-error-500 hover:text-error-700">
                            <svg class="fill-current" width="14" height="14" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.22 7.28a.75.75 0 0 1 1.06-1.06L12 10.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L13.06 12l4.72 4.72a.75.75 0 1 1-1.06 1.06L12 13.06l-4.72 4.72a.75.75 0 0 1-1.06-1.06L10.94 12 6.22 7.28Z" fill=""/></svg>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div x-data="{ show: true }" x-show="show"
                         class="flex items-start gap-3 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-700/30 dark:bg-error-500/10 dark:text-error-400">
                        <svg class="mt-0.5 shrink-0 fill-current" width="16" height="16" viewBox="0 0 16 16"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13ZM0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8Zm8-3.5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 8 4.5Zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" fill=""/></svg>
                        <ul class="flex-1 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button @click="show = false" class="shrink-0 text-error-500 hover:text-error-700">
                            <svg class="fill-current" width="14" height="14" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M6.22 7.28a.75.75 0 0 1 1.06-1.06L12 10.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L13.06 12l4.72 4.72a.75.75 0 1 1-1.06 1.06L12 13.06l-4.72 4.72a.75.75 0 0 1-1.06-1.06L10.94 12 6.22 7.28Z" fill=""/></svg>
                        </button>
                    </div>
                @endif
            </div>
        @endif
        {{-- /FLASH MESSAGES --}}

        {{-- ===== PAGE CONTENT ===== --}}
        <main class="flex-1 p-4 lg:p-6">
            @yield('content')
        </main>
        {{-- /PAGE CONTENT --}}

    </div>
    {{-- /MAIN CONTENT AREA --}}

</div>
{{-- /PAGE WRAPPER --}}

@stack('modals')
@stack('scripts')
</body>
</html>
