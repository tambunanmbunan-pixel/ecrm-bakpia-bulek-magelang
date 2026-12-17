@extends('layouts.public')

@section('title', 'Portal Member & Loyalitas Pelanggan — Bakpia Tradisional Bulek Magelang')

@section('content')
    @php
        $initialTab = request()->query('tab', $activeTab ?? 'riwayat');
        if ($errors->hasAny(['name', 'phone', 'segment', 'address', 'password'])) {
            $initialTab = 'profil';
        } elseif ($errors->hasAny(['order_id', 'rating', 'comment'])) {
            $initialTab = 'testimoni';
        } elseif ($errors->hasAny(['category', 'title', 'message'])) {
            $initialTab = 'pengaduan';
        }
        $segmentLabel = match ($user->segment) {
            'grosir_hajatan' => 'Grosir / Hajatan',
            'wisatawan' => 'Wisatawan / Oleh-Oleh',
            default => 'Retail Lokal',
        };
        $tierBadgeClass = match ($user->level_member) {
            'platinum' => 'bg-violet-100 text-[#5B21B6]',
            'gold' => 'bg-amber-100 text-[#92400E]',
            default => 'bg-slate-100 text-slate-700',
        };
    @endphp

    <div
        x-data="{
            tab: '{{ $initialTab }}',
            receipts: @js($receiptPayloads),
            activeReceipt: null,
            copied: false,
            reviewRating: {{ (int) old('rating', 5) }},
            openReceipt(id) {
                this.activeReceipt = this.receipts[id] || null;
                this.copied = false;
            },
            formatRp(val) {
                return 'Rp' + Number(val || 0).toLocaleString('id-ID');
            }
        }"
        class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6 lg:px-8"
    >
        {{-- Banner Sapaan Member --}}
        <section class="rounded-2xl border border-[#E6D7C7] bg-white p-6 sm:p-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full px-3 py-0.5 text-xs font-bold {{ $tierBadgeClass }}">
                            {{ ucfirst($user->level_member) }} Member
                        </span>
                        <span class="text-xs font-medium text-[#7A6252]">
                            {{ $segmentLabel }} · Member sejak {{ $user->created_at?->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <h1 class="mt-2 font-display text-3xl font-semibold text-[#2C1E16]">
                        Sugeng Rawuh, {{ $user->name }}!
                    </h1>
                    <p class="mt-1 text-sm text-[#5C4638]">
                        {{ $user->email }} · WA {{ $user->phone }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('catalog.index') }}" class="rounded-xl bg-[#8B4513] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#70360E]">
                        + Pesan Bakpia Lagi
                    </a>
                    <button
                        type="button"
                        @click="tab = 'profil'"
                        class="rounded-xl border border-[#D8C5B2] bg-[#FDF8F2] px-4 py-2.5 text-xs font-semibold text-[#5C2D0C] hover:border-[#8B4513]"
                    >
                        Edit Profil
                    </button>
                </div>
            </div>

            {{-- 4 Kartu KPI Pelanggan --}}
            <div class="mt-6 grid gap-4 border-t border-[#EFE3D5] pt-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-[#E6D7C7] bg-[#FDF8F2]/60 p-4">
                    <p class="text-xs font-medium text-[#7A6252]">Total Pesanan</p>
                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[#2C1E16]">
                        {{ $orders->count() }}
                        <span class="font-sans text-xs font-normal text-[#5C4638]">transaksi</span>
                    </p>
                    <p class="mt-1 text-[11px] text-[#6B574A]">Total {{ $totalBoxes }} boks bakpia dipesan</p>
                </div>

                <div class="rounded-xl border border-[#E6D7C7] bg-[#FDF8F2]/60 p-4">
                    <p class="text-xs font-medium text-[#7A6252]">Saldo Loyalty Point</p>
                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[#8B4513]">
                        {{ number_format($user->points, 0, ',', '.') }}
                        <span class="font-sans text-xs font-normal text-[#5C4638]">poin</span>
                    </p>
                    <p class="mt-1 text-[11px] text-[#6B574A]">
                        Berlaku s.d. <strong class="text-[#2C1E16]">{{ $user->points_expired_at?->translatedFormat('d M Y') ?? '-' }}</strong> (6 bln)
                    </p>
                </div>

                <div class="rounded-xl border border-[#E6D7C7] bg-[#FDF8F2]/60 p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-[#7A6252]">Status Member</p>
                        <span class="font-display text-sm font-bold text-[#8B4513]">{{ ucfirst($user->level_member) }}</span>
                    </div>
                    <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-[#E6D7C7]">
                        <div class="h-full rounded-full bg-[#8B4513] transition-all" style="width: {{ $nextTier['pct'] }}%"></div>
                    </div>
                    <p class="mt-2 text-[11px] text-[#6B574A]">
                        @if($user->level_member === 'platinum')
                            Tier tertinggi aktif (Diskon 10% hajatan &gt;10 boks)
                        @else
                            Kurang <strong>{{ $nextTier['pointsNeeded'] }} poin</strong> menuju {{ $nextTier['name'] }}
                        @endif
                    </p>
                </div>

                <div class="rounded-xl border border-[#E6D7C7] bg-[#FDF8F2]/60 p-4">
                    <p class="text-xs font-medium text-[#7A6252]">Tiket Keluhan</p>
                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-[#2C1E16]">
                        {{ $complaints->count() }}
                        <span class="font-sans text-xs font-normal text-[#5C4638]">tiket</span>
                    </p>
                    <p class="mt-1 text-[11px] text-[#6B574A]">
                        {{ $complaints->where('status', 'selesai')->count() }} selesai · {{ $complaints->whereIn('status', ['open', 'pending', 'diproses'])->count() }} aktif
                    </p>
                </div>
            </div>
        </section>

        {{-- Navigation Tabs (Progres 1 + Progres 2 Retaining) --}}
        <div class="flex flex-wrap gap-1.5 rounded-xl bg-[#F3E8DC] p-1.5" role="tablist" aria-label="Navigasi Portal Member">
            @foreach([
                'riwayat' => 'Riwayat Pesanan & Struk ('.$orders->count().')',
                'poin' => 'Tukar Poin & Voucher',
                'testimoni' => 'Ulasan (+5 Poin)',
                'pengaduan' => 'Tiket Pengaduan ('.$complaints->count().')',
                'profil' => 'Edit Profil',
            ] as $key => $label)
                <button
                    type="button"
                    role="tab"
                    @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}' ? 'bg-white text-[#8B4513] shadow-sm' : 'text-[#5C4638] hover:text-[#2C1E16]'"
                    class="rounded-lg px-4 py-2.5 text-xs font-semibold transition-colors whitespace-nowrap"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- TAB 1: Riwayat Pembelian & Struk Digital --}}
        <section x-show="tab === 'riwayat'" x-cloak class="rounded-2xl border border-[#E6D7C7] bg-white p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EFE3D5] pb-4">
                <div>
                    <h2 class="font-display text-xl font-semibold text-[#2C1E16]">
                        Riwayat Pembelian &amp; Status Pesanan
                    </h2>
                    <p class="mt-0.5 text-xs text-[#5C4638]">
                        Klik tombol <strong>Lihat Struk</strong> untuk membuka atau mencetak Struk Digital resmi pesanan Anda.
                    </p>
                </div>
                <a href="{{ route('catalog.index') }}" class="rounded-lg bg-[#8B4513] px-4 py-2 text-xs font-semibold text-white hover:bg-[#70360E]">
                    Pesan Bakpia Lagi
                </a>
            </div>

            @if($orders->isEmpty())
                <div class="py-12 text-center">
                    <p class="text-sm text-[#5C4638]">
                        Anda belum memiliki riwayat transaksi. Mulai pesanan pertama untuk mengumpulkan +10 poin per kelipatan Rp10.000!
                    </p>
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-[#EFE3D5] text-xs text-[#7A6252]">
                                <th class="py-3 pr-4 font-semibold">Kode Pesanan</th>
                                <th class="py-3 pr-4 font-semibold">Tanggal</th>
                                <th class="py-3 pr-4 font-semibold">Ringkasan Item</th>
                                <th class="py-3 pr-4 text-right font-semibold">Total</th>
                                <th class="py-3 pr-4 text-right font-semibold">Poin</th>
                                <th class="py-3 pr-4 font-semibold">Status</th>
                                <th class="py-3 text-right font-semibold">Struk Digital</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F5EBE0]">
                            @foreach($orders as $ord)
                                @php
                                    $statusClass = match ($ord->status) {
                                        'selesai' => 'bg-emerald-50 text-[#2E7D32]',
                                        'diproses', 'siap_diambil' => 'bg-amber-50 text-[#8B4513]',
                                        'dibatalkan' => 'bg-red-50 text-red-700',
                                        default => 'bg-amber-50 text-amber-800',
                                    };
                                @endphp
                                <tr class="hover:bg-[#FDF8F2]/70">
                                    <td class="py-3.5 pr-4 font-mono text-xs font-semibold text-[#2C1E16]">{{ $ord->order_code }}</td>
                                    <td class="py-3.5 pr-4 text-xs tabular-nums text-[#5C4638]">
                                        {{ $ord->order_date?->translatedFormat('d M Y') }}
                                        <span class="block text-[11px] text-[#7A6252]">{{ $ord->payment_method }}</span>
                                    </td>
                                    <td class="py-3.5 pr-4 text-xs text-[#3E2C22]">
                                        {{ $ord->items->map(fn ($it) => "{$it->quantity}× ".($it->product?->name ?? 'Bakpia'))->join(', ') }}
                                    </td>
                                    <td class="py-3.5 pr-4 text-right font-mono text-xs font-semibold tabular-nums text-[#2C1E16]">
                                        Rp{{ number_format($ord->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 pr-4 text-right font-mono text-xs font-semibold tabular-nums text-[#8B4513]">
                                        +{{ $ord->points_earned }}
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize {{ $statusClass }}">
                                            {{ str_replace('_', ' ', $ord->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <button
                                            type="button"
                                            @click="openReceipt({{ $ord->id }})"
                                            class="rounded-lg border border-[#D8C5B2] bg-white px-3 py-1.5 text-xs font-semibold text-[#5C2D0C] hover:border-[#8B4513] hover:bg-[#FDF8F2] whitespace-nowrap"
                                        >
                                            Lihat Struk
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- TAB 2: Penukaran Loyalty Point & Voucher (Retaining) --}}
        <section x-show="tab === 'poin'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-5 rounded-2xl border border-[#E6D7C7] bg-white p-6 lg:col-span-7">
                <div>
                    <h2 class="font-display text-xl font-semibold text-[#2C1E16]">
                        Tukar Poin Loyalitas ke Voucher Aktif
                    </h2>
                    <p class="mt-1 text-xs text-[#5C4638]">
                        Saldo Anda saat ini: <span class="font-mono font-bold text-[#8B4513]">{{ number_format($user->points, 0, ',', '.') }} poin</span>
                        (berlaku s.d. {{ $user->points_expired_at?->translatedFormat('d M Y') ?? '-' }}). Kode voucher dapat langsung dipakai di halaman Keranjang.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    {{-- Reward 1: 100 Poin --}}
                    <div class="flex flex-col justify-between rounded-xl border border-[#E6D7C7] bg-[#FDF8F2]/60 p-4">
                        <div>
                            <span class="inline-block rounded-full bg-[#F5E6D3] px-2.5 py-0.5 font-mono text-xs font-bold text-[#8B4513]">100 Poin</span>
                            <h3 class="mt-2 font-semibold text-[#2C1E16]">Voucher Diskon Rp5.000</h3>
                            <p class="mt-1 text-xs leading-relaxed text-[#5C4638]">
                                Potongan langsung Rp5.000 untuk pembelian bakpia varian apa saja (minimal belanja Rp20.000).
                            </p>
                        </div>
                        <form method="POST" action="{{ route('member.points.redeem') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="reward_type" value="voucher_5k">
                            <button
                                type="submit"
                                @disabled($user->points < 100)
                                class="w-full rounded-lg bg-[#8B4513] px-3 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-45"
                            >
                                {{ $user->points >= 100 ? 'Tukar 100 Poin' : 'Butuh '.(100 - $user->points).' Poin Lagi' }}
                            </button>
                        </form>
                    </div>

                    {{-- Reward 2: 250 Poin --}}
                    <div class="flex flex-col justify-between rounded-xl border border-[#6A1B9A]/30 bg-[#F8F1FC] p-4">
                        <div>
                            <span class="inline-block rounded-full bg-[#6A1B9A]/15 px-2.5 py-0.5 font-mono text-xs font-bold text-[#6A1B9A]">250 Poin</span>
                            <h3 class="mt-2 font-semibold text-[#2C1E16]">Gratis 1 Boks Bakpia (20 pcs)</h3>
                            <p class="mt-1 text-xs leading-relaxed text-[#5C4638]">
                                Voucher potongan penuh senilai 1 boks Bakpia Kacang Hijau atau Ubi Ungu saat checkout!
                            </p>
                        </div>
                        <form method="POST" action="{{ route('member.points.redeem') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="reward_type" value="free_box">
                            <button
                                type="submit"
                                @disabled($user->points < 250)
                                class="w-full rounded-lg bg-[#6A1B9A] px-3 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#53137A] disabled:cursor-not-allowed disabled:opacity-45"
                            >
                                {{ $user->points >= 250 ? 'Tukar 250 Poin' : 'Butuh '.(250 - $user->points).' Poin Lagi' }}
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Active Vouchers --}}
                <div class="border-t border-[#EFE3D5] pt-5">
                    <h3 class="text-sm font-semibold text-[#2C1E16]">
                        Voucher Aktif Milik Anda ({{ $activeVouchers->count() }})
                    </h3>
                    @if($activeVouchers->isEmpty())
                        <p class="mt-2 text-xs text-[#7A6252]">
                            Belum ada voucher aktif. Tukarkan poin Anda di atas untuk menerbitkan kode voucher baru.
                        </p>
                    @else
                        <div class="mt-3 space-y-2.5">
                            @foreach($activeVouchers as $v)
                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#E6D7C7] bg-white px-4 py-3 text-xs">
                                    <div>
                                        <p class="font-mono text-sm font-bold text-[#8B4513]">{{ $v->voucher_code }}</p>
                                        <p class="text-[#3E2C22]">{{ $v->description }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-[#2E7D32]">Aktif</span>
                                        @if($v->expires_at)
                                            <p class="mt-0.5 text-[11px] text-[#7A6252]">s.d. {{ $v->expires_at->translatedFormat('d M Y') }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Mutasi Poin --}}
            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-6 lg:col-span-5">
                <h2 class="font-display text-lg font-semibold text-[#2C1E16]">Riwayat Mutasi Poin</h2>
                <div class="mt-4 divide-y divide-[#F0E4D7]">
                    @forelse($pointTransactions as $pt)
                        <div class="flex items-start justify-between gap-3 py-3 text-xs">
                            <div>
                                <p class="font-medium text-[#2C1E16]">{{ $pt->description }}</p>
                                <p class="mt-0.5 text-[11px] text-[#7A6252]">
                                    {{ $pt->created_at?->translatedFormat('d M Y, H:i') }}
                                    @if($pt->voucher_code)
                                        · <span class="font-mono font-semibold text-[#8B4513]">{{ $pt->voucher_code }}</span>
                                    @endif
                                </p>
                            </div>
                            <span class="shrink-0 font-mono text-sm font-bold tabular-nums {{ $pt->points >= 0 ? 'text-[#2E7D32]' : 'text-red-700' }}">
                                {{ $pt->points >= 0 ? '+'.$pt->points : $pt->points }}
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-xs text-[#7A6252]">Belum ada mutasi poin.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- TAB 3: Testimoni & Rating Bintang (+5 Poin) --}}
        <section x-show="tab === 'testimoni'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-6 lg:col-span-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-display text-xl font-semibold text-[#2C1E16]">
                        Tulis Ulasan &amp; Klaim +5 Poin
                    </h2>
                    <span class="rounded-full bg-[#F5E6D3] px-2.5 py-0.5 text-[11px] font-bold text-[#8B4513]">★ +5 Poin</span>
                </div>
                <p class="mt-1 text-xs text-[#5C4638]">
                    Pilih pesanan berstatus <strong>Selesai</strong>, berikan rating bintang 1–5, dan bagikan pengalaman rasa Bakpia Bulek Anda (maks. 1× per pesanan).
                </p>

                <form method="POST" action="{{ route('member.testimonials.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="review-order" class="block text-xs font-semibold text-[#3E2C22]">Pilih Pesanan Selesai</label>
                        <select
                            id="review-order"
                            name="order_id"
                            @disabled($reviewableOrders->isEmpty())
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-white px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none disabled:bg-[#F5EFE6]"
                        >
                            @if($reviewableOrders->isEmpty())
                                <option value="">Semua pesanan selesai Anda sudah diulas</option>
                            @else
                                @foreach($reviewableOrders as $ro)
                                    <option value="{{ $ro->id }}" @selected(old('order_id') == $ro->id)>
                                        {{ $ro->order_code }} — Rp{{ number_format($ro->total_amount, 0, ',', '.') }} ({{ $ro->order_date?->translatedFormat('d M Y') }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('order_id') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-[#3E2C22]">Rating Bintang</span>
                        <input type="hidden" name="rating" :value="reviewRating">
                        <div class="mt-1.5 flex items-center gap-1">
                            @for($star = 1; $star <= 5; $star++)
                                <button
                                    type="button"
                                    @click="reviewRating = {{ $star }}"
                                    aria-label="Beri {{ $star }} bintang"
                                    class="rounded-md p-1 text-2xl transition-transform hover:scale-110"
                                    :class="{{ $star }} <= reviewRating ? 'text-[#C87D20]' : 'text-[#DFD0C0]'"
                                >★</button>
                            @endfor
                            <span class="ml-2 text-xs font-semibold text-[#5C4638]" x-text="reviewRating + ' / 5'"></span>
                        </div>
                    </div>

                    <div>
                        <label for="review-comment" class="block text-xs font-semibold text-[#3E2C22]">Ulasan Anda</label>
                        <textarea
                            id="review-comment"
                            name="comment"
                            rows="3"
                            required
                            placeholder="Ceritakan rasa bakpia, kehangatan, atau pelayanan toko..."
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >{{ old('comment') }}</textarea>
                        @error('comment') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <button
                        type="submit"
                        @disabled($reviewableOrders->isEmpty())
                        class="w-full rounded-xl bg-[#8B4513] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E] disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Kirim Ulasan &amp; Klaim +5 Poin
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-6 lg:col-span-6">
                <h2 class="font-display text-lg font-semibold text-[#2C1E16]">
                    Ulasan Saya ({{ $myTestimonials->count() }})
                </h2>
                <div class="mt-4 space-y-3">
                    @forelse($myTestimonials as $rev)
                        <div class="rounded-xl border border-[#EFE3D5] p-4 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-semibold text-[#8B4513]">{{ $rev->order?->order_code ?? 'Pesanan' }}</span>
                                <span class="font-mono text-[#C87D20]">{{ str_repeat('★', $rev->rating) }}</span>
                            </div>
                            <p class="mt-1.5 leading-relaxed text-[#3E2C22]">&ldquo;{{ $rev->comment }}&rdquo;</p>
                            <p class="mt-1.5 text-[11px] text-[#7A6252]">
                                {{ $rev->created_at?->translatedFormat('d M Y') }} · {{ $rev->is_approved ? 'Tayang di Beranda' : 'Menunggu Moderasi' }}
                            </p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-[#7A6252]">
                            Belum ada ulasan dari Anda. Selesaikan pesanan dan bagikan pengalaman Anda untuk bonus +5 poin!
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- TAB 4: Pengaduan & Tiket Keluhan (Retaining) --}}
        <section x-show="tab === 'pengaduan'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-6 lg:col-span-5">
                <h2 class="font-display text-xl font-semibold text-[#2C1E16]">
                    Kirim Pengaduan / Tiket Layanan
                </h2>
                <p class="mt-1 text-xs text-[#5C4638]">
                    Setiap keluhan tercatat dengan kode tiket resmi dan ditindaklanjuti oleh Admin Bakpia Bulek dalam &le; 24 jam.
                </p>

                <form method="POST" action="{{ route('member.complaints.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="complaint-category" class="block text-xs font-semibold text-[#3E2C22]">Kategori Keluhan</label>
                        <select
                            id="complaint-category"
                            name="category"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-white px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >
                            @foreach(['Kualitas Produk', 'Stok & Pre-Order', 'Pembayaran', 'Pelayanan Toko', 'Lainnya'] as $cat)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="complaint-title" class="block text-xs font-semibold text-[#3E2C22]">Judul Pengaduan</label>
                        <input
                            id="complaint-title"
                            name="title"
                            type="text"
                            required
                            value="{{ old('title') }}"
                            placeholder="Contoh: Jadwal pengambilan kloter sore"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >
                        @error('title') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="complaint-message" class="block text-xs font-semibold text-[#3E2C22]">Deskripsi Kendala</label>
                        <textarea
                            id="complaint-message"
                            name="message"
                            rows="4"
                            required
                            placeholder="Tuliskan nomor pesanan atau detail kendala yang Anda alami..."
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#8B4513] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                    >
                        Buat Tiket Pengaduan
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-[#E6D7C7] bg-white p-6 lg:col-span-7">
                <h2 class="font-display text-lg font-semibold text-[#2C1E16]">
                    Riwayat Tiket Keluhan Anda ({{ $complaints->count() }})
                </h2>
                @if($complaints->isEmpty())
                    <p class="py-10 text-center text-sm text-[#7A6252]">
                        Belum ada tiket pengaduan. Jika ada kendala, kirimkan lewat formulir di samping.
                    </p>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach($complaints as $c)
                            @php
                                $cStatusClass = match ($c->status) {
                                    'selesai' => 'bg-emerald-50 text-[#2E7D32]',
                                    'diproses' => 'bg-amber-50 text-[#8B4513]',
                                    default => 'bg-amber-50 text-amber-800',
                                };
                            @endphp
                            <div class="rounded-xl border border-[#E6D7C7] p-4 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-mono font-bold text-[#2C1E16]">{{ $c->ticket_code }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 font-semibold capitalize {{ $cStatusClass }}">
                                        {{ $c->status }}
                                    </span>
                                </div>
                                <p class="mt-1 text-[11px] text-[#7A6252]">
                                    {{ $c->category }} · {{ $c->created_at?->translatedFormat('d M Y, H:i') }}
                                </p>
                                <p class="mt-1.5 text-sm font-semibold text-[#2C1E16]">{{ $c->title }}</p>
                                <p class="mt-1 text-sm text-[#3E2C22]">{{ $c->message }}</p>

                                @if($c->admin_response)
                                    <div class="mt-3 rounded-lg border border-[#E6D7C7] bg-[#FDF8F2] p-3 text-xs text-[#3E2C22]">
                                        <p class="font-semibold text-[#8B4513]">
                                            Tanggapan Resmi Admin Bakpia Bulek
                                            @if($c->responded_at)
                                                <span class="font-normal text-[#7A6252]">({{ $c->responded_at->translatedFormat('d M Y, H:i') }})</span>
                                            @endif
                                        </p>
                                        <p class="mt-1 leading-relaxed">{{ $c->admin_response }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- TAB 5: Edit Profil Akun --}}
        <section x-show="tab === 'profil'" x-cloak class="rounded-2xl border border-[#E6D7C7] bg-white p-6 sm:p-8">
            <div class="max-w-2xl">
                <h2 class="font-display text-xl font-semibold text-[#2C1E16]">Pengaturan Profil Pelanggan</h2>
                <p class="mt-1 text-xs text-[#5C4638]">
                    Perbarui data kontak, segmen kebutuhan, dan alamat untuk mempercepat proses Pre-Order berikutnya.
                </p>

                <form method="POST" action="{{ route('member.profile.update') }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="profile-name" class="block text-xs font-semibold text-[#3E2C22]">Nama Lengkap</label>
                            <input
                                id="profile-name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name', $user->name) }}"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                            @error('name') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="profile-email" class="block text-xs font-semibold text-[#3E2C22]">Email (ID Akun)</label>
                            <input
                                id="profile-email"
                                type="email"
                                disabled
                                value="{{ $user->email }}"
                                class="mt-1 w-full rounded-lg border border-[#E6D7C7] bg-[#F7EFE5] px-3.5 py-2.5 text-sm text-[#6B574A]"
                            >
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="profile-phone" class="block text-xs font-semibold text-[#3E2C22]">Nomor WhatsApp</label>
                            <input
                                id="profile-phone"
                                name="phone"
                                type="tel"
                                required
                                value="{{ old('phone', $user->phone) }}"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                            @error('phone') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="profile-segment" class="block text-xs font-semibold text-[#3E2C22]">Segmen Kebutuhan</label>
                            <select
                                id="profile-segment"
                                name="segment"
                                class="mt-1 w-full rounded-lg border border-[#D8C5B2] bg-white px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                            >
                                <option value="retail_lokal" @selected(old('segment', $user->segment) === 'retail_lokal')>Retail Lokal (Konsumsi Harian)</option>
                                <option value="wisatawan" @selected(old('segment', $user->segment) === 'wisatawan')>Wisatawan / Oleh-Oleh</option>
                                <option value="grosir_hajatan" @selected(old('segment', $user->segment) === 'grosir_hajatan')>Grosir / Pemesan Hajatan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="profile-address" class="block text-xs font-semibold text-[#3E2C22]">Alamat Lengkap</label>
                        <textarea
                            id="profile-address"
                            name="address"
                            rows="2"
                            placeholder="Alamat rumah / kantor / lokasi pengiriman"
                            class="mt-1 w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                        >{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div class="border-t border-[#EFE3D5] pt-4">
                        <p class="text-xs font-semibold text-[#3E2C22]">Ubah Kata Sandi (Opsional)</p>
                        <div class="mt-2 grid gap-4 sm:grid-cols-2">
                            <div>
                                <input
                                    name="password"
                                    type="password"
                                    placeholder="Kata sandi baru (min. 6 karakter)"
                                    class="w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                                >
                                @error('password') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <input
                                    name="password_confirmation"
                                    type="password"
                                    placeholder="Konfirmasi kata sandi baru"
                                    class="w-full rounded-lg border border-[#D8C5B2] px-3.5 py-2.5 text-sm text-[#2C1E16] focus:border-[#8B4513] focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="rounded-xl bg-[#8B4513] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#70360E]"
                    >
                        Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </section>

        {{-- Digital Receipt Modal --}}
        <div
            x-show="activeReceipt !== null"
            x-cloak
            @keydown.escape.window="activeReceipt = null"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-[2px]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="member-receipt-title"
        >
            <div @click.away="activeReceipt = null" class="relative max-h-[90vh] w-full max-w-md overflow-y-auto rounded-2xl border border-[#E5D5C5] bg-white p-6 shadow-xl">
                <button
                    type="button"
                    @click="activeReceipt = null"
                    aria-label="Tutup struk digital"
                    class="no-print absolute right-4 top-4 rounded-lg p-2 text-[#6B574A] hover:bg-[#F7EFE5] hover:text-[#2C1E16]"
                >&times;</button>

                <template x-if="activeReceipt">
                    <div>
                        <div class="border-b border-dashed border-[#D8C5B2] pb-4 text-center">
                            <p class="text-xs font-medium text-[#7A6252]">Struk Digital Resmi</p>
                            <h3 id="member-receipt-title" class="mt-0.5 font-display text-xl font-semibold text-[#2C1E16]">
                                Bakpia Tradisional Bulek
                            </h3>
                            <p class="text-xs text-[#7A6252]">Dusun Karanggawang, Magelang · WA 0811-2650-8800</p>
                        </div>

                        <div class="mt-4 space-y-2 border-b border-dashed border-[#D8C5B2] pb-4 text-xs">
                            <div class="flex justify-between">
                                <span class="text-[#7A6252]">Kode Pesanan</span>
                                <span class="font-mono font-semibold text-[#2C1E16]" x-text="activeReceipt.order_code"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#7A6252]">Tanggal</span>
                                <span class="tabular-nums text-[#2C1E16]" x-text="activeReceipt.order_date"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#7A6252]">Kanal / Pembayaran</span>
                                <span class="text-[#2C1E16]" x-text="activeReceipt.order_type + ' · ' + activeReceipt.payment_method"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#7A6252]">Jadwal Ambil</span>
                                <span class="text-[#2C1E16]" x-text="activeReceipt.pickup_date"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#7A6252]">Status</span>
                                <span class="font-semibold capitalize text-[#8B4513]" x-text="activeReceipt.status"></span>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2 border-b border-dashed border-[#D8C5B2] pb-4">
                            <p class="text-xs font-semibold text-[#5C4638]">Rincian Item</p>
                            <template x-for="(it, idx) in activeReceipt.items" :key="idx">
                                <div class="flex items-start justify-between gap-2 text-sm">
                                    <div>
                                        <p class="font-medium text-[#2C1E16]" x-text="it.name"></p>
                                        <p class="text-xs tabular-nums text-[#7A6252]" x-text="it.quantity + ' boks × ' + formatRp(it.unit_price)"></p>
                                    </div>
                                    <p class="font-mono text-sm font-medium tabular-nums text-[#2C1E16]" x-text="formatRp(it.subtotal)"></p>
                                </div>
                            </template>
                        </div>

                        <div class="mt-4 space-y-1.5 text-sm">
                            <div class="flex justify-between text-[#6B574A]">
                                <span>Subtotal</span>
                                <span class="font-mono tabular-nums" x-text="formatRp(activeReceipt.subtotal)"></span>
                            </div>
                            <template x-if="activeReceipt.discount_amount > 0">
                                <div class="flex justify-between text-[#2E7D32]">
                                    <span>Potongan Diskon</span>
                                    <span class="font-mono tabular-nums" x-text="'-' + formatRp(activeReceipt.discount_amount)"></span>
                                </div>
                            </template>
                            <div class="flex justify-between border-t border-[#E5D5C5] pt-2 text-base font-bold text-[#2C1E16]">
                                <span>Total Bayar</span>
                                <span class="font-mono tabular-nums text-[#8B4513]" x-text="formatRp(activeReceipt.total_amount)"></span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between rounded-xl bg-[#FDF8F2] p-3 text-xs text-[#5C4638]">
                            <span>Perolehan Poin Loyalitas</span>
                            <span class="font-mono font-bold text-[#8B4513]" x-text="'+' + activeReceipt.points_earned + ' poin'"></span>
                        </div>

                        <div class="no-print mt-5 flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="navigator.clipboard && navigator.clipboard.writeText(activeReceipt.order_code); copied = true; setTimeout(() => copied = false, 2000)"
                                class="flex-1 rounded-lg border border-[#D8C5B2] bg-white px-3 py-2.5 text-xs font-semibold text-[#5C2D0C] hover:bg-[#FDF8F2]"
                                x-text="copied ? 'Kode Tersalin ✓' : 'Salin Kode'"
                            ></button>
                            <a
                                :href="activeReceipt.receipt_url"
                                class="flex-1 rounded-lg bg-[#8B4513] px-3 py-2.5 text-center text-xs font-semibold text-white hover:bg-[#70360E]"
                            >
                                Buka &amp; Cetak Struk
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
