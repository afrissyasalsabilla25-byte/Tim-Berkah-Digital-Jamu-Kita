<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Display the admin registration page.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming admin registration request.
     */
    public function register(Request $request): RedirectResponse
    {
        $roleNames = [
            Role::ADMIN_OPERASIONAL => 'Admin Operasional',
            Role::ADMIN_PEMBUKUAN => 'Admin Pembukuan',
        ];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(array_keys($roleNames))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email admin ini sudah terdaftar.',
            'role.required' => 'Peran admin wajib dipilih.',
            'role.in' => 'Peran admin tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        $roleSlug = $validated['role'];
        $role = Role::firstOrCreate(
            ['slug' => $roleSlug],
            ['name' => $roleNames[$roleSlug]],
        );

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role_id' => $role->id,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.products');
    }
}
