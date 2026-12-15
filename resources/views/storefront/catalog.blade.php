@extends('layouts.public')

@section('title', 'Katalog Produk & Lokasi — Bakpia Tradisional Bulek Magelang')

@section('content')
    <div class="mx-auto max-w-6xl space-y-10 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Header & Search Controls --}}
        <div class="flex flex-col gap-5 border-b border-[#E6D7C7] pb-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs font-semibold text-[#8B4513]">
                    Katalog Digital &amp; Stok Harian · Total {{ $totalStock }} Boks Tersedia Hari Ini
                </p>
                <h1 class="mt-1 font-display text-3xl font-semibold text-[#2C1E16]">
                    Bakpia Tradisional Bulek Magelang
                </h1>
                <p class="mt-1.5 text-sm text-[#5C4638]">
                    Stok boks diperbarui langsung dari dapur Dusun Karanggawang. Pesan minimal 3 boks Kacang
                    Hijau untuk penawaran Cross-Selling Ubi Ungu hemat Rp3.000.
                </p>
            </div>

            <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap items-center gap-2">
                @if($variant !== 'all')
                    <input type="hidden" name="varian" value="{{ $variant }}">
                @endif
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7A6252]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input
                        type="search"
                        name="cari"
                        value="{{ $search }}"
                        placeholder="Cari varian bakpia..."
                        aria-label="Cari varian bakpia"
                        class="w-56 rounded-lg border border-[#D8C5B2] bg-white py-2 pl-9 pr-3 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                    >
                </div>
                <button type="submit" class="rounded-lg bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white hover:bg-[#70360E]">
                    Cari
                </button>
                @if($search !== '' || $variant !== 'all')
                    <a href="{{ route('catalog.index') }}" class="rounded-lg border border-[#D8C5B2] bg-white px-3 py-2 text-xs font-semibold text-[#5C4638] hover:bg-[#FDF8F2]">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Segmented Variant Filter --}}
        <div class="flex flex-wrap items-center gap-1.5 rounded-xl bg-[#F3E8DC] p-1.5 sm:inline-flex" role="group" aria-label="Filter varian bakpia">
            @php
                $tabs = [
                    'all' => 'Semua Varian ('.$allActiveProducts->count().')',
                    'kacang_hijau' => 'Kacang Hijau',
                    'ubi_ungu' => 'Ubi Ungu',
                    'bundling' => 'Paket Oleh-Oleh & Hajatan',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <a
                    href="{{ route('catalog.index', array_filter(['varian' => $key === 'all' ? null : $key, 'cari' => $search ?: null])) }}"
                    class="rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors whitespace-nowrap {{ $variant === $key ? 'bg-white text-[#8B4513] shadow-sm' : 'text-[#5C4638] hover:text-[#2C1E16]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Product Grid --}}
        @if($products->isEmpty())
            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-12 text-center">
                <p class="font-display text-lg font-semibold text-[#2C1E16]">Varian tidak ditemukan</p>
                <p class="mt-1 text-sm text-[#5C4638]">
                    Coba ubah kata kunci pencarian atau pilih filter &ldquo;Semua Varian&rdquo;.
                </p>
                <a href="{{ route('catalog.index') }}" class="mt-4 inline-block rounded-lg bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white">
                    Tampilkan Semua Produk
                </a>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($products as $product)
                    @php
                        $variantTextColor = match ($product->variant) {
                            'kacang_hijau' => 'text-[#2E7D32]',
                            'ubi_ungu' => 'text-[#6A1B9A]',
                            default => 'text-[#8B4513]',
                        };
                        $variantLabel = match ($product->variant) {
                            'kacang_hijau' => 'Bakpia Kacang Hijau',
                            'ubi_ungu' => 'Bakpia Ubi Ungu',
                            default => 'Paket Oleh-Oleh / Hajatan',
                        };
                        $stockLabel = $product->stock_daily <= 0
                            ? 'Stok Habis'
                            : ($product->stock_daily <= 10 ? "Menipis ({$product->stock_daily} boks)" : "Tersedia {$product->stock_daily} boks");
                        $stockTextClass = $product->stock_daily <= 0
                            ? 'text-red-700'
                            : ($product->stock_daily <= 10 ? 'text-amber-700' : 'text-[#2E7D32]');
                        $estPoints = (int) (floor($product->price / 10000) * 10);
                    @endphp
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-[#E6D7C7] bg-white transition-transform duration-200 hover:-translate-y-0.5">
                        <a href="{{ route('products.show', $product->slug) }}" class="block overflow-hidden">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-52 w-full object-cover">
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold {{ $variantTextColor }}">{{ $variantLabel }}</span>
                                <span class="font-medium tabular-nums {{ $stockTextClass }}">{{ $stockLabel }}</span>
                            </div>

                            <h2 class="mt-2 font-display text-lg font-semibold text-[#2C1E16]">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[#8B4513]">
                                    {{ $product->name }}
                                </a>
                            </h2>

                            <p class="mt-1 text-xs text-[#6B574A]">
                                Isi {{ $product->pieces_per_box }} pcs · Daya tahan {{ $product->shelf_life }}
                            </p>

                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#5C4638]">
                                {{ $product->description }}
                            </p>

                            @if($product->composition)
                                <p class="mt-2 line-clamp-1 text-[11px] text-[#7A6252]">
                                    <span class="font-semibold text-[#5C4638]">Komposisi:</span> {{ $product->composition }}
                                </p>
                            @endif

                            <div class="mt-auto border-t border-[#F0E4D7] pt-4">
                                <div class="flex items-baseline justify-between">
                                    <span class="font-mono text-lg font-bold tabular-nums text-[#8B4513]">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] font-medium text-[#7A6252]">
                                        +{{ $estPoints }} poin/boks
                                    </span>
                                </div>

                                <div class="mt-3 flex gap-2">
                                    <a
                                        href="{{ route('products.show', $product->slug) }}"
                                        class="flex-1 rounded-lg border border-[#D8C5B2] bg-white px-3 py-2 text-center text-xs font-semibold text-[#5C2D0C] transition-colors hover:bg-[#FDF8F2] whitespace-nowrap"
                                    >
                                        Detail
                                    </a>
                                    <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button
                                            type="submit"
                                            @disabled($product->stock_daily <= 0)
                                            class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-[#8B4513] px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                                        >
                                            + Keranjang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Store Location & Google Maps Embed Card --}}
        <section id="lokasi-outlet" class="rounded-2xl border border-[#E6D7C7] bg-white p-6 sm:p-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-5">
                    <p class="text-xs font-semibold text-[#8B4513]">Informasi Lokasi &amp; Pickup</p>
                    <h2 class="font-display text-2xl font-semibold text-[#2C1E16]">
                        Lokasi Outlet Bakpia Bulek Magelang
                    </h2>
                    <p class="text-sm leading-relaxed text-[#5C4638]">
                        Pesanan pre-order online dapat diambil langsung di rumah produksi Dusun Karanggawang
                        atau disepakati pengantaran kurir lokal area Magelang &amp; Borobudur melalui WhatsApp Admin.
                    </p>
                    <div class="space-y-3 text-sm text-[#3E2C22]">
                        <p class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#8B4513]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span>Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484 (±10 menit dari Candi Mendut &amp; Borobudur)</span>
                        </p>
                        <p class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#8B4513]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                            </svg>
                            <span>Buka Setiap Hari · <strong>07.30 – 20.00 WIB</strong> (Kloter hangat: 07.30 &amp; 14.30 WIB)</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2.5 pt-2">
                        <a
                            href="https://wa.me/6281126508800?text=Halo%20Admin%20Bakpia%20Bulek%2C%20saya%20ingin%20konfirmasi%20stok%20dan%20lokasi%20toko."
                            target="_blank"
                            rel="noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#2E7D32] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#236327]"
                        >
                            Chat WhatsApp Admin (0811-2650-8800)
                        </a>
                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Jl.+Joyoningrat+No.+RT+06+RW+09+Karanggawang+Jumoyo+Salam+Magelang+56484"
                            target="_blank"
                            rel="noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl border border-[#D8C5B2] px-4 py-2.5 text-xs font-semibold text-[#5C2D0C] hover:bg-[#FDF8F2]"
                        >
                            Buka di Google Maps ↗
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="h-72 w-full overflow-hidden rounded-xl border border-[#E6D7C7] bg-[#F5EFE6]">
                        <iframe
                            title="Peta Lokasi Dusun Karanggawang, Magelang — Bakpia Tradisional Bulek"
                            src="https://maps.google.com/maps?q=Jl.%20Joyoningrat%20RT%2006%20RW%2009%20Karanggawang%20Jumoyo%20Salam%20Magelang%2056484&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            class="h-full w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
