<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bisnis e-CRM — Bakpia Tradisional Bulek Magelang</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white p-8 text-slate-900 antialiased">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex items-start justify-between border-b-2 border-[#8B4513] pb-4">
            <div>
                <h1 class="font-display text-2xl font-bold text-[#8B4513]">Laporan Bisnis e-CRM — Bakpia Tradisional Bulek Magelang</h1>
                <p class="mt-1 text-xs text-slate-600">Jl. Joyoningrat No.rt 06, RW.09, Karanggawang, Jumoyo, Kec. Salam, Kabupaten Magelang, Jawa Tengah 56484 · Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <button type="button" onclick="window.print()" class="no-print rounded-lg bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white">
                Cetak / Simpan PDF
            </button>
        </div>

        <div class="grid grid-cols-4 gap-4 text-xs">
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-slate-500">Total Omzet</p>
                <p class="mt-1 font-mono text-base font-bold text-[#8B4513]">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-slate-500">Total Boks Terjual</p>
                <p class="mt-1 font-mono text-base font-bold text-[#2E7D32]">{{ $totalBoxes }} boks</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-slate-500">Repeat Order Rate</p>
                <p class="mt-1 font-mono text-base font-bold text-[#6A1B9A]">{{ $repeatOrderRate }}%</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-slate-500">Rating &amp; Keluhan Selesai</p>
                <p class="mt-1 font-mono text-base font-bold">{{ $avgRating }} ★ / {{ $resolutionRate }}%</p>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-bold text-slate-800">Rincian Transaksi ({{ $orders->count() }} Pesanan)</h2>
            <table class="mt-2 w-full border-collapse text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-300 bg-slate-50">
                        <th class="p-2">Kode</th>
                        <th class="p-2">Tanggal</th>
                        <th class="p-2">Pelanggan</th>
                        <th class="p-2">Kanal</th>
                        <th class="p-2 text-right">Boks</th>
                        <th class="p-2 text-right">Total (Rp)</th>
                        <th class="p-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($orders as $o)
                        <tr>
                            <td class="p-2 font-mono font-semibold">{{ $o->order_code }}</td>
                            <td class="p-2">{{ $o->order_date?->translatedFormat('d M Y') }}</td>
                            <td class="p-2">{{ $o->customer_name }}</td>
                            <td class="p-2">{{ $o->order_type === 'pos_kasir' ? 'POS' : 'Online' }}</td>
                            <td class="p-2 text-right font-mono">{{ $o->items->sum('quantity') }}</td>
                            <td class="p-2 text-right font-mono font-semibold">Rp{{ number_format($o->total_amount, 0, ',', '.') }}</td>
                            <td class="p-2 capitalize">{{ str_replace('_', ' ', $o->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
