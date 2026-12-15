<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Panel Internal (Staf &amp; Owner) — Bakpia Tradisional Bulek Magelang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F1F5F9] text-[#0F172A] antialiased">
    <div
        x-data="{
            email: '{{ old('email', '') }}',
            password: '',
            fillStaff(e) {
                this.email = e;
                this.password = 'password123';
            }
        }"
        class="flex min-h-screen flex-col items-center justify-center px-4 py-10"
    >
        <div class="w-full max-w-md space-y-6">
            {{-- Brand Identity --}}
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#1C2434] font-display text-lg font-bold text-white shadow-sm">
                    BB
                </div>
                <h1 class="mt-3 font-display text-2xl font-bold text-[#0F172A]">
                    Portal Internal Staf &amp; Owner
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Usaha Bakpia Tradisional Bulek Magelang · Dusun Karanggawang
                </p>
            </div>

            @if(session('success'))
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Login Card --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <form method="POST" action="{{ route('staff.login.post') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="staff-email" class="block text-xs font-semibold text-slate-700">Email Staf / Owner</label>
                        <input
                            id="staff-email"
                            name="email"
                            type="email"
                            required
                            x-model="email"
                            placeholder="admin@bakpiabulek.id"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#8B4513] focus:outline-none"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="staff-password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                        <input
                            id="staff-password"
                            name="password"
                            type="password"
                            required
                            x-model="password"
                            placeholder="Masukkan kata sandi"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#8B4513] focus:outline-none"
                        >
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-slate-600">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#8B4513] focus:ring-[#8B4513]">
                            <span>Ingat sesi masuk</span>
                        </label>
                        <span class="text-slate-400">RBAC: Admin &amp; Owner</span>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#1C2434] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-800"
                    >
                        Masuk ke Panel Internal &rarr;
                    </button>
                </form>

                @if(app()->environment(['local', 'testing']))
                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Akun Demo Pengujian Lokal (APP_ENV=local)
                        </p>
                        <div class="mt-3 space-y-2.5">
                            @foreach([
                                ['email' => 'admin@bakpiabulek.id', 'title' => 'Admin / Kasir — Rina Kusuma', 'desc' => 'Panel Admin · POS, Pesanan, Stok, Leads & Keluhan'],
                                ['email' => 'owner@bakpiabulek.id', 'title' => 'Owner (Bulek) — Ibu Hartini', 'desc' => 'Executive Dashboard · Omzet, Grafik & Ekspor'],
                            ] as $demo)
                                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                                    <p class="text-xs font-semibold text-slate-800">{{ $demo['title'] }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $demo['desc'] }}</p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="fillStaff('{{ $demo['email'] }}')"
                                            class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:border-slate-400"
                                        >
                                            Isi Form
                                        </button>
                                        <form method="POST" action="{{ route('staff.demo.login') }}">
                                            @csrf
                                            <input type="hidden" name="demo_email" value="{{ $demo['email'] }}">
                                            <button
                                                type="submit"
                                                class="rounded-lg bg-[#8B4513] px-3 py-1 text-[11px] font-semibold text-white hover:bg-[#70360E]"
                                            >
                                                Masuk Langsung &rarr;
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="text-center text-xs text-slate-500">
                <a href="{{ route('home') }}" class="font-medium text-slate-600 hover:text-[#8B4513]">
                    &larr; Kembali ke Website Storefront Pelanggan
                </a>
            </div>
        </div>
    </div>
</body>
</html>
