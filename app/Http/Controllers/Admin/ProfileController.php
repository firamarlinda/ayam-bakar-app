<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * ProfileController — edit profil untuk user yang sedang login.
 */
class ProfileController extends Controller
{
    /**
     * GET /admin/profile
     */
    public function edit(): View
    {
        return view('admin.profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * PUT /admin/profile
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'name'      => ['required', 'string', 'max:255', 'alpha_dash',
                            \Illuminate\Validation\Rule::unique('users', 'name')->ignore($user->id)],
            'email'     => ['required', 'email', 'max:255',
                            \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'name.required'      => 'Username wajib diisi.',
            'name.unique'        => 'Username sudah digunakan.',
            'name.alpha_dash'    => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $user->full_name = $validated['full_name'];
        $user->name      = $validated['name'];
        $user->email     = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
