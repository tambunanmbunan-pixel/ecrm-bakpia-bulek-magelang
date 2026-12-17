@extends('layouts.public')

@section('title', 'Masuk & Daftar Member (+20 Poin) — Bakpia Tradisional Bulek Magelang')

@section('content')
    @php
        $mode = session('auth_mode', $initialMode ?? 'login');
        if ($errors->hasAny(['name', 'phone', 'segment', 'password_confirmation'])) {
            $mode = 'register';
        }
    @endphp

    <div
        x-data="{
            mode: '{{ $mode }}',
            loginEmail: '{{ old('email', '') }}',
            loginPassword: '',
            fillDemo(email) {
                this.mode = 'login';
                this.loginEmail = email;
                this.loginPassword = 'password123';
            }
        }"
        class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8"
    >
        @if(session('access_notice'))
            <div role="alert" class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">{{ session('access_notice') }}</div>
        @endif
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Tabbed Register (+20 Poin) & Customer Login Form --}}
            <div class="mx-auto w-full max-w-2xl rounded-2xl border border-[#E6D7C7] bg-white p-6 sm:p-8 lg:col-span-12">
                <div class="grid grid-cols-2 gap-1.5 rounded-xl bg-[#F3E8DC] p-1" role="tablist" aria-label="Pilih masuk atau daftar akun">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="mode === 'register'"
                        @click="mode = 'register'"
                        :class="mode === 'register' ? 'bg-white text-[#8B4513] shadow-sm' : 'text-[#5C4638] hover:text-[#2C1E16]'"
                        class="rounded-lg py-2.5 text-xs font-semibold transition-colors"
                    >
                        Daftar Member (+20 Poin)
                    </button>
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="mode === 'login'"
                        @click="mode = 'login'"
                        :class="mode === 'login' ? 'bg-white text-[#8B4513] shadow-sm' : 'text-[#5C4638] hover:text-[#2C1E16]'"
                        class="rounded-lg py-2.5 text-xs font-semibold transition-colors"
                    >
                        Masuk Akun Pelanggan
                    </button>
                </div>

                {{-- Register Form --}}
                <form x-show="mode === 'register'" x-cloak method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <span class="inline-block rounded-full bg-[#F5E6D3] px-3 py-1 text-[11px] font-semibold text-[#8B4513]">
                            ★ BONUS PENDAFTARAN +20 POIN AWAL · OTOMATIS TIER SILVER
                        </span>
                        <h1 class="mt-2 font-display text-2xl font-semibold text-[#2C1E16]">
                            Daftar Akun Pelanggan Baru
                        </h1>
                        <p class="mt-1 text-sm text-[#5C4638]">
                            Otomatis aktif sebagai <span class="font-semibold">Silver Member</span> dengan saldo awal
                            <span class="font-semibold text-[#8B4513]">+20 poin</span> (berlaku 6 bulan).
                        </p>
                    </div>

                    <div>
                        <label for="reg-name" class="block text-xs font-semibold text-[#3E2C22]">Nama Lengkap</label>
                        <input
                            id="reg-name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name') }}"
                            placeholder="Contoh: Ratna Dewi"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >
                        @error('name') <p class="mt-1 text-xs text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reg-email" class="block text-xs font-semibold text-[#3E2C22]">Email</label>
                            <input
                                id="reg-email"
                                name="email"
                                type="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="ratna@email.com"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                            @error('email') <p class="mt-1 text-xs text-red-700" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="reg-phone" class="block text-xs font-semibold text-[#3E2C22]">Nomor WhatsApp</label>
                            <input
                                id="reg-phone"
                                name="phone"
                                type="tel"
                                required
                                value="{{ old('phone') }}"
                                placeholder="0812xxxxxxxx"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                            @error('phone') <p class="mt-1 text-xs text-red-700" role="alert">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="reg-segment" class="block text-xs font-semibold text-[#3E2C22]">Tipe Pembeli / Segmen</label>
                        <select
                            id="reg-segment"
                            name="segment"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-white px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >
                            <option value="retail_lokal" @selected(old('segment') === 'retail_lokal')>Retail Lokal (Konsumsi Harian)</option>
                            <option value="wisatawan" @selected(old('segment') === 'wisatawan')>Wisatawan / Pembeli Oleh-Oleh</option>
                            <option value="grosir_hajatan" @selected(old('segment') === 'grosir_hajatan')>Grosir / Pemesan Hajatan (&gt;10 boks)</option>
                        </select>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reg-password" class="block text-xs font-semibold text-[#3E2C22]">Kata Sandi (Min. 6 Karakter)</label>
                            <input
                                id="reg-password"
                                name="password"
                                type="password"
                                required
                                minlength="6"
                                placeholder="Minimal 6 karakter"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                            @error('password') <p class="mt-1 text-xs text-red-700" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="reg-password-confirm" class="block text-xs font-semibold text-[#3E2C22]">Konfirmasi Kata Sandi</label>
                            <input
                                id="reg-password-confirm"
                                name="password_confirmation"
                                type="password"
                                required
                                minlength="6"
                                placeholder="Ulangi kata sandi"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#8B4513] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                    >
                        Buat Akun &amp; Klaim +20 Poin
                    </button>
                </form>

                {{-- Customer Login Form --}}
                <form x-show="mode === 'login'" x-cloak method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <h1 class="font-display text-2xl font-semibold text-[#2C1E16]">
                            Masuk ke Portal Member Bakpia Bulek
                        </h1>
                        <p class="mt-1 text-sm text-[#5C4638]">
                            Masuk dengan akun pelanggan Anda untuk memantau riwayat pesanan, saldo poin loyalitas, dan menukar voucher.
                        </p>
                    </div>

                    <div>
                        <label for="login-email" class="block text-xs font-semibold text-[#3E2C22]">Email</label>
                        <input
                            id="login-email"
                            name="email"
                            type="email"
                            required
                            x-model="loginEmail"
                            placeholder="nama@email.com"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >
                        @error('email') <p class="mt-1 text-xs text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="login-password" class="block text-xs font-semibold text-[#3E2C22]">Kata Sandi</label>
                        <input
                            id="login-password"
                            name="password"
                            type="password"
                            required
                            x-model="loginPassword"
                            placeholder="Masukkan kata sandi"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-[#5C4638]">
                            <input type="checkbox" name="remember" class="rounded border-[#D8C5B2] text-[#8B4513] focus:ring-[#8B4513]">
                            <span>Ingat sesi saya</span>
                        </label>
                        <button type="button" @click="mode = 'register'" class="font-semibold text-[#8B4513] hover:underline">
                            Belum punya akun? Daftar (+20 Poin)
                        </button>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#8B4513] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                    >
                        Masuk ke Portal Member &rarr;
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
