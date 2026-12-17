@extends('layouts.internal')

@section('title', 'Dashboard Admin & Kasir POS — Bakpia Tradisional Bulek Magelang')
@section('page_title', 'Dashboard Operasional & Kasir POS Digital')

@section('content')
    <div class="space-y-6">
        {{-- 5 KPI Operasional Harian --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Pesanan Hari Ini</p>
                <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-slate-900">{{ $stats['today_orders'] }}</p>
                <p class="mt-1 text-[11px] font-mono text-[#8B4513]">Rp{{ number_format($stats['today_revenue'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Pesanan Pending</p>
                <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-amber-700">{{ $stats['pending_orders'] }}</p>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="mt-1 inline-block text-[11px] font-semibold text-[#8B4513] hover:underline">Verifikasi &rarr;</a>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Stok Harian / Menipis</p>
                <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[#2E7D32]">{{ $stats['total_stock'] }} <span class="text-xs font-normal text-slate-500">boks</span></p>
                <p class="mt-1 text-[11px] {{ $stats['low_stock_count'] > 0 ? 'font-semibold text-rose-600' : 'text-slate-500' }}">
                    {{ $stats['low_stock_count'] }} produk stok &le; 15 boks
                </p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Keluhan Aktif</p>
                <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-rose-700">{{ $stats['open_complaints'] }}</p>
                <a href="{{ route('admin.complaints.index') }}" class="mt-1 inline-block text-[11px] font-semibold text-[#8B4513] hover:underline">Tanggapi &rarr;</a>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Leads Baru / Member</p>
                <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[#6A1B9A]">{{ $stats['new_leads'] }} <span class="text-xs font-normal text-slate-500">baru</span></p>
                <p class="mt-1 text-[11px] text-slate-500">{{ $stats['total_customers'] }} pelanggan terdaftar</p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs text-slate-500">Total Produk</p><p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total_products'] }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs text-slate-500">Total Pesanan</p><p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total_orders'] }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs text-slate-500">Testimoni Masuk</p><p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total_testimonials'] }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-4"><p class="text-xs text-slate-500">Produk Terfavorit</p><p class="mt-1 text-sm font-bold text-slate-900">{{ $stats['favorite_product'] }}</p></div>
        </div>

        @if(session('pos_receipt_code'))
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                <span>Struk Digital transaksi POS <strong class="font-mono">{{ session('pos_receipt_code') }}</strong> siap dicetak.</span>
                <a
                    href="{{ route('orders.receipt', session('pos_receipt_code')) }}"
                    target="_blank"
                    class="rounded-lg bg-[#2E7D32] px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#236327]"
                >
                    Buka &amp; Cetak Struk Digital &rarr;
                </a>
            </div>
        @endif

        {{-- Modul Kasir POS Digital --}}
        <div
            x-data="{
                products: @js($posProductsPayload),
                cart: [],
                userId: '',
                customerName: 'Pembeli Toko Langsung',
                customerPhone: '081200000000',
                paymentMethod: 'Bayar di Toko',
                paidAmount: 0,
                crossSellApplied: false,
                promoCode: '',
                posError: '',
                addItem(p, delta = 1) {
                    this.posError = '';
                    let existing = this.cart.find(i => i.product_id === p.id);
                    let nextQty = (existing ? existing.quantity : 0) + delta;
                    if (nextQty <= 0) {
                        this.cart = this.cart.filter(i => i.product_id !== p.id);
                        return;
                    }
                    if (nextQty > p.stock_daily) {
                        this.posError = 'Stok ' + p.name + ' tersisa ' + p.stock_daily + ' boks.';
                        return;
                    }
                    if (existing) {
                        existing.quantity = nextQty;
                    } else {
                        this.cart.push({ product_id: p.id, name: p.name, variant: p.variant, price: p.price, stock_daily: p.stock_daily, quantity: nextQty });
                    }
                },
                get khBoxes() {
                    return this.cart.filter(i => i.variant === 'kacang_hijau').reduce((s, i) => s + i.quantity, 0);
                },
                get uuBoxes() {
                    return this.cart.filter(i => i.variant === 'ubi_ungu').reduce((s, i) => s + i.quantity, 0);
                },
                get crossSellAvailable() {
                    return this.khBoxes >= 3 && this.uuBoxes === 0 && this.products.some(p => p.variant === 'ubi_ungu' && p.stock_daily > 0);
                },
                applyCrossSell() {
                    let uu = this.products.find(p => p.variant === 'ubi_ungu' && p.stock_daily > 0);
                    if (!uu) return;
                    this.addItem(uu, 1);
                    this.crossSellApplied = true;
                },
                get subtotal() {
                    return this.cart.reduce((s, i) => s + (i.price * i.quantity), 0);
                },
                get crossSellDiscount() {
                    return (this.crossSellApplied && this.khBoxes >= 3 && this.uuBoxes >= 1) ? 3000 : 0;
                },
                get totalAmount() {
                    return Math.max(0, this.subtotal - this.crossSellDiscount);
                },
                get changeAmount() {
                    return Math.max(0, (Number(this.paidAmount) || 0) - this.totalAmount);
                },
                get earnedPoints() {
                    return Math.floor(this.totalAmount / 10000) * 10;
                },
                formatRp(n) {
                    return 'Rp' + Number(n || 0).toLocaleString('id-ID');
                }
            }"
            class="grid gap-6 lg:grid-cols-12"
        >
            {{-- Kiri: Tap Produk Kasir POS --}}
            <div class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">Kasir POS Digital (Transaksi Toko Langsung)</h2>
                        <p class="text-xs text-slate-500">Klik kartu produk untuk menambahkan boks ke keranjang kasir.</p>
                    </div>
                </div>

                {{-- Popup Prompt Cross-Selling Otomatis untuk Kasir --}}
                <div x-show="crossSellAvailable" x-cloak class="rounded-xl border border-[#6A1B9A]/35 bg-[#FAF5FF] p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold text-[#6A1B9A]">Prompt Kasir — Cross-Selling Otomatis!</p>
                            <p class="mt-0.5 text-xs text-slate-700">
                                Pembeli memesan &ge; 3 boks Kacang Hijau. Tawarkan tambah <strong>1 boks Ubi Ungu hemat Rp3.000</strong>!
                            </p>
                        </div>
                        <button
                            type="button"
                            @click="applyCrossSell()"
                            class="shrink-0 rounded-lg bg-[#6A1B9A] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#53137A] whitespace-nowrap"
                        >
                            + Terapkan Bundling Ubi Ungu (-Rp3.000)
                        </button>
                    </div>
                </div>

                <div x-show="posError" x-cloak class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700" x-text="posError"></div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <template x-for="p in products" :key="p.id">
                        <button
                            type="button"
                            @click="addItem(p, 1)"
                            :disabled="p.stock_daily <= 0"
                            class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-left transition-colors hover:border-[#8B4513] hover:bg-[#FDF8F2]/60 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <img :src="p.image" :alt="p.name" class="h-16 w-16 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-800" x-text="p.name"></p>
                                <p class="mt-0.5 font-mono text-sm font-bold text-[#8B4513]" x-text="formatRp(p.price)"></p>
                                <p class="mt-0.5 text-[11px]" :class="p.stock_daily <= 10 ? 'font-semibold text-amber-700' : 'text-slate-500'" x-text="'Stok: ' + p.stock_daily + ' boks'"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Kanan: Ringkasan & Pembayaran Kasir POS --}}
            <form method="POST" action="{{ route('admin.pos.store') }}" class="flex flex-col justify-between space-y-4 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-5">
                @csrf
                <input type="hidden" name="items_json" :value="JSON.stringify(cart.map(i => ({ product_id: i.product_id, quantity: i.quantity })))">
                <input type="hidden" name="cross_sell_applied" :value="crossSellApplied ? 1 : 0">

                <div class="space-y-4">
                    <h3 class="border-b border-slate-100 pb-2 text-sm font-semibold text-slate-800">Rincian Transaksi Kasir</h3>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Pilih Member (Opsional — untuk +Poin)</label>
                        <select name="user_id" x-model="userId" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#8B4513] focus:outline-none">
                            <option value="">Tamu Umum (Tanpa Akun Member)</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ ucfirst($c->level_member) }} · {{ $c->points }} poin)</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="userId === ''" class="grid grid-cols-2 gap-2">
                        <input type="text" name="customer_name" x-model="customerName" placeholder="Nama pembeli" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        <input type="text" name="customer_phone" x-model="customerPhone" placeholder="No. WA" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                    </div>

                    {{-- Item List --}}
                    <div class="max-h-44 space-y-2 overflow-y-auto border-y border-slate-100 py-3">
                        <template x-if="cart.length === 0">
                            <p class="py-4 text-center text-xs text-slate-400">Belum ada produk dipilih.</p>
                        </template>
                        <template x-for="item in cart" :key="item.product_id">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-slate-800" x-text="item.name"></p>
                                    <p class="font-mono text-[11px] text-slate-500" x-text="item.quantity + ' × ' + formatRp(item.price)"></p>
                                </div>
                                <div class="inline-flex items-center rounded border border-slate-200">
                                    <button type="button" @click="addItem(item, -1)" class="px-2 py-0.5 font-bold hover:bg-slate-100">&minus;</button>
                                    <span class="px-2 font-mono font-semibold" x-text="item.quantity"></span>
                                    <button type="button" @click="addItem(item, 1)" class="px-2 py-0.5 font-bold hover:bg-slate-100">+</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Promo Code --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Kode Promo / Voucher (Opsional)</label>
                        <input type="text" name="promo_code" x-model="promoCode" placeholder="Contoh: BULEK10" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 font-mono text-xs uppercase">
                    </div>

                    {{-- Payment Method & Cash Input --}}
                    <div class="grid grid-cols-3 gap-1.5">
                        @foreach(['Bayar di Toko' => 'Tunai', 'QRIS' => 'QRIS', 'Transfer Bank' => 'Transfer'] as $val => $lbl)
                            <button
                                type="button"
                                @click="paymentMethod = '{{ $val }}'"
                                :class="paymentMethod === '{{ $val }}' ? 'bg-[#8B4513] text-white border-[#8B4513]' : 'bg-white text-slate-600 border-slate-300'"
                                class="rounded-lg border py-1.5 text-xs font-semibold"
                            >{{ $lbl }}</button>
                        @endforeach
                        <input type="hidden" name="payment_method" :value="paymentMethod">
                    </div>

                    <div x-show="paymentMethod === 'Bayar di Toko'" class="space-y-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Uang Tunai Diterima (Rp)</label>
                        <input type="number" name="paid_amount" x-model.number="paidAmount" min="0" step="1000" placeholder="Masukkan nominal tunai" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm font-semibold">
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-500">Kembalian</span>
                            <span class="font-mono font-bold text-[#2E7D32]" x-text="formatRp(changeAmount)"></span>
                        </div>
                    </div>

                    <div x-show="paymentMethod === 'QRIS'" x-cloak class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                        <p class="font-black tracking-wide text-slate-900">▦ QRIS</p>
                        <p class="text-xs font-semibold text-slate-700">Bakpia Tradisional Bulek Magelang</p>
                        <p class="text-[10px] text-slate-500">NMID Simulasi: ID1026000881234</p>
                        <div class="mx-auto my-2 grid h-28 w-28 grid-cols-7 gap-0.5 bg-white p-2" aria-label="QRIS simulasi">
                            @for($q=0;$q<49;$q++)<span class="{{ ($q * 17 + $q * $q) % 7 < 3 ? 'bg-slate-900' : 'bg-white' }}"></span>@endfor
                        </div>
                        <p class="text-[10px] text-slate-500">Total pembayaran</p>
                        <p class="font-mono text-lg font-bold text-slate-900" x-text="formatRp(totalAmount)"></p>
                        <p class="text-[10px] text-amber-700">Simulasi demo • berlaku selama <span data-qris-timer>05:00</span></p>
                    </div>

                    {{-- Summary --}}
                    <div class="space-y-1 rounded-xl bg-slate-50 p-3 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-mono" x-text="formatRp(subtotal)"></span>
                        </div>
                        <div x-show="crossSellDiscount > 0" class="flex justify-between text-[#2E7D32]">
                            <span>Diskon Cross-Selling</span>
                            <span class="font-mono" x-text="'-' + formatRp(crossSellDiscount)"></span>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-1.5 text-sm font-bold text-slate-900">
                            <span>Total Bayar</span>
                            <span class="font-mono text-[#8B4513]" x-text="formatRp(totalAmount)"></span>
                        </div>
                        <div x-show="userId !== ''" class="flex justify-between text-[11px] text-[#8B4513]">
                            <span>Estimasi Poin Member</span>
                            <span class="font-mono font-bold" x-text="'+' + earnedPoints + ' poin'"></span>
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="cart.length === 0"
                    class="w-full rounded-xl bg-[#8B4513] px-4 py-3 text-xs font-semibold text-white hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <span x-text="paymentMethod === 'QRIS' ? 'Simulasi Scan & Konfirmasi Pembayaran QRIS' : 'Selesaikan Transaksi POS & Terbitkan Struk'"></span>
                </button>
            </form>
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Pesanan Terbaru (Online &amp; POS)</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#8B4513] hover:underline">Kelola Semua Pesanan &rarr;</a>
            </div>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="py-2 pr-4">Kode</th>
                            <th class="py-2 pr-4">Pelanggan</th>
                            <th class="py-2 pr-4">Kanal</th>
                            <th class="py-2 pr-4 text-right">Total</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentOrders as $ord)
                            <tr>
                                <td class="py-2.5 pr-4 font-mono font-semibold text-slate-800">{{ $ord->order_code }}</td>
                                <td class="py-2.5 pr-4 text-slate-700">{{ $ord->customer_name }}</td>
                                <td class="py-2.5 pr-4 text-slate-500">{{ $ord->order_type === 'pos_kasir' ? 'POS Kasir' : 'Online' }}</td>
                                <td class="py-2.5 pr-4 text-right font-mono font-semibold text-slate-900">Rp{{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                <td class="py-2.5 pr-4 capitalize font-semibold text-[#8B4513]">{{ str_replace('_', ' ', $ord->status) }}</td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('orders.receipt', $ord->order_code) }}" target="_blank" class="font-semibold text-[#8B4513] hover:underline">Struk</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
