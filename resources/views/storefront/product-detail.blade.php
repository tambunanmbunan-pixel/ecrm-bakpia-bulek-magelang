@extends('layouts.public')

@section('title', $product->name . ' — Bakpia Tradisional Bulek Magelang')

@section('content')
    @php
        $variantLabel = match ($product->variant) {
            'kacang_hijau' => 'Bakpia Kacang Hijau',
            'ubi_ungu' => 'Bakpia Ubi Ungu',
            default => 'Paket Oleh-Oleh / Hajatan',
        };
        $variantBadgeClass = match ($product->variant) {
            'kacang_hijau' => 'bg-emerald-50 text-[#2E7D32] border-emerald-200',
            'ubi_ungu' => 'bg-purple-50 text-[#6A1B9A] border-purple-200',
            default => 'bg-[#F5E6D3] text-[#8B4513] border-[#E6D5C3]',
        };
    @endphp

    <div class="mx-auto max-w-6xl space-y-12 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="text-xs text-[#7A6252]" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#8B4513]">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-[#8B4513]">Katalog Produk</a>
            <span class="mx-2">/</span>
            <span class="font-semibold text-[#2C1E16]">{{ $product->name }}</span>
        </nav>

        {{-- Product Detail Card --}}
        <div
            x-data="{
                qty: 1,
                maxStock: {{ (int) $product->stock_daily }},
                price: {{ (int) $product->price }},
                get subtotal() { return this.qty * this.price; },
                get estPoints() { return Math.floor(this.subtotal / 10000) * 10; },
                formatRp(n) { return 'Rp' + n.toLocaleString('id-ID'); }
            }"
            class="overflow-hidden rounded-2xl border border-[#E6D7C7] bg-white shadow-sm"
        >
            <div class="grid lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <img
                        src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                        class="h-full min-h-[300px] w-full object-cover"
                    >
                </div>

                <div class="flex flex-col p-6 sm:p-8 lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full border px-3 py-0.5 text-xs font-semibold {{ $variantBadgeClass }}">
                            {{ $variantLabel }}
                        </span>
                        <span class="text-xs text-[#7A6252]">Isi {{ $product->pieces_per_box }} pcs / boks</span>
                    </div>

                    <h1 class="mt-2 font-display text-3xl font-semibold text-[#2C1E16]">
                        {{ $product->name }}
                    </h1>

                    <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-[#8B4513]">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                        <span class="font-sans text-xs font-normal text-[#7A6252]">/ boks</span>
                    </p>

                    <p class="mt-4 text-sm leading-relaxed text-[#5C4638]">
                        {{ $product->description }}
                    </p>

                    <dl class="mt-5 space-y-2.5 border-y border-[#EFE3D5] py-4 text-xs">
                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-[#7A6252]">Komposisi Bahan</dt>
                            <dd class="text-right text-[#2C1E16]">{{ $product->composition }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-[#7A6252]">Daya Tahan</dt>
                            <dd class="text-right text-[#2C1E16]">{{ $product->shelf_life }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-[#7A6252]">Stok Harian Tersedia</dt>
                            <dd class="font-mono font-semibold tabular-nums {{ $product->stock_daily > 0 ? 'text-[#2E7D32]' : 'text-red-700' }}">
                                {{ $product->stock_daily > 0 ? $product->stock_daily . ' boks siap' : 'Stok Habis' }}
                            </dd>
                        </div>
                    </dl>

                    {{-- Form Add to Cart --}}
                    <form method="POST" action="{{ route('cart.add') }}" class="mt-5 space-y-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="block text-xs font-semibold text-[#3E2C22]">Jumlah Boks</span>
                                <span class="text-[11px] text-[#7A6252]">Maksimal {{ $product->stock_daily }} boks sesuai stok dapur</span>
                            </div>

                            <div class="inline-flex items-center rounded-lg border border-[#D8C5B2]">
                                <button
                                    type="button"
                                    @click="qty = Math.max(1, qty - 1)"
                                    class="px-3.5 py-2 text-sm font-bold text-[#5C2D0C] hover:bg-[#FDF8F2]"
                                    aria-label="Kurangi jumlah boks"
                                >&minus;</button>
                                <input
                                    type="number"
                                    name="quantity"
                                    x-model.number="qty"
                                    min="1"
                                    max="{{ max(1, (int) $product->stock_daily) }}"
                                    class="w-16 border-x border-[#D8C5B2] py-2 text-center font-mono text-sm font-semibold tabular-nums focus:outline-none"
                                >
                                <button
                                    type="button"
                                    @click="qty = Math.min(maxStock, qty + 1)"
                                    class="px-3.5 py-2 text-sm font-bold text-[#5C2D0C] hover:bg-[#FDF8F2]"
                                    aria-label="Tambah jumlah boks"
                                >+</button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between rounded-xl bg-[#FDF8F2] px-4 py-3 text-xs">
                            <span class="text-[#5C4638]">Estimasi Subtotal &amp; Poin</span>
                            <div class="text-right font-mono">
                                <span class="font-bold text-[#2C1E16]" x-text="formatRp(subtotal)"></span>
                                <span class="ml-2 font-semibold text-[#8B4513]" x-text="'(+' + estPoints + ' poin)'"></span>
                            </div>
                        </div>

                        @if($product->variant === 'kacang_hijau')
                            <p x-show="qty >= 3" x-cloak class="rounded-xl border border-[#6A1B9A]/25 bg-[#F8F1FC] px-3.5 py-2.5 text-xs font-medium text-[#6A1B9A]">
                                Tip Cross-Selling: Pesanan &ge; 3 boks Kacang Hijau berhak atas penawaran tambah 1 boks Ubi Ungu hemat Rp3.000 di halaman Keranjang!
                            </p>
                        @endif

                        <p x-show="qty >= 15" x-cloak class="rounded-xl border border-[#8B4513]/25 bg-[#FDF5EC] px-3.5 py-2.5 text-xs font-medium text-[#8B4513]">
                            Tip Up-Selling: Pesanan &ge; 15 boks berhak atas opsi upgrade Paket Hantaran Premium 20 Boks dengan gratis stiker ucapan acara!
                        </p>

                        <div class="flex flex-wrap gap-3 pt-1">
                            <button
                                type="submit"
                                name="redirect_to"
                                value="stay"
                                @disabled($product->stock_daily <= 0)
                                class="flex-1 rounded-xl border border-[#8B4513] bg-white px-5 py-3 text-xs font-semibold text-[#8B4513] transition-colors hover:bg-[#FDF8F2] disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                            >
                                + Tambah ke Keranjang
                            </button>
                            <button
                                type="submit"
                                name="redirect_to"
                                value="cart"
                                @disabled($product->stock_daily <= 0)
                                class="flex-1 rounded-xl bg-[#8B4513] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                            >
                                Pesan Sekarang &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->isNotEmpty())
            <section>
                <h2 class="font-display text-2xl font-semibold text-[#2C1E16]">Varian Lainnya dari Dapur Bulek</h2>
                <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($relatedProducts as $rel)
                        <a href="{{ route('products.show', $rel->slug) }}" class="flex items-center gap-4 rounded-2xl border border-[#E6D7C7] bg-white p-4 transition-colors hover:border-[#8B4513]">
                            <img src="{{ asset($rel->image) }}" alt="{{ $rel->name }}" class="h-20 w-20 shrink-0 rounded-xl object-cover">
                            <div class="min-w-0">
                                <p class="truncate font-display text-base font-semibold text-[#2C1E16]">{{ $rel->name }}</p>
                                <p class="mt-0.5 text-xs text-[#6B574A]">Isi {{ $rel->pieces_per_box }} pcs · Stok {{ $rel->stock_daily }}</p>
                                <p class="mt-1 font-mono text-sm font-bold text-[#8B4513]">Rp{{ number_format($rel->price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
        <div class="rounded-xl border border-[#E6D7C7] bg-white px-5 py-4 text-sm text-[#5C4638]">
            Ingin melihat pengalaman pembeli lain? <a href="{{ route('testimonials.public') }}" class="font-semibold text-[#8B4513] hover:underline">Baca ulasan terverifikasi &rarr;</a>
        </div>
    </div>
@endsection
