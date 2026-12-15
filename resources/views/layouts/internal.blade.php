<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Internal — Bakpia Tradisional Bulek Magelang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important;}</style>
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false }" class="bg-tailadmin-canvas text-tailadmin-ink antialiased">
    <div class="flex min-h-screen">
        {{-- Overlay Mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
        ></div>

        {{-- Sidebar Gelap Internal (Gaya TailAdmin Tanpa Atributsi) --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="no-print fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col bg-tailadmin-sidebar text-slate-200 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-700/70 px-5">
                <a href="{{ auth()->user()?->role === 'owner' ? route('owner.dashboard') : route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-primary font-display text-base font-bold text-white">
                        BB
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-bold text-white">Bakpia Bulek</span>
                        <span class="block text-[11px] text-slate-400">
                            {{ auth()->user()?->role === 'owner' ? 'Executive Owner' : 'Panel Admin & POS' }}
                        </span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1 text-slate-400 hover:text-white lg:hidden" aria-label="Tutup sidebar">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-5 px-4 py-5 text-sm">
                @if(auth()->check() && auth()->user()->role === 'owner')
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Executive Owner</p>
                        <div class="space-y-1">
                            <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('owner.dashboard') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Ringkasan Bisnis</span>
                            </a>
                            <a href="{{ route('owner.export.pdf') }}" target="_blank" rel="noreferrer" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 transition-colors hover:bg-slate-800 hover:text-white">
                                <span>Laporan PDF / Cetak</span>
                            </a>
                            <a href="{{ route('owner.export.csv') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 transition-colors hover:bg-slate-800 hover:text-white">
                                <span>Unduh Laporan CSV</span>
                            </a>
                        </div>
                    </div>
                @endif

                @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'owner'], true))
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional Toko</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Dashboard &amp; POS</span>
                            </a>
                            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Pesanan Pre-Order</span>
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Produk &amp; Stok Harian</span>
                            </a>
                        </div>
                    </div>
                    <div>
                        <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">CRM &amp; Layanan</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Pelanggan &amp; Leads</span>
                            </a>
                            <a href="{{ route('admin.promos.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.promos.*') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Promo &amp; Kampanye</span>
                            </a>
                            <a href="{{ route('admin.complaints.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.complaints.*') ? 'bg-brand-primary text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span>Tiket Keluhan &amp; Ulasan</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            <div class="border-t border-slate-700/70 p-4 space-y-2">
                <a href="{{ route('home') }}" target="_blank" rel="noreferrer" class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-slate-600 px-3 py-2 text-xs font-semibold text-slate-200 transition-colors hover:bg-slate-800">
                    <span>Lihat Website Publik</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex flex-1 flex-col overflow-x-hidden">
            {{-- Topbar --}}
            <header class="no-print sticky top-0 z-20 flex h-16 items-center justify-between border-b border-tailadmin-stroke bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka sidebar">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base font-semibold text-slate-800 sm:text-lg">@yield('page_title', 'Dashboard Operasional')</h1>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <div class="text-right leading-tight">
                            <p class="text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] uppercase tracking-wide text-slate-500">{{ auth()->user()->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('staff.logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-100">
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="no-print border-t border-tailadmin-stroke bg-white px-6 py-3 text-xs text-slate-500">
                Sistem e-CRM Internal — Usaha Bakpia Tradisional Bulek Magelang
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
