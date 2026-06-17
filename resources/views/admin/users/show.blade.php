@extends('layouts.admin')

@section('title', 'Detail User — ' . ($user->full_name ?? $user->name))
@section('page-title', 'Detail User')

@section('content')

@php
    $roleColors = [
        'admin'   => ['bg' => 'bg-red-100',    'text' => 'text-red-700',    'icon_bg' => 'bg-red-50',    'icon' => 'text-red-500',    'border' => 'border-red-200'],
        'manager' => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'icon_bg' => 'bg-blue-50',   'icon' => 'text-blue-500',   'border' => 'border-blue-200'],
        'staff'   => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'icon_bg' => 'bg-green-50',  'icon' => 'text-green-500',  'border' => 'border-green-200'],
        'cashier' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'icon_bg' => 'bg-yellow-50', 'icon' => 'text-yellow-500', 'border' => 'border-yellow-200'],
    ];
    $rc = $roleColors[$user->role->value] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon_bg' => 'bg-gray-50', 'icon' => 'text-gray-500', 'border' => 'border-gray-200'];
@endphp

{{-- ── Header bar ── --}}
<div class="mb-6 flex items-center justify-between gap-3">
    <a href="{{ route('admin.users.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition-colors">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        Kembali ke Daftar User
    </a>

    <div class="flex items-center gap-2">
        <a href="{{ route('admin.users.edit', $user) }}"
           class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold bg-success-500 text-white hover:bg-success-700 transition-colors shadow-theme-sm hover:opacity-90 transition-opacity"
           >
            <i class="fa-solid fa-pen text-xs"></i>
            Edit User
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── Kolom kiri: Avatar + info singkat ── --}}
    <div class="lg:col-span-1 flex flex-col gap-4">

        {{-- Profile card --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs overflow-hidden">
            {{-- Banner warna role --}}
            <div class="h-20 {{ $rc['bg'] }} flex items-end px-5 pb-3"
                 style="background: linear-gradient(135deg, var(--tw-gradient-from), var(--tw-gradient-to));">
            </div>

            <div class="px-5 pb-5 -mt-8">
                {{-- Avatar --}}
                <div class="flex items-end justify-between mb-3">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl border-4 border-white shadow-theme-sm font-bold text-2xl
                                 {{ $rc['bg'] }} {{ $rc['text'] }}">
                        {{ strtoupper(substr($user->full_name ?? $user->name, 0, 1)) }}
                    </span>
                    {{-- Status badge --}}
                    @if ($user->is_active)
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold bg-success-50 text-success-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-success-500"></span>Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Nonaktif
                        </span>
                    @endif
                </div>

                <h2 class="text-lg font-bold text-gray-800 leading-tight">
                    {{ $user->full_name ?? $user->name }}
                </h2>
                <p class="text-sm text-gray-400 mb-3">{{ '@' . $user->name }}</p>

                {{-- Role badge --}}
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $rc['bg'] }} {{ $rc['text'] }}">
                    <i class="fa-solid fa-shield-halved text-[10px]"></i>
                    {{ $user->role->label() }}
                </span>
            </div>
        </div>

        {{-- Quick stats --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Info Akun</h3>
            <ul class="space-y-3">
                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $rc['icon_bg'] }}">
                        <i class="fa-solid fa-envelope text-xs {{ $rc['icon'] }}"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs text-gray-400">Email</p>
                        <p class="text-sm font-medium text-gray-700 truncate">{{ $user->email }}</p>
                    </div>
                </li>

                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $rc['icon_bg'] }}">
                        <i class="fa-solid fa-clock text-xs {{ $rc['icon'] }}"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Login Terakhir</p>
                        <p class="text-sm font-medium text-gray-700">
                            {{ $user->last_login ? $user->last_login->format('d M Y, H:i') : 'Belum pernah' }}
                        </p>
                        @if ($user->last_login)
                            <p class="text-xs text-gray-400">{{ $user->last_login->diffForHumans() }}</p>
                        @endif
                    </div>
                </li>

                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $rc['icon_bg'] }}">
                        <i class="fa-solid fa-calendar-plus text-xs {{ $rc['icon'] }}"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Dibuat</p>
                        <p class="text-sm font-medium text-gray-700">
                            {{ $user->created_at->format('d M Y, H:i') }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                    </div>
                </li>

                <li class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $rc['icon_bg'] }}">
                        <i class="fa-solid fa-pen-to-square text-xs {{ $rc['icon'] }}"></i>
                    </span>
                    <div>
                        <p class="text-xs text-gray-400">Terakhir Diperbarui</p>
                        <p class="text-sm font-medium text-gray-700">
                            {{ $user->updated_at->format('d M Y, H:i') }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $user->updated_at->diffForHumans() }}</p>
                    </div>
                </li>
            </ul>
        </div>

    </div>

    {{-- ── Kolom kanan: Detail lengkap ── --}}
    <div class="lg:col-span-2 flex flex-col gap-4">

        {{-- Informasi Dasar --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-5" style="border-bottom: 2px solid #E63946; padding-bottom: 12px;">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                    <i class="fa-solid fa-user text-xs text-brand-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Informasi Dasar</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Nama Lengkap</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $user->full_name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Username</p>
                    <p class="text-sm font-semibold text-gray-800">{{ '@' . $user->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Email</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Role</p>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $rc['bg'] }} {{ $rc['text'] }}">
                        {{ $user->role->label() }}
                    </span>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Status Akun</p>
                    @if ($user->is_active)
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-success-50 text-success-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-success-500"></span>Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gray-100 text-gray-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Nonaktif
                        </span>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Email Terverifikasi</p>
                    @if ($user->email_verified_at)
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-success-50 text-success-700">
                            <i class="fa-solid fa-circle-check text-[10px]"></i>
                            {{ $user->email_verified_at->format('d M Y') }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gray-100 text-gray-500">
                            <i class="fa-solid fa-circle-xmark text-[10px]"></i>
                            Belum diverifikasi
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Aktivitas Akun --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-5" style="border-bottom: 2px solid #E63946; padding-bottom: 12px;">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                    <i class="fa-solid fa-chart-line text-xs text-brand-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Aktivitas Akun</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                {{-- Login terakhir --}}
                <div class="rounded-xl border border-gray-100 p-4 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $rc['icon_bg'] }} mx-auto mb-2">
                        <i class="fa-solid fa-right-to-bracket {{ $rc['icon'] }}"></i>
                    </span>
                    <p class="text-xs text-gray-400 mb-0.5">Login Terakhir</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $user->last_login ? $user->last_login->diffForHumans() : '—' }}
                    </p>
                    @if ($user->last_login)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $user->last_login->format('d M Y') }}</p>
                    @endif
                </div>

                {{-- Dibuat --}}
                <div class="rounded-xl border border-gray-100 p-4 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $rc['icon_bg'] }} mx-auto mb-2">
                        <i class="fa-solid fa-user-plus {{ $rc['icon'] }}"></i>
                    </span>
                    <p class="text-xs text-gray-400 mb-0.5">Bergabung</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $user->created_at->diffForHumans() }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $user->created_at->format('d M Y') }}</p>
                </div>

                {{-- Diperbarui --}}
                <div class="rounded-xl border border-gray-100 p-4 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $rc['icon_bg'] }} mx-auto mb-2">
                        <i class="fa-solid fa-rotate {{ $rc['icon'] }}"></i>
                    </span>
                    <p class="text-xs text-gray-400 mb-0.5">Diperbarui</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $user->updated_at->diffForHumans() }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $user->updated_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Aksi Cepat --}}
        @if ($user->id !== auth()->id())
        <div class="rounded-2xl bg-white border border-gray-100 shadow-theme-xs p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-5" style="border-bottom: 2px solid #E63946; padding-bottom: 12px;">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-red-50">
                    <i class="fa-solid fa-bolt text-xs text-brand-500"></i>
                </span>
                <h3 class="text-base font-semibold text-gray-800">Aksi Cepat</h3>
            </div>

            <div class="flex flex-wrap gap-3">
                {{-- Toggle aktif --}}
                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-colors
                                   {{ $user->is_active
                                       ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100 border border-yellow-200'
                                       : 'bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200' }}">
                        @if ($user->is_active)
                            <i class="fa-solid fa-ban text-xs"></i> Nonaktifkan
                        @else
                            <i class="fa-solid fa-circle-check text-xs"></i> Aktifkan
                        @endif
                    </button>
                </form>

                {{-- Hapus (soft delete) --}}
                <button type="button"
                        onclick="confirmDelete('{{ route('admin.users.destroy', $user) }}', '{{ addslashes($user->full_name ?? $user->name) }}')"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold bg-error-50 text-error-600 hover:bg-error-100 border border-red-200 transition-colors">
                    <i class="fa-solid fa-trash text-xs"></i>
                    Hapus User
                </button>
            </div>
        </div>
        @endif

    </div>
</div>

{{-- ── Modal Soft Delete ── --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />

@endsection
