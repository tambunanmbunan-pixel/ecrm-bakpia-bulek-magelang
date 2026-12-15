@extends('layouts.internal')

@section('title', 'Executive Dashboard Owner — Bakpia Tradisional Bulek Magelang')
@section('page_title', 'Executive Dashboard Owner (Bulek)')

@section('content')
    <div class="space-y-6">
        {{-- Top Executive Filter & Export Controls --}}
        <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-semibold text-[#8B4513]">Executive Analytics · Ibu Hartini (Owner / Bulek)</p>
                <h2 class="mt-0.5 font-display text-xl font-bold text-slate-900">Ringkasan Performa Bisnis &amp; Retensi e-CRM</h2>
            </div>

            <div class="no-print flex flex-wrap items-center gap-2">
                {{-- Quick Period Pills --}}
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-1">
                    @foreach(['7d' => '7 Hari', '30d' => '30 Hari', 'all' => 'Semua'] as $key => $label)
                        <a
                            href="{{ route('owner.dashboard', ['periode' => $key]) }}"
                            class="rounded-md px-3 py-1 text-xs font-semibold {{ $preset === $key ? 'bg-[#8B4513] text-white' : 'text-slate-600 hover:text-slate-900' }}"
                        >{{ $label }}</a>
                    @endforeach
                </div>

                {{-- Date Range Filter --}}
                <form method="GET" action="{{ route('owner.dashboard') }}" class="flex flex-wrap items-center gap-1.5">
                    <input type="date" name="dari" value="{{ $startDate }}" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                    <span class="text-xs text-slate-400">s.d.</span>
                    <input type="date" name="sampai" value="{{ $endDate }}" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                    <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-700">Terapkan</button>
                </form>

                {{-- Export CSV / Excel & PDF --}}
                <a
                    href="{{ route('owner.export.csv', request()->query()) }}"
                    class="rounded-lg bg-[#2E7D32] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#236327]"
                >
                    &darr; Ekspor Excel/CSV
                </a>
                <a
                    href="{{ route('owner.export.pdf', request()->query()) }}"
                    target="_blank"
                    class="rounded-lg bg-[#8B4513] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#70360E]"
                >
                    &darr; Ekspor PDF / Cetak
                </a>
            </div>
        </div>

        {{-- 5 Kartu KPI Eksekutif Real-Time --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Total Omzet</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#8B4513]">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-slate-500">AOV: Rp{{ number_format($averageOrderValue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Total Boks Terjual</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#2E7D32]">
                    {{ number_format($totalBoxes, 0, ',', '.') }} <span class="font-sans text-xs font-normal text-slate-500">boks</span>
                </p>
                <p class="mt-1 text-[11px] text-slate-500">Dari {{ $totalOrders }} transaksi valid</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Pelanggan Baru</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-slate-900">
                    {{ $newCustomersCount }} <span class="font-sans text-xs font-normal text-slate-500">akun</span>
                </p>
                <p class="mt-1 text-[11px] text-slate-500">Total {{ $totalCustomers }} member · {{ $totalLeads }} leads</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Tingkat Repeat Order</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-[#6A1B9A]">{{ $repeatOrderRate }}%</p>
                <p class="mt-1 text-[11px] text-slate-500">Target PRD &ge; 30%</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-xs font-medium text-slate-500">Rata-Rata Rating</p>
                <p class="mt-1 font-mono text-xl font-bold tabular-nums text-amber-600">{{ number_format($avgRating, 2) }} ★</p>
                <p class="mt-1 text-[11px] text-slate-500">Keluhan selesai: {{ $resolutionRate }}% ({{ $resolvedComplaints }}/{{ $totalComplaints }})</p>
            </div>
        </div>

        {{-- Charts Row 1: Sales Trend Bar Chart + Variant Donut Chart --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-7">
                <h3 class="text-sm font-semibold text-slate-800">Tren Penjualan Harian (Omzet &amp; Boks)</h3>
                <p class="mt-0.5 text-xs text-slate-500">Visualisasi omzet transaksi valid berdasarkan tanggal pada periode terpilih.</p>
                <div class="mt-4 h-64">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 lg:col-span-5">
                <div>
                    <h3 class="text-sm font-semibold text-slate-800">Perbandingan Varian: Kacang Hijau vs Ubi Ungu</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Acuan kapasitas panggang dapur Dusun Karanggawang.</p>
                    <div class="mx-auto mt-3 h-52 max-w-[240px]">
                        <canvas id="variantDonutChart"></canvas>
                    </div>
                </div>
                <div class="mt-3 rounded-lg bg-[#FDF8F2] p-3 text-xs text-[#5C4638]">
                    <strong>Insight Produksi:</strong> Rasio terjual saat ini
                    <span class="font-mono font-bold text-[#2E7D32]">Kacang Hijau {{ $khPct }}% ({{ $kacangHijauBoxes }} boks)</span>,
                    <span class="font-mono font-bold text-[#6A1B9A]">Ubi Ungu {{ $uuPct }}% ({{ $ubiUnguBoxes }} boks)</span>, dan
                    <span class="font-mono font-bold text-[#8B4513]">Paket {{ $pktPct }}% ({{ $bundlingBoxes }})</span>.
                </div>
            </div>
        </div>

        {{-- Charts Row 2: Performa Kampanye Promo --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-7">
                <h3 class="text-sm font-semibold text-slate-800">Grafik Performa Kampanye Promo (Delivered vs Opened vs Clicked)</h3>
                <div class="mt-4 h-56">
                    <canvas id="campaignChart"></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-5">
                <h3 class="text-sm font-semibold text-slate-800">Ringkasan Kampanye Aktif</h3>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="py-2 pr-2">Kode</th>
                                <th class="py-2 pr-2 text-right">Delivered</th>
                                <th class="py-2 pr-2 text-right">Opened</th>
                                <th class="py-2 text-right">Clicked</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($campaigns as $camp)
                                <tr>
                                    <td class="py-2.5 pr-2 font-mono font-bold text-[#8B4513]">{{ $camp->code }}</td>
                                    <td class="py-2.5 pr-2 text-right font-mono">{{ $camp->delivered_count }}</td>
                                    <td class="py-2.5 pr-2 text-right font-mono text-[#2E7D32]">{{ $camp->opened_count }}</td>
                                    <td class="py-2.5 text-right font-mono text-[#6A1B9A]">{{ $camp->clicked_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const trendData = @json($trendSeries);
            const salesCtx = document.getElementById('salesTrendChart');
            if (salesCtx) {
                new Chart(salesCtx, {
                    type: 'bar',
                    data: {
                        labels: trendData.map(d => d.label),
                        datasets: [{
                            label: 'Omzet (Rp)',
                            data: trendData.map(d => d.revenue),
                            backgroundColor: '#8B4513',
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: value => 'Rp' + Number(value).toLocaleString('id-ID')
                                }
                            }
                        }
                    }
                });
            }

            const variantCtx = document.getElementById('variantDonutChart');
            if (variantCtx) {
                new Chart(variantCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Kacang Hijau', 'Ubi Ungu', 'Paket Bundling'],
                        datasets: [{
                            data: [{{ $kacangHijauBoxes }}, {{ $ubiUnguBoxes }}, {{ $bundlingBoxes }}],
                            backgroundColor: ['#2E7D32', '#6A1B9A', '#8B4513'],
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }

            const campData = @json($campaignChartPayload);
            const campCtx = document.getElementById('campaignChart');
            if (campCtx) {
                new Chart(campCtx, {
                    type: 'bar',
                    data: {
                        labels: campData.map(c => c.code),
                        datasets: [
                            { label: 'Delivered', data: campData.map(c => c.delivered), backgroundColor: '#94A3B8', borderRadius: 4 },
                            { label: 'Opened', data: campData.map(c => c.opened), backgroundColor: '#2E7D32', borderRadius: 4 },
                            { label: 'Clicked', data: campData.map(c => c.clicked), backgroundColor: '#8B4513', borderRadius: 4 },
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }
        });
    </script>
@endpush
