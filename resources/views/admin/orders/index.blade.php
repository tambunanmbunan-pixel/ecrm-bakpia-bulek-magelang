@extends('layouts.internal')

@section('title', 'Kelola Pesanan Pre-Order & POS — Bakpia Tradisional Bulek')
@section('page_title', 'Manajemen Pesanan Pre-Order & POS')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-1.5 rounded-xl border border-slate-200 bg-white p-1">
                @foreach(['all' => 'Semua', 'pending' => 'Pending', 'diproses' => 'Diproses', 'siap_diambil' => 'Siap Diambil', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $key => $label)
                    <a
                        href="{{ route('admin.orders.index', ['status' => $key === 'all' ? null : $key, 'tipe' => $type === 'all' ? null : $type]) }}"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $status === $key ? 'bg-[#8B4513] text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="flex gap-1.5 rounded-xl border border-slate-200 bg-white p-1">
                @foreach(['all' => 'Semua Kanal', 'online_preorder' => 'Pre-Order Online', 'pos_kasir' => 'Kasir POS'] as $key => $label)
                    <a
                        href="{{ route('admin.orders.index', ['status' => $status === 'all' ? null : $status, 'tipe' => $key === 'all' ? null : $key]) }}"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $type === $key ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="py-3 pr-4">Kode &amp; Tanggal</th>
                            <th class="py-3 pr-4">Pelanggan</th>
                            <th class="py-3 pr-4">Item Pesanan</th>
                            <th class="py-3 pr-4 text-right">Total &amp; Poin</th>
                            <th class="py-3 pr-4">Ubah Status</th>
                            <th class="py-3 text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $order)
                            <tr>
                                <td class="py-3 pr-4">
                                    <p class="font-mono font-bold text-slate-900">{{ $order->order_code }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $order->order_date?->translatedFormat('d M Y, H:i') }} · {{ $order->order_type === 'pos_kasir' ? 'POS' : 'Online' }}</p>
                                </td>
                                <td class="py-3 pr-4">
                                    <p class="font-semibold text-slate-800">{{ $order->customer_name }}</p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $order->customer_phone }}</p>
                                </td>
                                <td class="py-3 pr-4 text-slate-700">
                                    {{ $order->items->map(fn ($i) => $i->quantity.'× '.($i->product?->name ?? 'Bakpia'))->join(', ') }}
                                    @if($order->pickup_date)
                                        <span class="block text-[11px] text-slate-500">Ambil: {{ $order->pickup_date->translatedFormat('d M Y') }} · {{ $order->payment_method }}</span>
                                    @endif
                                </td>
                                <td class="py-3 pr-4 text-right font-mono">
                                    <p class="font-bold text-slate-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-[#8B4513]">+{{ $order->points_earned }} poin</p>
                                </td>
                                <td class="py-3 pr-4">
                                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs font-medium text-slate-700">
                                            @foreach(['pending' => 'Pending', 'diproses' => 'Diproses', 'siap_diambil' => 'Siap Diambil', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $st => $stLabel)
                                                <option value="{{ $st }}" @selected($order->status === $st)>{{ $stLabel }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-lg bg-[#8B4513] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#70360E]">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('orders.receipt', $order->order_code) }}" target="_blank" class="rounded-lg border border-slate-200 px-2.5 py-1 font-semibold text-slate-700 hover:bg-slate-50">
                                        Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">Belum ada pesanan pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
@endsection
