<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * UserController - Manajemen user/staff (Admin only).
 */
class UserController extends Controller
{
    /**
     * GET /admin/users
     * GET /admin/users?trash=1  → tampilkan soft-deleted
     */
    public function index(Request $request): View
    {
        $trash = $request->boolean('trash');

        $query = User::where('role', '!=', UserRole::Admin->value)
            ->orderBy('role')
            ->orderBy('full_name');

        if ($trash) {
            $query->onlyTrashed();
        }

        $users = $query->get();
        $roles = UserRole::cases();

        // Hitung jumlah user yang di-trash (untuk badge di tombol)
        $trashedCount = User::where('role', '!=', UserRole::Admin->value)
            ->onlyTrashed()
            ->count();

        return view('admin.users.index', compact('users', 'roles', 'trash', 'trashedCount'));
    }

    /**
     * GET /admin/users/create
     */
    public function create(): View
    {
        $roles = UserRole::cases();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * POST /admin/users
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', Password::min(8)->letters()->numbers(), 'confirmed'],
            'role'      => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['boolean'],
        ], [
            'name.required'      => 'Username wajib diisi.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required'      => 'Role wajib dipilih.',
        ]);

        User::create([
            'name'      => $validated['name'],
            'full_name' => $validated['full_name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => UserRole::from($validated['role']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * GET /admin/users/{user}
     */
    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * GET /admin/users/{user}/edit
     */
    public function edit(User $user): View
    {
        $roles = UserRole::cases();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * PUT /admin/users/{user}
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => ['nullable', Password::min(8)->letters()->numbers(), 'confirmed'],
            'role'      => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['boolean'],
        ], [
            'name.required'      => 'Username wajib diisi.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required'      => 'Role wajib dipilih.',
        ]);

        // Cegah admin mengubah role dirinya sendiri
        if ($user->id === auth()->id() && $validated['role'] !== $user->role->value) {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role akun sendiri.']);
        }

        $updateData = [
            'name'      => $validated['name'],
            'full_name' => $validated['full_name'],
            'email'     => $validated['email'],
            'role'      => UserRole::from($validated['role']),
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * DELETE /admin/users/{user}  → soft delete
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete(); // soft delete

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->full_name} berhasil dihapus.");
    }

    /**
     * PATCH /admin/users/{user}/restore  → restore soft-deleted
     */
    public function restore(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('admin.users.index', ['trash' => 1])
            ->with('success', "User {$user->full_name} berhasil dipulihkan.");
    }

    /**
     * DELETE /admin/users/{user}/force  → force delete permanen
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('admin.users.index', ['trash' => 1])
            ->with('success', "User {$user->full_name} berhasil dihapus permanen.");
    }

    /**
     * PATCH /admin/users/{user}/toggle-active
     */
    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "User {$user->full_name} berhasil {$status}.");
    }
}
