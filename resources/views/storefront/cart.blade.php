@extends('layouts.public')

@section('title', 'Keranjang & Checkout Pre-Order — Bakpia Tradisional Bulek Magelang')

@section('content')
    @if($cartItems->isEmpty())
        <div class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6">
            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-10">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FDF8F2] text-[#8B4513]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </div>
                <h1 class="mt-4 font-display text-2xl font-semibold text-[#2C1E16]">
                    Keranjang Belanja Masih Kosong
                </h1>
                <p class="mt-2 text-sm text-[#5C4638]">
                    Pilih Bakpia Kacang Hijau atau Ubi Ungu segar dari katalog untuk memulai pemesanan atau
                    pre-order acara Anda.
                </p>
                <a
                    href="{{ route('catalog.index') }}"
                    class="mt-6 inline-block rounded-xl bg-[#8B4513] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                >
                    Buka Katalog Bakpia
                </a>
            </div>
        </div>
    @else
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="border-b border-[#E6D7C7] pb-5">
                <p class="text-xs font-semibold text-[#8B4513]">Keranjang &amp; Pre-Order Online</p>
                <h1 class="mt-1 font-display text-3xl font-semibold text-[#2C1E16]">
                    Konfirmasi Pesanan Bakpia Bulek
                </h1>
            </div>

            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                {{-- Left: Recommendations + Cart Items + Checkout Form --}}
                <div class="space-y-6 lg:col-span-7">
                    {{-- Automatic Cross-Selling Banner (>= 3 boks Kacang Hijau & belum ada Ubi Ungu) --}}
                    @if($recommendations['crossSellAvailable'])
                        <div class="rounded-2xl border border-[#6A1B9A]/25 bg-[#F8F1FC] p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-[#6A1B9A]">
                                        Rekomendasi Cross-Selling Khusus Pesanan Anda
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-[#2C1E16]">
                                        {{ $recommendations['crossSellMessage'] }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#5C4638]">
                                        Karena Anda memesan {{ $recommendations['kacangHijauBoxes'] }} boks Kacang Hijau, lengkapi dengan
                                        varian Ubi Ungu favorit wisatawan lebih hemat.
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('cart.cross-sell') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="shrink-0 rounded-xl bg-[#6A1B9A] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#53137A] whitespace-nowrap"
                                    >
                                        + Tambah Ubi Ungu (-Rp3.000)
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Cross-Sell Active Confirmation --}}
                    @if($calc['crossSellDiscount'] > 0)
                        <div class="flex items-center gap-2.5 rounded-xl border border-[#2E7D32]/25 bg-[#2E7D32]/10 px-4 py-3 text-xs font-medium text-[#1B5E20]">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>
                                Promo Cross-Selling aktif! Potongan Rp3.000 otomatis diterapkan untuk tambahan Bakpia Ubi Ungu Anda.
                            </span>
                        </div>
                    @endif

                    {{-- Automatic Up-Selling Hajatan Banner (>= 15 boxes) --}}
                    @if($recommendations['upSellAvailable'])
                        <div class="rounded-2xl border border-[#8B4513]/25 bg-[#FDF5EC] p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-[#8B4513]">
                                        Penawaran Up-Selling Grosir &amp; Hajatan
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-[#2C1E16]">
                                        {{ $recommendations['upSellMessage'] }}
                                    </p>
                                </div>
                                <form method="POST" action="{{ route('cart.upsell') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="shrink-0 rounded-xl px-4 py-2 text-xs font-semibold transition-colors whitespace-nowrap {{ $upsellAccepted ? 'bg-[#2E7D32] text-white' : 'border border-[#8B4513] text-[#8B4513] hover:bg-[#8B4513] hover:text-white' }}"
                                    >
                                        {{ $upsellAccepted ? 'Stiker Ucapan Ditambahkan ✓' : 'Tambahkan Gratis Stiker' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Cart Items --}}
                    <div class="rounded-2xl border border-[#E6D7C7] bg-white p-5">
                        <div class="flex items-center justify-between border-b border-[#F0E4D7] pb-3">
                            <h2 class="font-display text-lg font-semibold text-[#2C1E16]">
                                Daftar Boks Pesanan ({{ $calc['totalBoxes'] }} boks)
                            </h2>
                            <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-[#8B4513] hover:underline">
                                + Tambah Varian Lain
                            </a>
                        </div>

                        <div class="divide-y divide-[#F0E4D7]">
                            @foreach($cartItems as $item)
                                @php $product = $item['product']; @endphp
                                <div class="flex flex-col gap-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg border border-[#E6D7C7]">
                                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                        </div>
                                        <div>
                                            <a href="{{ route('products.show', $product->slug) }}" class="font-semibold text-[#2C1E16] hover:text-[#8B4513]">
                                                {{ $product->name }}
                                            </a>
                                            <p class="text-xs text-[#6B574A]">
                                                Rp{{ number_format($product->price, 0, ',', '.') }} / boks · Stok tersedia:
                                                <span class="font-mono font-semibold tabular-nums {{ $item['quantity'] > $product->stock_daily ? 'text-red-700' : 'text-[#2E7D32]' }}">
                                                    {{ $product->stock_daily }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-4 sm:justify-end">
                                        <div class="inline-flex items-center rounded-lg border border-[#D8C5B2]">
                                            <form method="POST" action="{{ route('cart.update') }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                                <button type="submit" aria-label="Kurangi {{ $product->name }}" class="px-2.5 py-1.5 text-sm font-bold text-[#5C2D0C] hover:bg-[#FDF8F2]">&minus;</button>
                                            </form>
                                            <span class="min-w-[34px] text-center font-mono text-sm font-semibold tabular-nums">
                                                {{ $item['quantity'] }}
                                            </span>
                                            <form method="POST" action="{{ route('cart.update') }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                                <button type="submit" aria-label="Tambah {{ $product->name }}" class="px-2.5 py-1.5 text-sm font-bold text-[#5C2D0C] hover:bg-[#FDF8F2]">+</button>
                                            </form>
                                        </div>

                                        <p class="min-w-[96px] text-right font-mono text-sm font-semibold tabular-nums text-[#2C1E16]">
                                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </p>

                                        <form method="POST" action="{{ route('cart.remove', $product) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $product->name }}" class="rounded-lg p-1.5 text-[#7A6252] hover:bg-red-50 hover:text-red-700">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Checkout Form --}}
                    <form
                        id="checkout-form"
                        method="POST"
                        action="{{ route('checkout.store') }}"
                        x-data="{ payment: '{{ old('payment_method', 'QRIS') }}' }"
                        class="space-y-4 rounded-2xl border border-[#E6D7C7] bg-white p-5"
                    >
                        @csrf
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F0E4D7] pb-3">
                            <h2 class="font-display text-lg font-semibold text-[#2C1E16]">
                                Data Pemesan &amp; Pembayaran
                            </h2>
                            @guest
                                <a href="{{ route('checkout') }}" class="text-xs font-semibold text-[#8B4513] hover:underline">
                                    Login / Daftar agar dapat +{{ $calc['earnedPoints'] }} poin
                                </a>
                            @endguest
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="checkout-name" class="block text-xs font-semibold text-[#3E2C22]">Nama Lengkap Pemesan</label>
                                <input
                                    id="checkout-name"
                                    name="customer_name"
                                    type="text"
                                    required
                                    value="{{ old('customer_name', auth()->user()?->name) }}"
                                    placeholder="Masukkan nama pemesan"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                                >
                                @error('customer_name') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="checkout-phone" class="block text-xs font-semibold text-[#3E2C22]">Nomor WhatsApp</label>
                                <input
                                    id="checkout-phone"
                                    name="customer_phone"
                                    type="tel"
                                    required
                                    value="{{ old('customer_phone', auth()->user()?->phone) }}"
                                    placeholder="0812xxxxxxxx"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                                >
                                @error('customer_phone') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div x-show="payment === 'QRIS'" x-cloak class="rounded-xl bg-slate-50 p-3">
                            <x-qris-simulation :amount="$calc['totalAmount']" />
                            <p class="mt-2 text-center text-[11px] text-slate-500">Kode ini untuk simulasi presentasi; konfirmasi pembayaran tersedia setelah pesanan dibuat.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="checkout-date" class="block text-xs font-semibold text-[#3E2C22]">Tanggal Ambil / Jadwal Pre-Order</label>
                                <input
                                    id="checkout-date"
                                    name="pickup_date"
                                    type="date"
                                    required
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('pickup_date', now()->addDay()->toDateString()) }}"
                                    class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                                >
                                @error('pickup_date') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-[#3E2C22]">Metode Pembayaran</span>
                                <input type="hidden" name="payment_method" :value="payment">
                                <div class="mt-1 grid grid-cols-3 gap-1.5">
                                    @foreach(['Transfer Bank' => 'Transfer', 'QRIS' => 'QRIS', 'Bayar di Toko' => 'Di Toko'] as $method => $label)
                                        <button
                                            type="button"
                                            @click="payment = '{{ $method }}'"
                                            :class="payment === '{{ $method }}' ? 'border-[#8B4513] bg-[#8B4513] text-white' : 'border-[#D8C5B2] bg-white text-[#5C4638] hover:bg-[#FDF8F2]'"
                                            class="rounded-lg border px-2 py-2 text-xs font-semibold transition-colors"
                                        >
                                            {{ $label }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="checkout-notes" class="block text-xs font-semibold text-[#3E2C22]">
                                Catatan Pesanan (Jam Pickup / Teks Kartu Ucapan Hajatan)
                            </label>
                            <input
                                id="checkout-notes"
                                name="notes"
                                type="text"
                                value="{{ old('notes') }}"
                                placeholder="Contoh: Diambil pukul 10.00 WIB atau kirim via kurir lokal"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                        </div>
                    </form>
                </div>

                {{-- Right: Promo/Voucher & Order Summary --}}
                <div class="lg:col-span-5">
                    <div class="sticky top-20 space-y-5 rounded-2xl border border-[#E6D7C7] bg-white p-6">
                        <h2 class="font-display text-lg font-semibold text-[#2C1E16]">
                            Ringkasan Pembayaran
                        </h2>

                        {{-- Promo / Voucher Input Form --}}
                        <div class="space-y-2">
                            <form method="POST" action="{{ route('cart.promo') }}" class="space-y-2">
                                @csrf
                                <label for="voucher-code" class="block text-xs font-semibold text-[#3E2C22]">
                                    Kode Voucher Poin / Promo
                                </label>
                                <div class="flex gap-2">
                                    <input
                                        id="voucher-code"
                                        name="promo_code"
                                        type="text"
                                        value="{{ $appliedCode }}"
                                        placeholder="Contoh: BULEK10 atau VCR-5K-..."
                                        class="flex-1 rounded-lg border border-[#D8C5B2] px-3 py-2 font-mono text-xs uppercase text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                                    >
                                    <button
                                        type="submit"
                                        class="rounded-lg border border-[#8B4513] px-3.5 py-2 text-xs font-semibold text-[#8B4513] transition-colors hover:bg-[#FDF8F2] whitespace-nowrap"
                                    >
                                        Pakai
                                    </button>
                                </div>
                            </form>

                            @if($userVouchers->isNotEmpty())
                                <div class="pt-1">
                                    <p class="text-[11px] text-[#7A6252]">Voucher Poin Aktif Milik Anda:</p>
                                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                                        @foreach($userVouchers as $v)
                                            <form method="POST" action="{{ route('cart.promo') }}">
                                                @csrf
                                                <input type="hidden" name="promo_code" value="{{ $v->voucher_code }}">
                                                <button
                                                    type="submit"
                                                    class="rounded-md border border-[#D8C5B2] bg-[#FDF8F2] px-2.5 py-1 font-mono text-[11px] font-semibold text-[#8B4513] hover:border-[#8B4513]"
                                                >
                                                    {{ $v->voucher_code }}
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($calc['codeError'])
                                <p class="text-xs text-red-700" role="alert">{{ $calc['codeError'] }}</p>
                            @elseif($calc['appliedCodeLabel'])
                                <p class="text-xs font-medium text-[#2E7D32]">
                                    Terpasang: {{ $calc['appliedCodeLabel'] }} ({{ $calc['appliedCode'] }})
                                </p>
                            @endif
                        </div>

                        {{-- Totals Breakdown --}}
                        <div class="space-y-2 border-y border-[#EFE3D5] py-4 text-sm">
                            <div class="flex justify-between text-[#5C4638]">
                                <span>Subtotal ({{ $calc['totalBoxes'] }} boks)</span>
                                <span class="font-mono tabular-nums">Rp{{ number_format($calc['subtotal'], 0, ',', '.') }}</span>
                            </div>
                            @if($calc['crossSellDiscount'] > 0)
                                <div class="flex justify-between text-[#2E7D32]">
                                    <span>Potongan Cross-Selling</span>
                                    <span class="font-mono tabular-nums">-Rp{{ number_format($calc['crossSellDiscount'], 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($calc['tierDiscount'] > 0)
                                <div class="flex justify-between text-[#6A1B9A]">
                                    <span>{{ $calc['tierDiscountLabel'] }}</span>
                                    <span class="font-mono tabular-nums">-Rp{{ number_format($calc['tierDiscount'], 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($calc['voucherDiscount'] > 0)
                                <div class="flex justify-between text-[#2E7D32]">
                                    <span>Diskon Voucher / Promo</span>
                                    <span class="font-mono tabular-nums">-Rp{{ number_format($calc['voucherDiscount'], 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between pt-2 text-base font-bold text-[#2C1E16]">
                                <span>Total Bayar</span>
                                <span class="font-mono tabular-nums text-[#8B4513]">
                                    Rp{{ number_format($calc['totalAmount'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        {{-- Loyalty Point Preview --}}
                        <div class="flex items-center justify-between rounded-xl bg-[#FDF8F2] px-4 py-3 text-xs">
                            <span class="font-medium text-[#5C4638]">Poin Loyalitas Didapat</span>
                            <span class="font-mono text-sm font-bold tabular-nums text-[#8B4513]">
                                +{{ $calc['earnedPoints'] }} poin
                            </span>
                        </div>

                        @if(!empty($calc['stockErrors']))
                            <div role="alert" class="rounded-xl bg-red-50 p-3 text-xs text-red-700">
                                {{ $calc['stockErrors'][0] }}
                            </div>
                        @endif

                        @auth
                        <button
                            type="submit"
                            form="checkout-form"
                            @disabled(!empty($calc['stockErrors']))
                            class="w-full rounded-xl bg-[#8B4513] px-5 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            Konfirmasi Pesanan &amp; Terbitkan Struk Digital
                        </button>
                        @else
                        <a href="{{ route('checkout') }}" class="block w-full rounded-xl bg-[#8B4513] px-5 py-3.5 text-center text-sm font-semibold text-white hover:bg-[#70360E]">
                            Login / Daftar untuk Checkout
                        </a>
                        <p class="text-center text-xs text-[#7A6252]">Keranjang tetap tersimpan. Silakan login agar pesanan dan poin tercatat di akun Anda.</p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
