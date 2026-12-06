<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function welcome(): View
    {
        return view('auth.welcome');
    }

    public function showLogin(Request $request): View
    {
        $mode = $request->query('mode') === 'admin' ? 'admin' : 'customer';

        return view('auth.login', [
            'mode' => $mode,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $mode = $request->input('mode') === 'admin' ? 'admin' : 'customer';

        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau nomor HP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginField = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $remember = $request->boolean('remember');

        if (! Auth::attempt([$loginField => $validated['login'], 'password' => $validated['password']], $remember)) {
            return back()
                ->withInput($request->only('login', 'mode', 'remember'))
                ->withErrors(['login' => 'Email/nomor HP atau password tidak sesuai.']);
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($mode === 'admin') {
            if (! $user->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('login', 'mode'))
                    ->withErrors(['login' => 'Akun ini tidak memiliki akses admin.']);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('home'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp/HP wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => 'customer',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat. Selamat datang di Gurau Baturraden!');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password', ['sentEmail' => session('sent_email')]);
    }

    public function sendForgotPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Masukkan alamat email terdaftar.',
            'email.email' => 'Format email tidak valid.',
        ]);

        return redirect()->route('password.request')->with('sent_email', $validated['email']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari akun.');
    }
}
