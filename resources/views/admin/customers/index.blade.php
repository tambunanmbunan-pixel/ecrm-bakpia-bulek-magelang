@extends('layouts.internal')

@section('title', 'Kelola Pelanggan & Leads — Bakpia Tradisional Bulek')
@section('page_title', 'Manajemen Pelanggan & Prospek Leads')

@section('content')
    <div x-data="{ tab: '{{ request('tab', 'leads') }}', showCsv: false }" class="space-y-6">
        {{-- Filter & Search Bar --}}
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4">
            <div class="flex flex-wrap items-center gap-2">
                <input type="search" name="cari" value="{{ $search }}" placeholder="Cari nama, email, WA, kota..." class="w-56 rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                <select name="segmen" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                    <option value="all">Semua Segmen</option>
                    <option value="grosir_hajatan" @selected($segment === 'grosir_hajatan')>Grosir / Hajatan</option>
                    <option value="wisatawan" @selected($segment === 'wisatawan')>Wisatawan</option>
                    <option value="retail_lokal" @selected($segment === 'retail_lokal')>Retail Lokal</option>
                </select>
                <select name="tier" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                    <option value="all">Semua Tier</option>
                    <option value="silver" @selected($tier === 'silver')>Silver</option>
                    <option value="gold" @selected($tier === 'gold')>Gold</option>
                    <option value="platinum" @selected($tier === 'platinum')>Platinum</option>
                </select>
                <button type="submit" class="rounded-lg bg-[#8B4513] px-3.5 py-1.5 text-xs font-semibold text-white">Filter</button>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" @click="showCsv = !showCsv; tab = 'leads'" class="rounded-lg border border-[#8B4513] bg-[#FDF8F2] px-3 py-1.5 text-xs font-semibold text-[#8B4513] hover:bg-[#F5E6D3]">
                    &darr; Impor CSV Leads
                </button>
            </div>
        </form>

        {{-- Panel Impor CSV Leads --}}
        <div x-show="showCsv" x-cloak class="rounded-xl border border-[#8B4513]/30 bg-[#FDF8F2] p-5">
            <h3 class="text-sm font-semibold text-slate-900">Impor CSV Leads (Format Standar CRM)</h3>
            <p class="mt-1 text-xs text-slate-600">
                Header kolom: <code class="font-mono font-semibold text-[#8B4513]">First Name, Last Name, Company, Email, Mobile, City</code>. Unggah file <code class="font-mono">.csv</code> atau tempel teks di bawah ini.
            </p>
            <form method="POST" action="{{ route('admin.leads.import') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" class="block text-xs text-slate-700">
                <textarea name="csv_text" rows="4" class="w-full rounded-lg border border-slate-300 bg-white p-2.5 font-mono text-xs" placeholder="First Name,Last Name,Company,Email,Mobile,City">First Name,Last Name,Company,Email,Mobile,City
Slamet,Raharjo,Paguyuban Muntilan,slamet.mgl@gmail.com,081392221100,Magelang
Niken,Puspita,Wisata Borobudur,niken.wisata@gmail.com,085644112233,Yogyakarta</textarea>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white hover:bg-[#70360E]">
                        Proses Impor CSV
                    </button>
                    <button type="button" @click="showCsv = false" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-600">
                        Tutup
                    </button>
                </div>
            </form>
        </div>

        {{-- Tabs Leads vs Pelanggan --}}
        <div class="flex gap-2">
            <button type="button" @click="tab = 'leads'" :class="tab === 'leads' ? 'bg-[#8B4513] text-white' : 'bg-white text-slate-600 border border-slate-200'" class="rounded-xl px-4 py-2 text-xs font-semibold">
                Data Leads / Prospek ({{ $leads->count() }})
            </button>
            <button type="button" @click="tab = 'customers'" :class="tab === 'customers' ? 'bg-[#8B4513] text-white' : 'bg-white text-slate-600 border border-slate-200'" class="rounded-xl px-4 py-2 text-xs font-semibold">
                Pelanggan Member ({{ $customers->count() }})
            </button>
        </div>

        {{-- TAB LEADS --}}
        <div x-show="tab === 'leads'" class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-8">
                <h2 class="text-sm font-semibold text-slate-800">Daftar Prospek Leads</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full min-w-[680px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="py-2.5 pr-3">Nama &amp; Instansi</th>
                                <th class="py-2.5 pr-3">Kontak &amp; Kota</th>
                                <th class="py-2.5 pr-3">Status</th>
                                <th class="py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($leads as $lead)
                                @php
                                    $waNum = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $lead->phone));
                                    $waText = urlencode("Halo {$lead->first_name}, kami dari Bakpia Tradisional Bulek Magelang. Ada promo spesial paket oleh-oleh & hajatan untuk Anda!");
                                @endphp
                                <tr>
                                    <td class="py-3 pr-3">
                                        <p class="font-semibold text-slate-900">{{ trim($lead->first_name.' '.$lead->last_name) }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $lead->company ?: 'Perorangan' }}</p>
                                        @if($lead->interest_notes)
                                            <p class="mt-0.5 line-clamp-1 text-[11px] text-slate-500">{{ $lead->interest_notes }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-3">
                                        <p class="font-mono text-slate-800">{{ $lead->phone }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $lead->email ?: '-' }} · {{ $lead->city }}</p>
                                    </td>
                                    <td class="py-3 pr-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize {{ $lead->status === 'converted' ? 'bg-emerald-50 text-[#2E7D32]' : ($lead->status === 'contacted' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-800') }}">
                                            {{ $lead->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="https://wa.me/{{ $waNum }}?text={{ $waText }}" target="_blank" rel="noreferrer" class="rounded-lg bg-[#2E7D32] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#236327]">
                                                WA
                                            </a>
                                            @if($lead->status !== 'converted')
                                                <form method="POST" action="{{ route('admin.leads.convert', $lead) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-lg bg-[#8B4513] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#70360E] whitespace-nowrap">
                                                        Konversi Jadi Pelanggan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-4">
                <h2 class="text-sm font-semibold text-slate-800">Tambah Lead Manual</h2>
                <form method="POST" action="{{ route('admin.leads.store') }}" class="mt-3 space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="first_name" required placeholder="Nama Depan *" class="rounded-lg border border-slate-300 px-3 py-2">
                        <input type="text" name="last_name" placeholder="Nama Belakang" class="rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <input type="text" name="company" placeholder="Instansi / Panitia (Opsional)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <input type="tel" name="phone" required placeholder="Nomor WhatsApp *" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="email" name="email" placeholder="Email (Opsional)" class="rounded-lg border border-slate-300 px-3 py-2">
                        <input type="text" name="city" value="Magelang" placeholder="Kota" class="rounded-lg border border-slate-300 px-3 py-2">
                    </div>
                    <textarea name="interest_notes" rows="2" placeholder="Catatan kebutuhan pesanan..." class="w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                    <button type="submit" class="w-full rounded-xl bg-[#8B4513] py-2.5 font-semibold text-white hover:bg-[#70360E]">
                        + Simpan Lead
                    </button>
                </form>
            </div>
        </div>

        {{-- TAB PELANGGAN MEMBER --}}
        <div x-show="tab === 'customers'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-8">
                <h2 class="text-sm font-semibold text-slate-800">Daftar Pelanggan Terdaftar</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full min-w-[660px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="py-2.5 pr-3">Pelanggan</th>
                                <th class="py-2.5 pr-3">Segmen</th>
                                <th class="py-2.5 pr-3">Tier &amp; Poin</th>
                                <th class="py-2.5 text-right">Pesanan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($customers as $cust)
                                <tr>
                                    <td class="py-3 pr-3">
                                        <p class="font-semibold text-slate-900">{{ $cust->name }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $cust->email }} · <span class="font-mono">{{ $cust->phone }}</span></p>
                                    </td>
                                    <td class="py-3 pr-3 text-slate-600">{{ str_replace('_', ' ', ucfirst($cust->segment)) }}</td>
                                    <td class="py-3 pr-3">
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 font-semibold capitalize text-[#8B4513]">{{ $cust->level_member }}</span>
                                        <span class="ml-1 font-mono font-bold text-slate-800">{{ $cust->points }} poin</span>
                                    </td>
                                    <td class="py-3 text-right font-mono font-semibold text-slate-800">{{ $cust->orders_count }}×</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-4">
                <h2 class="text-sm font-semibold text-slate-800">Tambah Pelanggan Member (+20 Poin)</h2>
                <form method="POST" action="{{ route('admin.customers.store') }}" class="mt-3 space-y-3 text-xs">
                    @csrf
                    <input type="text" name="name" required placeholder="Nama Lengkap *" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <input type="email" name="email" required placeholder="Email Unik *" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <input type="tel" name="phone" required placeholder="Nomor WhatsApp (08xx) *" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <select name="segment" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <option value="retail_lokal">Retail Lokal</option>
                        <option value="wisatawan">Wisatawan / Oleh-Oleh</option>
                        <option value="grosir_hajatan">Grosir / Hajatan</option>
                    </select>
                    <input type="text" name="address" placeholder="Alamat (Opsional)" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <button type="submit" class="w-full rounded-xl bg-[#8B4513] py-2.5 font-semibold text-white hover:bg-[#70360E]">
                        + Daftarkan Pelanggan (+20 Poin)
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
