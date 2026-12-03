<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan halaman pengaturan akun pengguna.
     */
    public function index(Request $request): View
    {
        return view('settings.user', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Perbarui email login pengguna.
     */
    public function updateEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => strtolower($request->input('email')),
            ]);
        }

        $data = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'email_current_password' => ['required', 'current_password'],
        ]);

        $user->update([
            'email' => $data['email'],
        ]);

        return back()->with('success', 'Email berhasil diperbarui.');
    }

    /**
     * Perbarui password login pengguna.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => $data['password'],
        ]);

        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
