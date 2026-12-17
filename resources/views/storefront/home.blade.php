@extends('layouts.public')

@section('title', 'Bakpia Tradisional Bulek Magelang — e-CRM & Katalog Digital')

@section('content')
    <div class="space-y-16 pb-16">
        {{-- 1. Split Hero Banner (Strategi: Acquiring) --}}
        <section class="mx-auto max-w-6xl px-4 pt-6 sm:px-6 lg:px-8">
            <div class="grid items-stretch gap-8 lg:grid-cols-12">
                <div class="flex flex-col justify-center lg:col-span-6 lg:py-4">
                    <p class="text-xs font-semibold tracking-wide text-[#8B4513]">
                        Dusun Karanggawang, Magelang · Tradisi Sejak 2018
                    </p>
                    <h1 class="mt-3 font-display text-4xl font-semibold leading-[1.12] tracking-tight text-[#2C1E16] sm:text-5xl">
                        Bakpia Hangat Magelang, Lembut di Setiap Gigitan.
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-[#5C4638]">
                        Dipanggang segar setiap hari dengan resep rumahan Bulek. Pilih varian unggulan
                        <span class="font-semibold text-[#2E7D32]">Kacang Hijau</span> dan
                        <span class="font-semibold text-[#6A1B9A]">Ubi Ungu</span> isi 20 pcs per
                        boks—siap untuk oleh-oleh maupun pesanan grosir hajatan.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('catalog.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#8B4513] px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#70360E] whitespace-nowrap"
                        >
                            Lihat Katalog &amp; Pre-Order
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @if(auth()->check() && auth()->user()->role === 'pelanggan')
                            <a
                                href="{{ route('member.dashboard') }}"
                                class="inline-flex items-center gap-2 rounded-xl border border-[#D8C5B2] bg-white px-5 py-3.5 text-sm font-semibold text-[#5C2D0C] transition-colors hover:bg-[#F7EFE5] whitespace-nowrap"
                            >
                                Portal Member ({{ number_format(auth()->user()->points, 0, ',', '.') }} Poin)
                            </a>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 rounded-xl border border-[#D8C5B2] bg-white px-5 py-3.5 text-sm font-semibold text-[#5C2D0C] transition-colors hover:bg-[#F7EFE5] whitespace-nowrap"
                            >
                                <svg class="h-4 w-4 text-[#8B4513]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v10H4V12M2 7h20v5H2V7zm10 15V7m0 0H7.5a2.5 2.5 0 010-5C11 2 12 7 12 7zm0 0h4.5a2.5 2.5 0 000-5C13 2 12 7 12 7z"/>
                                </svg>
                                Daftar Member (+20 Poin)
                            </a>
                        @endif
                    </div>

                    {{-- Clean unboxed proof row --}}
                    <div class="mt-8 grid grid-cols-3 gap-4 border-t border-[#E6D7C7] pt-5">
                        <div>
                            <p class="font-mono text-xl font-semibold tabular-nums text-[#2C1E16]">20 pcs</p>
                            <p class="mt-0.5 text-xs text-[#6B574A]">Isi padat per boks</p>
                        </div>
                        <div>
                            <p class="font-mono text-xl font-semibold tabular-nums text-[#8B4513]">+20 Poin</p>
                            <p class="mt-0.5 text-xs text-[#6B574A]">Bonus member baru</p>
                        </div>
                        <div>
                            <p class="font-mono text-xl font-semibold tabular-nums text-[#2E7D32]">{{ $totalStock }} boks</p>
                            <p class="mt-0.5 text-xs text-[#6B574A]">Stok segar hari ini</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative h-full min-h-[320px] overflow-hidden rounded-2xl border border-[#E6D7C7] bg-white shadow-sm">
                        <img
                            src="{{ asset('images/products/hero_bakpia_magelang_1797351194363.jpg') }}"
                            alt="Bakpia Tradisional Bulek Magelang hangat keluar dari oven"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-x-4 bottom-4 rounded-xl border border-white/25 bg-[#2C1810]/85 p-3.5 text-white backdrop-blur-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-[#F5E6D3]">Status Oven Hari Ini · Fresh From Oven</span>
                                <span class="font-mono text-[11px] text-amber-300">★ {{ number_format($avgRating, 1) }} / 5.0</span>
                            </div>
                            <p class="mt-1 text-[11px] text-[#E6D5C3]">
                                Kloter panggang pagi 07.30 WIB &amp; sore 14.30 WIB · Dusun Karanggawang, Magelang
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Highlight Produk Utama & Paket --}}
        <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E6D7C7] pb-4">
                <div>
                    <p class="text-xs font-medium text-[#8B4513]">Pilihan Favorit Dapur Bulek</p>
                    <h2 class="mt-1 font-display text-2xl font-semibold text-[#2C1E16] sm:text-3xl">
                        Varian Kacang Hijau, Ubi Ungu &amp; Paket Oleh-Oleh
                    </h2>
                </div>
                <a
                    href="{{ route('catalog.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#8B4513] hover:text-[#5C2D0C] whitespace-nowrap"
                >
                    Semua Produk
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach($featuredProducts as $product)
                    @php
                        $accentColor = match ($product->variant) {
                            'kacang_hijau' => 'text-[#2E7D32]',
                            'ubi_ungu' => 'text-[#6A1B9A]',
                            default => 'text-[#8B4513]',
                        };
                        $variantLabel = match ($product->variant) {
                            'kacang_hijau' => 'Kacang Hijau',
                            'ubi_ungu' => 'Ubi Ungu',
                            default => 'Paket Hajatan',
                        };
                    @endphp
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-[#E6D7C7] bg-white transition-transform duration-200 hover:-translate-y-0.5">
                        <a href="{{ route('products.show', $product->slug) }}" class="block overflow-hidden">
                            <img
                                src="{{ asset($product->image) }}"
                                alt="{{ $product->name }}"
                                class="h-52 w-full object-cover transition-transform duration-300 group-hover:scale-105"
                            >
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2 text-xs text-[#6B574A]">
                                <span class="font-semibold {{ $accentColor }}">{{ $variantLabel }}</span>
                                <span aria-hidden="true">·</span>
                                <span>Isi {{ $product->pieces_per_box }} pcs</span>
                                <span aria-hidden="true">·</span>
                                <span class="tabular-nums">Stok {{ $product->stock_daily }}</span>
                            </div>
                            <h3 class="mt-2 font-display text-lg font-semibold text-[#2C1E16]">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[#8B4513]">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-[#5C4638]">
                                {{ $product->description }}
                            </p>
                            <div class="mt-auto flex items-center justify-between gap-3 pt-5">
                                <div>
                                    <p class="font-mono text-lg font-bold tabular-nums text-[#8B4513]">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                    <p class="text-[11px] text-[#7A6252]">per boks / paket</p>
                                </div>
                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button
                                        type="submit"
                                        @disabled($product->stock_daily <= 0)
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                                        </svg>
                                        {{ $product->stock_daily > 0 ? 'Tambah' : 'Habis' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- 3. Program Loyalitas & Promo Aktif --}}
        <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-[#E6D7C7] bg-[#F7EFE5] p-6 sm:p-10">
                <div class="grid gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <p class="text-xs font-semibold text-[#8B4513]">
                            Program Loyalitas Pelanggan · Silver, Gold &amp; Platinum
                        </p>
                        <h2 class="mt-2 font-display text-2xl font-semibold text-[#2C1E16] sm:text-3xl">
                            Daftar Member Gratis, Langsung Dapat +20 Poin Pertama
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-[#5C4638]">
                            Setiap belanja kelipatan Rp10.000 berhadiah +10 poin loyalitas, ditambah +5 poin
                            saat Anda menulis ulasan. Poin berlaku 6 bulan dan dapat ditukar voucher potongan
                            Rp5.000 (100 poin) atau Gratis 1 Boks Bakpia (250 poin).
                        </p>
                        <div class="mt-6 grid gap-4 sm:grid-cols-3">
                            <div class="border-t border-[#D8C5B2] pt-3">
                                <p class="text-xs font-semibold text-[#6B574A]">Silver</p>
                                <p class="mt-1 font-mono text-sm font-semibold tabular-nums text-[#2C1E16]">0 – 299 poin</p>
                                <p class="mt-0.5 text-xs text-[#6B574A]">Otomatis +20 poin daftar</p>
                            </div>
                            <div class="border-t border-[#D8C5B2] pt-3">
                                <p class="text-xs font-semibold text-[#8B4513]">Gold</p>
                                <p class="mt-1 font-mono text-sm font-semibold tabular-nums text-[#2C1E16]">300 – 799 poin</p>
                                <p class="mt-0.5 text-xs text-[#6B574A]">Atau &ge; 5 transaksi selesai</p>
                            </div>
                            <div class="border-t border-[#D8C5B2] pt-3">
                                <p class="text-xs font-semibold text-[#6A1B9A]">Platinum</p>
                                <p class="mt-1 font-mono text-sm font-semibold tabular-nums text-[#2C1E16]">&ge; 800 poin</p>
                                <p class="mt-0.5 text-xs text-[#6B574A]">Diskon 10% hajatan &gt;10 boks</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-4 border-t border-[#DECBB8] pt-6 lg:col-span-5 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
                        <div>
                            <p class="text-xs font-semibold text-[#5C4638]">Promo &amp; Bundling Berjalan</p>
                            <div class="mt-3 space-y-3">
                                <div class="rounded-xl border border-[#E6D7C7] bg-white p-3.5">
                                    <p class="text-xs font-semibold text-[#2E7D32]">
                                        Cross-Selling Otomatis di Keranjang
                                    </p>
                                    <p class="mt-1 text-xs leading-relaxed text-[#5C4638]">
                                        Beli minimal 3 boks Kacang Hijau, dapatkan potongan
                                        <span class="font-semibold text-[#2C1E16]">Rp3.000</span> saat menambah 1
                                        boks Ubi Ungu.
                                    </p>
                                </div>
                                @foreach($activePromos as $promo)
                                    <div class="rounded-xl border border-[#E6D7C7] bg-white p-3.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-mono text-xs font-bold text-[#8B4513]">{{ $promo->code }}</span>
                                            @if($promo->valid_until)
                                                <span class="text-[11px] text-[#7A6252]">
                                                    s.d. {{ $promo->valid_until->translatedFormat('d M Y') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="mt-1 text-xs font-medium text-[#2C1E16]">{{ $promo->title }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <a
                            href="{{ auth()->check() ? route('member.dashboard') : route('register') }}"
                            class="block w-full rounded-xl bg-[#8B4513] px-5 py-3 text-center text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                        >
                            Klaim Bonus +20 Poin Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. Testimoni Terverifikasi + Lokasi & Form Lead Capture --}}
        <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <p class="text-xs font-semibold text-[#8B4513]">Ulasan Pembeli Terverifikasi</p>
                <h2 class="mt-1 font-display text-2xl font-semibold text-[#2C1E16] sm:text-3xl">
                    Dipercaya Keluarga, Wisatawan &amp; Panitia Hajatan Magelang
                </h2>
                <a href="{{ route('testimonials.public') }}" class="mt-2 inline-flex text-sm font-semibold text-[#8B4513] hover:underline">Lihat semua ulasan pelanggan &rarr;</a>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach($testimonials as $item)
                        @php
                            $segLabel = match ($item->user?->segment) {
                                'grosir_hajatan' => 'Grosir / Hajatan',
                                'wisatawan' => 'Wisatawan / Oleh-Oleh',
                                default => 'Retail Lokal',
                            };
                        @endphp
                        <blockquote class="flex flex-col justify-between rounded-2xl border border-[#E6D7C7] bg-white p-5">
                            <div>
                                <div class="flex items-center gap-0.5 text-[#C87D20]" aria-label="Rating {{ $item->rating }} dari 5 bintang">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="h-4 w-4 {{ $i <= $item->rating ? 'fill-current' : 'text-[#E0D2C2]' }}" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="mt-3 text-sm leading-relaxed text-[#3E2C22]">
                                    &ldquo;{{ $item->comment }}&rdquo;
                                </p>
                            </div>
                            <footer class="mt-4 border-t border-[#F0E4D7] pt-3 text-xs text-[#6B574A]">
                                <span class="font-semibold text-[#2C1E16]">{{ $item->user?->name ?? 'Pelanggan Setia' }}</span>
                                <span aria-hidden="true"> · </span>
                                <span>{{ $segLabel }}</span>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>

            {{-- Lokasi & Lead Capture Form --}}
            <div class="grid gap-8 lg:grid-cols-12" id="form-penawaran">
                <div class="flex flex-col justify-between rounded-2xl border border-[#E6D7C7] bg-white p-6 sm:p-8 lg:col-span-6">
                    <div>
                        <p class="text-xs font-semibold text-[#8B4513]">Kunjungi Dapur &amp; Toko Kami</p>
                        <h2 class="mt-1 font-display text-2xl font-semibold text-[#2C1E16]">
                            Dusun Karanggawang, Magelang
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#5C4638]">
                            Akses mudah ±10 menit dari kawasan wisata Candi Mendut &amp; Candi Borobudur.
                            Tersedia parkir luas untuk rombongan bus kecil maupun mobil keluarga.
                        </p>

                        <dl class="mt-6 space-y-3 text-sm text-[#3E2C22]">
                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#8B4513]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <div>
                                    <dt class="font-semibold">Alamat Lengkap</dt>
                                    <dd class="text-[#5C4638]">
                                        Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484
                                    </dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#8B4513]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                                </svg>
                                <div>
                                    <dt class="font-semibold">Jam Operasional &amp; Kloter Panggang</dt>
                                    <dd class="text-[#5C4638]">
                                        Setiap Hari, 07.30 – 20.00 WIB (Kloter hangat: 07.30 &amp; 14.30 WIB)
                                    </dd>
                                </div>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3 border-t border-[#F0E4D7] pt-5">
                        <a
                            href="https://wa.me/6281126508800?text=Halo%20Admin%20Bakpia%20Bulek%20Magelang%2C%20saya%20ingin%20tanya%20katalog%20dan%20stok%20hari%20ini."
                            target="_blank"
                            rel="noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#2E7D32] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#236327] whitespace-nowrap"
                        >
                            Chat WhatsApp Admin
                        </a>
                        <a
                            href="{{ route('catalog.index') }}#lokasi-outlet"
                            class="inline-flex items-center gap-2 rounded-xl border border-[#D8C5B2] px-4 py-2.5 text-xs font-semibold text-[#5C2D0C] transition-colors hover:bg-[#FDF8F2] whitespace-nowrap"
                        >
                            Cek Stok &amp; Peta Katalog
                        </a>
                    </div>
                </div>

                {{-- Form Lead Capture: Minta Info / Pesan Hajatan --}}
                <div class="rounded-2xl border border-[#E6D7C7] bg-white p-6 sm:p-8 lg:col-span-6">
                    <p class="text-xs font-semibold text-[#8B4513]">Penawaran Grosir &amp; Oleh-Oleh</p>
                    <h2 class="mt-1 font-display text-2xl font-semibold text-[#2C1E16]">
                        Minta Info / Pesan Hajatan
                    </h2>
                    <p class="mt-1.5 text-sm text-[#5C4638]">
                        Tinggalkan kontak Anda untuk info diskon paket hajatan, pengajian, atau reservasi
                        rombongan wisata. Data tersimpan otomatis untuk tindak lanjut tim kami.
                    </p>

                    @if(session('lead_success'))
                        <div role="status" class="mt-4 rounded-xl border border-[#2E7D32]/30 bg-[#2E7D32]/10 p-3.5 text-xs font-medium text-[#1B5E20]">
                            {{ session('lead_success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('leads.store') }}" class="mt-5 space-y-3.5">
                        @csrf
                        <div class="grid gap-3.5 sm:grid-cols-2">
                            <div>
                                <label for="lead-name" class="block text-xs font-semibold text-[#3E2C22]">Nama Lengkap</label>
                                <input
                                    id="lead-name"
                                    name="name"
                                    type="text"
                                    required
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Ibu Wati"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-[#FDF8F2]/60 px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:bg-white focus:outline-none"
                                >
                                @error('name') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="lead-phone" class="block text-xs font-semibold text-[#3E2C22]">Nomor WhatsApp</label>
                                <input
                                    id="lead-phone"
                                    name="phone"
                                    type="tel"
                                    required
                                    value="{{ old('phone') }}"
                                    placeholder="0812xxxxxxxx"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-[#FDF8F2]/60 px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:bg-white focus:outline-none"
                                >
                                @error('phone') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-3.5 sm:grid-cols-2">
                            <div>
                                <label for="lead-email" class="block text-xs font-semibold text-[#3E2C22]">Email (Opsional)</label>
                                <input
                                    id="lead-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-[#FDF8F2]/60 px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:bg-white focus:outline-none"
                                >
                                @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="lead-segment" class="block text-xs font-semibold text-[#3E2C22]">Kebutuhan Pesanan</label>
                                <select
                                    id="lead-segment"
                                    name="segment"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-[#FDF8F2]/60 px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:bg-white focus:outline-none"
                                >
                                    <option value="grosir_hajatan" @selected(old('segment') === 'grosir_hajatan')>Grosir / Hajatan (&gt;10 boks)</option>
                                    <option value="wisatawan" @selected(old('segment') === 'wisatawan')>Wisatawan / Oleh-Oleh</option>
                                    <option value="retail_lokal" @selected(old('segment') === 'retail_lokal')>Konsumsi Keluarga / Lokal</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-3.5 sm:grid-cols-2">
                            <div>
                                <label for="lead-city" class="block text-xs font-semibold text-[#3E2C22]">Asal Kota</label>
                                <input
                                    id="lead-city"
                                    name="city"
                                    type="text"
                                    value="{{ old('city', 'Magelang') }}"
                                    placeholder="Magelang / Yogyakarta / Semarang"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-[#FDF8F2]/60 px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:bg-white focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="lead-notes" class="block text-xs font-semibold text-[#3E2C22]">Catatan Rencana Pesanan</label>
                                <input
                                    id="lead-notes"
                                    name="interest_notes"
                                    type="text"
                                    value="{{ old('interest_notes') }}"
                                    placeholder="Contoh: 25 boks untuk acara tanggal 22"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-[#FDF8F2]/60 px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:bg-white focus:outline-none"
                                >
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-[#8B4513] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                        >
                            Kirim Permintaan Penawaran
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
