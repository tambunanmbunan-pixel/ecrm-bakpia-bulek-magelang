<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bakpia Tradisional Bulek Magelang — e-CRM & Katalog Digital')</title>
    <meta name="description" content="@yield('description', 'Oleh-oleh khas Dusun Karanggawang, Magelang sejak 2018. Pesan online, kumpulkan poin loyalitas, dan nikmati penawaran khusus member.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important;}</style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#FDF8F2] text-[#2C1E16] antialiased selection:bg-[#8B4513]/20 selection:text-[#5C2D0C]">
    @php
        $customer = auth()->check() && auth()->user()->role === 'pelanggan' ? auth()->user() : null;
        $initials = 'U';
        if ($customer) {
            $cleanName = trim(preg_replace('/\(.*?\)/', '', $customer->name));
            $parts = preg_split('/\s+/', $cleanName);
            $initials = count($parts) >= 2
                ? strtoupper(substr($parts[0], 0, 1).substr($parts[1], 0, 1))
                : strtoupper(substr($parts[0] ?? 'U', 0, 2));
        }
    @endphp

    {{-- Sticky Public Storefront Navbar (100% Bebas Menu Internal) --}}
    <header x-data="{ mobileOpen: false, accountOpen: false }" class="no-print sticky top-0 z-40 border-b border-[#E6D7C7] bg-[#FDF8F2]/95 backdrop-blur-sm">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
            {{-- Brand Wordmark --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#8B4513] font-display text-base font-bold text-white shadow-sm">
                    BB
                </span>
                <span class="font-display text-lg font-bold tracking-tight text-[#8B4513] whitespace-nowrap">
                    Bakpia Bulek
                </span>
            </a>

            {{-- Primary Nav Links (Publik) --}}
            <nav class="hidden items-center gap-6 text-sm font-medium text-[#5C4638] md:flex" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="whitespace-nowrap transition-colors hover:text-[#8B4513] {{ request()->routeIs('home') ? 'font-semibold text-[#8B4513]' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('catalog.index') }}" class="whitespace-nowrap transition-colors hover:text-[#8B4513] {{ request()->routeIs('catalog.*', 'products.*') ? 'font-semibold text-[#8B4513]' : '' }}">
                    Katalog &amp; Lokasi
                </a>
                <a href="{{ route('testimonials.public') }}" class="whitespace-nowrap transition-colors hover:text-[#8B4513] {{ request()->routeIs('testimonials.public') ? 'font-semibold text-[#8B4513]' : '' }}">Ulasan</a>
                @if($customer)
                    <a href="{{ route('member.dashboard') }}" class="whitespace-nowrap transition-colors hover:text-[#8B4513] {{ request()->routeIs('member.*') ? 'font-semibold text-[#8B4513]' : '' }}">
                        Portal Member
                    </a>
                @endif
            </nav>

            {{-- Right Actions: Keranjang + Masuk/Daftar atau Dropdown Pelanggan --}}
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#70360E] whitespace-nowrap shrink-0">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                    <span>Keranjang{{ ($cartCount ?? 0) > 0 ? " ({$cartCount})" : '' }}</span>
                </a>

                @if($customer)
                    <div class="relative" @click.away="accountOpen = false">
                        <button
                            type="button"
                            @click="accountOpen = !accountOpen"
                            aria-label="Menu akun {{ $customer->name }}"
                            :aria-expanded="accountOpen"
                            title="{{ $customer->name }}"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-[#8B4513] bg-[#F5E6D6] text-xs font-bold text-[#8B4513] transition-colors hover:bg-[#ECD6BE] shrink-0"
                        >
                            {{ $initials }}
                        </button>

                        <div
                            x-show="accountOpen"
                            x-cloak
                            x-transition
                            role="menu"
                            class="absolute right-0 mt-2 w-60 rounded-xl border border-[#E6D7C7] bg-white p-2 shadow-lg"
                        >
                            <div class="border-b border-[#F0E4D7] px-3 py-2">
                                <p class="truncate text-xs font-semibold text-[#2C1E16]">{{ $customer->name }}</p>
                                <p class="mt-0.5 text-[11px] text-[#6B574A]">
                                    {{ ucfirst($customer->level_member) }} Member · {{ number_format($customer->points, 0, ',', '.') }} poin
                                </p>
                            </div>

                            <div class="mt-1 space-y-0.5">
                                <a href="{{ route('member.dashboard', ['tab' => 'profil']) }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">
                                    Profil Saya
                                </a>
                                <a href="{{ route('member.points') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">
                                    Poin Saya ({{ number_format($customer->points, 0, ',', '.') }})
                                </a>
                                <a href="{{ route('member.dashboard') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">
                                    Riwayat Pesanan
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-xs font-semibold text-red-700 hover:bg-red-50">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="hidden items-center gap-2 sm:flex">
                        <a href="{{ route('login') }}" class="rounded-xl border border-[#D8C5B2] bg-white px-3.5 py-2 text-xs font-semibold text-[#5C2D0C] transition-colors hover:bg-[#F7EFE5]">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="rounded-xl border border-[#8B4513] bg-[#F5E6D3] px-3.5 py-2 text-xs font-semibold text-[#8B4513] transition-colors hover:bg-[#8B4513] hover:text-white">
                            Daftar (+20 Poin)
                        </a>
                    </div>
                @endif

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="rounded-lg p-2 text-[#5C2D0C] hover:bg-[#F3E8DC] md:hidden"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer Nav --}}
        <nav x-show="mobileOpen" x-cloak class="border-t border-[#E6D7C7] bg-white px-4 py-3 md:hidden" aria-label="Navigasi seluler">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('home') ? 'bg-[#FDF8F2] font-semibold text-[#8B4513]' : 'text-[#3E2C22] hover:bg-[#FDF8F2]' }}">
                    Beranda
                </a>
                <a href="{{ route('catalog.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('catalog.*', 'products.*') ? 'bg-[#FDF8F2] font-semibold text-[#8B4513]' : 'text-[#3E2C22] hover:bg-[#FDF8F2]' }}">
                    Katalog &amp; Lokasi
                </a>
                <a href="{{ route('testimonials.public') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">Ulasan Pelanggan</a>
                <a href="{{ route('cart.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('cart.*') ? 'bg-[#FDF8F2] font-semibold text-[#8B4513]' : 'text-[#3E2C22] hover:bg-[#FDF8F2]' }}">
                    Keranjang ({{ $cartCount ?? 0 }})
                </a>
                @if($customer)
                    <a href="{{ route('member.dashboard') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">
                        Riwayat Pesanan &amp; Profil
                    </a>
                    <a href="{{ route('member.points') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">
                        Poin Saya ({{ $customer->points }} Poin)
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-red-700 hover:bg-red-50">
                            Keluar ({{ $customer->name }})
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-[#3E2C22] hover:bg-[#FDF8F2]">
                        Masuk Pelanggan
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#8B4513] px-3 py-2.5 text-center text-sm font-semibold text-white">
                        Daftar Member (+20 Poin)
                    </a>
                @endif
            </div>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" class="no-print mx-auto mt-4 max-w-6xl px-4 sm:px-6 lg:px-8">
                <div role="status" class="flex items-center justify-between gap-3 rounded-xl border border-[#2E7D32]/30 bg-[#2E7D32]/10 px-4 py-3 text-sm font-medium text-[#1B5E20]">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="show = false" class="text-[#1B5E20]/70 hover:text-[#1B5E20]" aria-label="Tutup pesan">&times;</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" class="no-print mx-auto mt-4 max-w-6xl px-4 sm:px-6 lg:px-8">
                <div role="alert" class="flex items-center justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="show = false" class="text-red-700/70 hover:text-red-800" aria-label="Tutup pesan">&times;</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Editorial Storefront Footer --}}
    <footer class="no-print border-t border-[#E6D7C7] bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-xs text-[#6B574A] sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <p class="font-display text-base font-semibold text-[#2C1E16]">
                    Usaha Bakpia Tradisional Bulek Magelang
                </p>
                <p class="mt-2 leading-relaxed">
                    Oleh-oleh bakpia panggang hangat khas Magelang sejak 2018. Varian unggulan Kacang Hijau kupas lembut dan Ubi Ungu lokal pilihan isi 20 pcs per boks.
                </p>
            </div>
            <div>
                <p class="font-semibold text-[#2C1E16]">Rumah Produksi &amp; Toko</p>
                <p class="mt-2 leading-relaxed">
                    Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484 (±10 menit dari Candi Mendut &amp; Borobudur).
                </p>
                <p class="mt-2 font-semibold text-[#8B4513]">Buka Setiap Hari: 07.30 – 20.00 WIB</p>
                <p class="mt-1">WhatsApp Admin: <a href="https://wa.me/6281126508800" target="_blank" rel="noreferrer" class="font-mono font-semibold text-[#2E7D32] hover:underline">0811-2650-8800</a></p>
            </div>
            <div>
                <p class="font-semibold text-[#2C1E16]">Program Loyalitas Pelanggan</p>
                <ul class="mt-2 space-y-1">
                    <li>• Daftar akun baru otomatis <strong class="text-[#2C1E16]">+20 Poin</strong></li>
                    <li>• Belanja kelipatan Rp10.000 = <strong class="text-[#2C1E16]">+10 Poin</strong></li>
                    <li>• Ulasan pesanan selesai = <strong class="text-[#2C1E16]">+5 Poin</strong></li>
                    <li>• Tukar 100 Poin (Rp5.000) / 250 Poin (Gratis 1 Boks)</li>
                </ul>
            </div>
        </div>
        <div class="mx-auto flex max-w-6xl flex-col gap-3 border-t border-[#F0E4D7] px-4 py-5 text-xs text-[#7A6252] sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <span>&copy; {{ date('Y') }} Usaha Bakpia Tradisional Bulek Magelang. Seluruh hak cipta dilindungi.</span>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('catalog.index') }}" class="hover:text-[#8B4513]">Katalog &amp; Lokasi</a>
                <a href="{{ route('testimonials.public') }}" class="hover:text-[#8B4513]">Ulasan Pelanggan</a>
                <a href="{{ route('cart.index') }}" class="hover:text-[#8B4513]">Keranjang Pre-Order</a>
                <a href="{{ route('login') }}" class="hover:text-[#8B4513]">Portal Member</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
