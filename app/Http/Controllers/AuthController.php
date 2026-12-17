<?php

namespace App\Http\Controllers;

use App\Models\PointTransaction;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role === 'pelanggan') {
            return redirect()->route('member.dashboard');
        }

        return view('auth.index', ['initialMode' => 'login']);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role === 'pelanggan') {
            return redirect()->route('member.dashboard');
        }

        return view('auth.index', ['initialMode' => 'register']);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt(
            ['email' => strtolower(trim($validated['email'])), 'password' => $validated['password']],
            $request->boolean('remember')
        )) {
            return back()
                ->withInput($request->only('email'))
                ->with('auth_mode', 'login')
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai. Silakan periksa kembali.']);
        }

        $user = Auth::user();
        if ($user->role !== 'pelanggan') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->with('auth_mode', 'login')
                ->withErrors(['email' => 'Akun internal staf atau owner silakan masuk melalui halaman login staf (/staff/login).']);
        }

        $request->session()->regenerate();

        return redirect()
            ->intended(route('member.dashboard'))
            ->with('success', "Sugeng rawuh, {$user->name}! Saldo poin Anda saat ini {$user->points} poin.");
    }

    public function register(Request $request): RedirectResponse
    {
        $normalizedPhone = preg_replace('/[\s\-()]/', '', (string) $request->input('phone', ''));
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
            'phone' => $normalizedPhone,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/', 'unique:users,phone'],
            'segment' => ['required', 'in:retail_lokal,wisatawan,grosir_hajatan'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email atau Nomor WhatsApp sudah terdaftar di sistem.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Masukkan nomor WhatsApp Indonesia yang valid (contoh: 081234567890).',
            'phone.unique' => 'Email atau Nomor WhatsApp sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $expiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => 'pelanggan',
                'segment' => $validated['segment'],
                'level_member' => 'silver',
                'points' => LoyaltyService::REGISTRATION_BONUS_POINTS,
                'points_expired_at' => $expiry,
            ]);

            PointTransaction::create([
                'user_id' => $user->id,
                'order_id' => null,
                'type' => 'earn_register',
                'points' => LoyaltyService::REGISTRATION_BONUS_POINTS,
                'description' => 'Bonus pendaftaran member baru Bakpia Tradisional Bulek (+20 Poin)',
                'expires_at' => $expiry,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->intended(route('member.dashboard'))
            ->with('success', "Selamat datang, {$user->name}! Akun Silver Member Anda aktif dengan bonus +20 poin awal.");
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        if (! app()->environment(['local', 'testing'])) {
            abort(403);
        }

        $validated = $request->validate([
            'demo_email' => ['required', 'email'],
        ]);

        $allowedCustomerDemos = [
            'sari@pelanggan.id',
            'hendra@hajatan.id',
            'ani@magelang.id',
        ];

        if (! in_array($validated['demo_email'], $allowedCustomerDemos, true)) {
            return back()->with('error', 'Akun demo pelanggan tidak valid.');
        }

        $user = User::where('email', $validated['demo_email'])->where('role', 'pelanggan')->first();
        if (! $user) {
            return back()->with('error', 'Akun demo belum tersedia di database.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('member.dashboard')
            ->with('success', "Sugeng rawuh, {$user->name}! Saldo poin Anda saat ini {$user->points} poin.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }
}
