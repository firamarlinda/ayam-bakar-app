@extends('layouts.admin')

@section('title', $trash ? 'Trash User' : 'Manajemen User')
@section('page-title', $trash ? 'Trash User' : 'Manajemen User')

@section('content')

{{-- ── Header bar ── --}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ $trash ? 'Trash User' : 'Manajemen User' }}</h2>
        @if ($trash)
            <p class="text-sm text-gray-500 mt-1">User yang telah dihapus. Bisa dipulihkan atau dihapus permanen.</p>
        @else
            <p class="text-sm text-gray-500 mt-1">Kelola akun manager, staff, dan kasir.</p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-3">
        {{-- Tombol Trash --}}
        <a href="{{ $trash ? route('admin.users.index') : route('admin.users.index', ['trash' => 1]) }}"
           class="relative inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition-colors
                  {{ $trash ? 'border-gray-800 bg-gray-800 text-white' : 'border-gray-200 bg-white text-error-600 hover:border-error-600' }}">
            <i class="fa-solid fa-trash text-sm"></i>
            <span>{{ $trash ? 'Kembali ke Daftar' : 'Trash' }}</span>
            @if (!$trash && $trashedCount > 0)
                <span class="absolute -top-1.5 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-error-500 text-white text-[10px] font-bold leading-none">
                    {{ $trashedCount > 9 ? '9+' : $trashedCount }}
                </span>
            @endif
        </a>

        {{-- Tombol Tambah (hanya di mode normal) --}}
        @if (!$trash)
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-theme-sm hover:opacity-90 transition-opacity"
           style="background: linear-gradient(135deg, #E63946 0%, #c92d39 100%);">
            <i class="fa-solid fa-plus text-sm"></i>
            <span>Tambah User</span>
        </a>
        @endif
    </div>
</div>

{{-- ── Role summary cards (hanya mode normal) ── --}}
@if (!$trash)
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    @foreach ($roles as $role)
        @if ($role !== \App\Enums\UserRole::Admin)
            @php
                $count = $users->where('role', $role)->count();
                $cardStyles = [
                    'manager' => [
                        'border'  => 'border-blue-200',
                        'icon_bg' => 'bg-blue-100',
                        'icon'    => '#3b82f6',
                        'count'   => 'text-blue-700',
                        'label'   => 'text-blue-500',
                    ],
                    'staff' => [
                        'border'  => 'border-green-200',
                        'icon_bg' => 'bg-green-100',
                        'icon'    => '#22c55e',
                        'count'   => 'text-green-700',
                        'label'   => 'text-green-500',
                    ],
                    'cashier' => [
                        'border'  => 'border-yellow-200',
                        'icon_bg' => 'bg-yellow-100',
                        'icon'    => '#eab308',
                        'count'   => 'text-yellow-700',
                        'label'   => 'text-yellow-600',
                    ],
                ];
                $cs = $cardStyles[$role->value] ?? [
                    'border'  => 'border-gray-200',
                    'icon_bg' => 'bg-gray-100',
                    'icon'    => '#6b7280',
                    'count'   => 'text-gray-700',
                    'label'   => 'text-gray-500',
                ];
            @endphp
            <div class="rounded-2xl border {{ $cs['border'] }} p-4 shadow-theme-xs flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $cs['icon_bg'] }}">
                    <i class="fa-solid fa-user text-base" style="color: {{ $cs['icon'] }};"></i>
                </span>
                <div>
                    <p class="text-2xl font-bold {{ $cs['count'] }}">{{ $count }}</p>
                    <p class="text-xs font-medium {{ $cs['label'] }} uppercase tracking-wide mt-0.5">{{ $role->label() }}</p>
                </div>
            </div>
        @endif
    @endforeach
</div>
@endif

{{-- ── Table card ── --}}
<div class="overflow-hidden rounded-2xl border bg-white shadow-theme-xs
            {{ $trash ? 'border-orange-200' : 'border-gray-100' }}">

    {{-- Card header --}}
    <div class="flex items-center justify-between px-5 py-4 sm:px-6 sm:py-5"
         style="border-bottom: 2px solid {{ $trash ? '#f97316' : '#E63946' }};">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg"
                  style="background: {{ $trash ? '#fff7ed' : '#fff5f5' }};">
                @if ($trash)
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M10.556 3.25h2.888c.28 0 .528.163.644.418l.412.832H9.5l.412-.832a.714.714 0 0 1 .644-.418ZM7.75 4.5l-.663 1.34A2.25 2.25 0 0 0 5.25 8v.25H4a.75.75 0 0 0 0 1.5h.25v9A2.25 2.25 0 0 0 6.5 21h11a2.25 2.25 0 0 0 2.25-2.25v-9H20a.75.75 0 0 0 0-1.5h-1.25V8a2.25 2.25 0 0 0-1.837-2.16L16.25 4.5H7.75ZM6.75 8a.75.75 0 0 1 .75-.75h9a.75.75 0 0 1 .75.75v.25H6.75V8Zm1 3.25a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0V12a.75.75 0 0 1 .75-.75Zm4.5 0a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0V12a.75.75 0 0 1 .75-.75Zm4.5 0a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0V12a.75.75 0 0 1 .75-.75Z"
                              fill="#f97316"/>
                    </svg>
                @else
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M12 2.75a4.25 4.25 0 1 0 0 8.5 4.25 4.25 0 0 0 0-8.5ZM6.25 7a5.75 5.75 0 1 1 11.5 0A5.75 5.75 0 0 1 6.25 7ZM3.25 19a8.75 8.75 0 0 1 17.5 0 .75.75 0 0 1-1.5 0 7.25 7.25 0 0 0-14.5 0 .75.75 0 0 1-1.5 0Z"
                              fill="#E63946"/>
                    </svg>
                @endif
            </span>
            <h3 class="text-base font-semibold text-gray-800">
                {{ $trash ? 'User Terhapus' : 'Daftar User' }}
            </h3>
            @if ($trash)
                <span class="inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-700">
                    {{ $users->count() }} item
                </span>
            @endif
        </div>
    </div>

    <div class="p-5 sm:p-6">
        <table id="table-users" class="min-w-full">
                <thead>
                    <tr style="border-bottom: 1px solid #f2f4f7;">
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">No.</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Nama</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Email</th>
                        <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Role</th>
                        @if ($trash)
                            <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Dihapus</th>
                        @else
                            <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                            <th class="px-3 py-3 text-left text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Login Terakhir</th>
                        @endif
                        <th class="px-3 py-3 text-center text-theme-xs font-semibold text-gray-400 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50/50 transition-colors {{ $trash ? 'opacity-75' : '' }}">
                            <td class="px-3 py-3 text-left text-theme-xs font-medium text-gray-400">{{ $loop->iteration }}</td>

                            {{-- Nama --}}
                            <td class="px-3 py-3 text-left">
                                <a href="{{ route('admin.users.show', $user) }}" class="flex items-center gap-2.5 group">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-semibold text-sm
                                                 {{ $trash ? 'bg-gray-100 text-gray-500' : 'bg-brand-100 text-brand-600' }}">
                                        {{ strtoupper(substr($user->full_name ?? $user->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-medium group-hover:text-brand-500 transition-colors {{ $trash ? 'text-gray-500 line-through' : 'text-gray-800' }}">
                                            {{ $user->full_name ?? $user->name }}
                                        </p>
                                        <p class="text-xs text-gray-400">{{ '@' . $user->name }}</p>
                                    </div>
                                </a>
                            </td>

                            {{-- Email --}}
                            <td class="px-3 py-3 text-left text-sm {{ $trash ? 'text-gray-400' : 'text-gray-600' }}">
                                {{ $user->email }}
                            </td>

                            {{-- Role --}}
                            <td class="px-3 py-3 text-left">
                                @php
                                    $roleColors = [
                                        'manager' => 'bg-blue-100 text-blue-700',
                                        'staff'   => 'bg-green-100 text-green-700',
                                        'cashier' => 'bg-yellow-100 text-yellow-700',
                                    ];
                                    $roleColor = $trash
                                        ? 'bg-gray-100 text-gray-500'
                                        : ($roleColors[$user->role->value] ?? 'bg-gray-100 text-gray-700');
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleColor }}">
                                    {{ $user->role->label() }}
                                </span>
                            </td>

                            {{-- Kolom kondisional --}}
                            @if ($trash)
                                <td class="px-3 text-left py-3 text-xs text-orange-500">
                                    {{ $user->deleted_at->diffForHumans() }}
                                </td>
                            @else
                                <td class="px-3 text-left py-3">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-blue-50 text-blue-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-error-50 text-error-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-error-400"></span>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 text-left py-3 text-xs text-gray-400">
                                    {{ $user->last_login ? $user->last_login->diffForHumans() : ' - ' }}
                                </td>
                            @endif

                            {{-- Aksi --}}
                            <td class="px-3 text-center py-3">
                                <div class="flex items-center justify-center gap-1">
                                    @if ($trash)
                                        {{-- Restore --}}
                                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" title="Pulihkan"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                                <i class="fa-solid fa-rotate-left text-sm"></i>
                                            </button>
                                        </form>

                                        {{-- Force Delete --}}
                                        <button type="button" title="Hapus Permanen"
                                                onclick="confirmForceDelete('{{ route('admin.users.force-delete', $user->id) }}', '{{ addslashes($user->full_name ?? $user->name) }}')"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    @else
                                        {{-- Detail --}}
                                        <a href="{{ route('admin.users.show', $user) }}" title="Lihat Detail"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">
                                            <i class="fa-solid fa-eye text-sm"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.users.edit', $user) }}" title="Edit"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-success-50 text-success-700 hover:bg-success-100 transition-colors">
                                            <i class="fa-solid fa-pen text-sm"></i>
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            {{-- Toggle aktif --}}
                                            <button type="button"
                                                    title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                    onclick="confirmToggleActive(
                                                        '{{ route('admin.users.toggle-active', $user) }}',
                                                        '{{ addslashes($user->full_name ?? $user->name) }}',
                                                        {{ $user->is_active ? 'true' : 'false' }}
                                                    )"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg transition-colors
                                                           {{ $user->is_active ? 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100' : 'bg-blue-50 text-blue-600 hover:bg-blue-100' }}">
                                                @if ($user->is_active)
                                                    <i class="fa-solid fa-ban text-sm"></i>
                                                @else
                                                    <i class="fa-solid fa-circle-check text-sm"></i>
                                                @endif
                                            </button>

                                            {{-- Soft Delete --}}
                                            <button type="button" title="Hapus"
                                                    onclick="confirmDelete('{{ route('admin.users.destroy', $user) }}', '{{ addslashes($user->full_name ?? $user->name) }}')"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-error-50 text-error-600 hover:bg-error-100 transition-colors">
                                                <i class="fa-solid fa-trash text-sm"></i>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $trash ? 6 : 7 }}" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-4xl">{{ $trash ? '🗑️' : '👤' }}</span>
                                    <p class="text-sm text-gray-400">
                                        {{ $trash ? 'Tidak ada user yang dihapus.' : 'Belum ada user.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
    </div>
</div>

{{-- ── Modal Soft Delete ── --}}
<x-admin.modal-scripts />
<x-admin.modal-delete />
<x-admin.modal-force-delete />
<x-admin.modal-toggle-active />

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#table-users', {
        searchable: true,
        paging: true,
        perPage: 15,
        sortable: true,
        labels: {
            placeholder: 'Cari user...',
            noRows: 'Tidak ada user ditemukan',
        },
        columns: [
            { select: 0, sortable: false },
            { select: {{ $trash ? 5 : 6 }}, sortable: false },
        ],
    });
});
</script>
@endpush
