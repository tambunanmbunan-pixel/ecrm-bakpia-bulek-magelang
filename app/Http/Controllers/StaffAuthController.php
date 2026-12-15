<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'owner'], true)) {
            return redirect()->route(Auth::user()->role === 'owner' ? 'owner.dashboard' : 'admin.dashboard');
        }

        return view('auth.staff-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email staf wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt(
            ['email' => strtolower(trim($validated['email'])), 'password' => $validated['password']],
            $request->boolean('remember')
        )) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi staf tidak sesuai.']);
        }

        $user = Auth::user();
        if (! in_array($user->role, ['admin', 'owner'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Portal ini khusus untuk Admin/Kasir dan Owner. Pelanggan silakan masuk melalui halaman Masuk Pelanggan.']);
        }

        $request->session()->regenerate();

        return redirect()
            ->route($user->role === 'owner' ? 'owner.dashboard' : 'admin.dashboard')
            ->with('success', "Selamat datang, {$user->name}.");
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        if (! app()->environment(['local', 'testing'])) {
            abort(403);
        }

        $validated = $request->validate([
            'demo_email' => ['required', 'email'],
        ]);

        $allowedStaffDemos = [
            'admin@bakpiabulek.id',
            'owner@bakpiabulek.id',
        ];

        if (! in_array($validated['demo_email'], $allowedStaffDemos, true)) {
            return back()->with('error', 'Akun demo staf tidak valid.');
        }

        $user = User::where('email', $validated['demo_email'])
            ->whereIn('role', ['admin', 'owner'])
            ->first();

        if (! $user) {
            return back()->with('error', 'Akun demo staf belum tersedia di database.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route($user->role === 'owner' ? 'owner.dashboard' : 'admin.dashboard')
            ->with('success', "Selamat datang, {$user->name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login')->with('success', 'Anda telah keluar dari panel internal.');
    }
}
