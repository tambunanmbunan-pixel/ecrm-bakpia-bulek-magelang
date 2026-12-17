@extends('layouts.public')

@section('title', 'Struk Digital ' . $order->order_code . ' — Bakpia Tradisional Bulek Magelang')

@section('content')
    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6" x-data="{ copied: false }">
        <div class="rounded-2xl border border-[#E5D5C5] bg-white p-6 shadow-sm sm:p-8">
            <div class="border-b border-dashed border-[#D8C5B2] pb-5 text-center">
                <div class="mx-auto mb-2.5 flex h-11 w-11 items-center justify-center rounded-full bg-[#2E7D32]/10 text-[#2E7D32]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-xs font-medium text-[#7A6252]">Struk Digital Resmi</p>
                <h1 class="mt-0.5 font-display text-2xl font-semibold text-[#2C1E16]">
                    Bakpia Tradisional Bulek
                </h1>
                <p class="mt-0.5 text-xs text-[#7A6252]">
                    Dusun Karanggawang, Magelang · WA 0811-2650-8800
                </p>
            </div>

            <div class="mt-4 space-y-2 border-b border-dashed border-[#D8C5B2] pb-4 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Kode Pesanan</span>
                    <span class="font-mono font-semibold text-[#2C1E16]">{{ $order->order_code }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Tanggal Transaksi</span>
                    <span class="tabular-nums text-[#2C1E16]">{{ $order->order_date?->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Pelanggan</span>
                    <span class="font-medium text-[#2C1E16]">{{ $order->customer_name }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Nomor WhatsApp</span>
                    <span class="font-mono text-[#2C1E16]">{{ $order->customer_phone }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Kanal / Pembayaran</span>
                    <span class="text-[#2C1E16]">
                        {{ $order->order_type === 'pos_kasir' ? 'Kasir POS' : 'Online Pre-Order' }} · {{ $order->payment_method }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Jadwal Ambil / Kirim</span>
                    <span class="tabular-nums text-[#2C1E16]">{{ $order->pickup_date?->translatedFormat('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Status Pesanan</span>
                    <span class="font-semibold capitalize text-[#8B4513]">{{ str_replace('_', ' ', $order->status) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6252]">Status Pembayaran</span>
                    <span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $order->payment_status === 'paid' ? 'Lunas / Terkonfirmasi' : 'Menunggu Pembayaran' }}</span>
                </div>
            </div>

            <div class="mt-4 space-y-2.5 border-b border-dashed border-[#D8C5B2] pb-4">
                <p class="text-xs font-semibold text-[#5C4638]">Rincian Item</p>
                @foreach($order->items as $item)
                    <div class="flex items-start justify-between gap-3 text-sm">
                        <div>
                            <p class="font-medium text-[#2C1E16]">{{ $item->product?->name ?? 'Produk Bakpia' }}</p>
                            <p class="text-xs tabular-nums text-[#7A6252]">
                                {{ $item->quantity }} boks &times; Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="font-mono text-sm font-medium tabular-nums text-[#2C1E16]">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 space-y-1.5 text-sm">
                <div class="flex justify-between text-[#6B574A]">
                    <span>Subtotal</span>
                    <span class="font-mono tabular-nums">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-[#2E7D32]">
                        <span>Total Potongan {{ $order->promo_code ? "({$order->promo_code})" : '(Promo / Tier / Cross-Sell)' }}</span>
                        <span class="font-mono tabular-nums">-Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="mt-2 flex justify-between border-t border-[#E5D5C5] pt-2 text-base font-bold text-[#2C1E16]">
                    <span>Total Pembayaran</span>
                    <span class="font-mono tabular-nums text-[#8B4513]">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-[#FDF8F2] p-3.5 text-xs text-[#5C4638]">
                <div class="flex items-center justify-between font-medium">
                    <span>Perolehan Poin Loyalitas</span>
                    <span class="font-mono font-semibold text-[#8B4513]">+{{ $order->points_earned }} poin</span>
                </div>
                <p class="mt-1 text-[#7A6252]">
                    @if($order->user_id && $order->payment_status === 'paid')
                        Poin telah dicatat dan ditambahkan ke saldo member Anda (masa berlaku 6 bulan).
                    @elseif($order->user_id)
                        Poin akan ditambahkan setelah pembayaran dikonfirmasi.
                    @else
                        Daftar sebagai member agar transaksi berikutnya langsung mengumpulkan poin loyalitas!
                    @endif
                </p>
            </div>

            @if($order->payment_method === 'QRIS' && $order->payment_status !== 'paid')
                <div class="mt-6">
                    <x-qris-simulation :amount="$order->total_amount" />
                    @if(auth()->id() === $order->user_id)
                        <form method="POST" action="{{ route('orders.qris.confirm', $order->order_code) }}" class="mt-4 text-center">
                            @csrf
                            <button class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-800">Simulasi Scan &amp; Konfirmasi Pembayaran QRIS</button>
                        </form>
                    @endif
                </div>
            @endif

            @if($order->notes)
                <p class="mt-3 text-xs text-[#7A6252]">
                    <span class="font-medium text-[#5C4638]">Catatan:</span> {{ $order->notes }}
                </p>
            @endif

            <div class="no-print mt-6 flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="navigator.clipboard && navigator.clipboard.writeText('{{ $order->order_code }}'); copied = true; setTimeout(() => copied = false, 2000)"
                    class="flex-1 rounded-xl border border-[#D8C5B2] bg-white px-3 py-2.5 text-xs font-semibold text-[#5C2D0C] hover:bg-[#FDF8F2] whitespace-nowrap"
                >
                    <span x-text="copied ? 'Kode Tersalin ✓' : 'Salin Kode'"></span>
                </button>
                <button
                    type="button"
                    onclick="window.print()"
                    class="flex-1 rounded-xl bg-[#8B4513] px-3 py-2.5 text-xs font-semibold text-white hover:bg-[#70360E] whitespace-nowrap"
                >
                    Cetak Struk
                </button>
            </div>

            <div class="no-print mt-3 flex flex-wrap justify-between gap-2 border-t border-[#F0E4D7] pt-4 text-xs">
                <a href="{{ route('catalog.index') }}" class="font-semibold text-[#5C4638] hover:text-[#8B4513]">
                    &larr; Kembali ke Katalog
                </a>
                @auth
                    <a href="{{ route('member.dashboard') }}" class="font-semibold text-[#8B4513] hover:underline">
                        Lihat Riwayat di Portal Member &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </div>
@endsection
