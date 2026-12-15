@extends('layouts.internal')

@section('title', 'Promo & Kampanye CRM — Bakpia Tradisional Bulek')
@section('page_title', 'Manajemen Kode Promo & Kampanye Broadcast')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Daftar Kampanye & Metrik Pengiriman --}}
        <div class="space-y-6 lg:col-span-8">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="text-base font-semibold text-slate-800">Daftar Promo &amp; Kampanye ({{ $campaigns->count() }})</h2>
                <div class="mt-4 space-y-4">
                    @foreach($campaigns as $camp)
                        @php
                            $unopened = max(0, $camp->delivered_count - $camp->opened_count);
                            $openRate = $camp->delivered_count > 0 ? round(($camp->opened_count / $camp->delivered_count) * 100) : 0;
                            $waMsg = urlencode("Halo Sahabat Bakpia Bulek Magelang! Nikmati promo {$camp->title} dengan kode {$camp->code} (berlaku s.d. ".($camp->valid_until?->translatedFormat('d M Y') ?? '-')."). Pesan sekarang di website Bakpia Tradisional Bulek!");
                        @endphp
                        <div class="rounded-xl border border-slate-200 p-4 text-xs">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="rounded bg-[#F5E6D3] px-2 py-0.5 font-mono font-bold text-[#8B4513]">{{ $camp->code }}</span>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $camp->status === 'active' ? 'bg-emerald-50 text-[#2E7D32]' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $camp->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        <span class="text-[11px] text-slate-500">Target: {{ str_replace('_', ' ', ucfirst($camp->target_segment)) }}</span>
                                    </div>
                                    <p class="mt-1.5 text-sm font-semibold text-slate-900">{{ $camp->title }}</p>
                                    <p class="mt-0.5 text-slate-500">
                                        Potongan:
                                        <strong>
                                            {{ $camp->discount_type === 'percent' ? $camp->discount_value.'%' : ($camp->discount_type === 'free_box' ? 'Gratis 1 Boks' : 'Rp'.number_format($camp->discount_value, 0, ',', '.')) }}
                                        </strong>
                                        · Min. {{ $camp->min_boxes }} boks · Berlaku s.d. {{ $camp->valid_until?->translatedFormat('d M Y') ?? '-' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-1.5">
                                    <form method="POST" action="{{ route('admin.promos.simulate', $camp) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-[#8B4513] px-3 py-1.5 font-semibold text-white hover:bg-[#70360E]">
                                            Simulasi Kirim
                                        </button>
                                    </form>
                                    <a href="https://wa.me/?text={{ $waMsg }}" target="_blank" rel="noreferrer" class="rounded-lg bg-[#2E7D32] px-3 py-1.5 font-semibold text-white hover:bg-[#236327]">
                                        Broadcast WA
                                    </a>
                                    <form method="POST" action="{{ route('admin.promos.toggle', $camp) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-slate-300 px-2.5 py-1.5 font-semibold text-slate-700 hover:bg-slate-50">
                                            {{ $camp->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Metrik Kampanye: Delivered, Opened, Clicked, Unopened --}}
                            <div class="mt-3 grid grid-cols-4 gap-2 rounded-lg bg-slate-50 p-3 text-center">
                                <div>
                                    <p class="text-[10px] text-slate-500">Delivered</p>
                                    <p class="font-mono text-sm font-bold text-slate-900">{{ $camp->delivered_count }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500">Opened ({{ $openRate }}%)</p>
                                    <p class="font-mono text-sm font-bold text-[#2E7D32]">{{ $camp->opened_count }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500">Clicked</p>
                                    <p class="font-mono text-sm font-bold text-[#8B4513]">{{ $camp->clicked_count }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500">Unopened</p>
                                    <p class="font-mono text-sm font-bold text-slate-500">{{ $unopened }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kanan: Form Buat Promo Baru + Generator Pesan Broadcast WA --}}
        <div class="space-y-6 lg:col-span-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="text-base font-semibold text-slate-800">Buat Promo / Kampanye Baru</h2>
                <form method="POST" action="{{ route('admin.promos.store') }}" class="mt-4 space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-700">Judul Kampanye</label>
                        <input type="text" name="title" required placeholder="Contoh: Promo Akhir Pekan Wisatawan" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700">Kode Promo</label>
                            <input type="text" name="code" required placeholder="WISATA15" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono uppercase">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Jenis</label>
                            <select name="type" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2">
                                <option value="campaign">Kampanye</option>
                                <option value="voucher">Voucher</option>
                                <option value="bundling">Bundling</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700">Target Segmen</label>
                            <select name="target_segment" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2">
                                <option value="all">Semua ({{ $segmentCounts['all'] }})</option>
                                <option value="grosir_hajatan">Grosir/Hajatan ({{ $segmentCounts['grosir_hajatan'] }})</option>
                                <option value="wisatawan">Wisatawan ({{ $segmentCounts['wisatawan'] }})</option>
                                <option value="retail_lokal">Retail Lokal ({{ $segmentCounts['retail_lokal'] }})</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Tipe Diskon</label>
                            <select name="discount_type" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2">
                                <option value="nominal">Nominal (Rp)</option>
                                <option value="percent">Persentase (%)</option>
                                <option value="free_box">Gratis 1 Boks</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700">Nilai Diskon</label>
                            <input type="number" name="discount_value" required value="10000" min="0" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Min. Boks</label>
                            <input type="number" name="min_boxes" required value="2" min="0" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700">Berlaku Sampai</label>
                        <input type="date" name="valid_until" required value="{{ now()->addMonths(2)->toDateString() }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-[#8B4513] py-2.5 font-semibold text-white hover:bg-[#70360E]">
                        + Terbitkan Kampanye Promo
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
