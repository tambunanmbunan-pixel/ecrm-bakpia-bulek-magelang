@extends('layouts.internal')

@section('title', 'Tiket Keluhan & Moderasi Testimoni — Bakpia Tradisional Bulek')
@section('page_title', 'Manajemen Pengaduan & Moderasi Testimoni')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Tiket Keluhan Pelanggan --}}
        <div class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-7">
            <h2 class="text-base font-semibold text-slate-800">Tiket Pengaduan Pelanggan ({{ $complaints->count() }})</h2>
            <div class="space-y-4">
                @forelse($complaints as $c)
                    <div class="rounded-xl border border-slate-200 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-mono font-bold text-slate-900">{{ $c->ticket_code }}</span>
                                <span class="ml-2 text-slate-500">{{ $c->user?->name ?? 'Pelanggan' }} · {{ $c->category }}</span>
                            </div>
                            <span class="rounded-full px-2.5 py-0.5 font-semibold capitalize {{ $c->status === 'selesai' ? 'bg-emerald-50 text-[#2E7D32]' : 'bg-amber-50 text-amber-800' }}">
                                {{ $c->status }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-slate-800">{{ $c->title }}</p>
                        <p class="mt-1 text-slate-600">{{ $c->message }}</p>

                        @if($c->admin_response)
                            <div class="mt-3 rounded-lg bg-emerald-50/70 p-3 text-emerald-950">
                                <p class="font-semibold text-[#2E7D32]">Balasan Admin ({{ $c->responded_at?->translatedFormat('d M Y, H:i') }}):</p>
                                <p class="mt-1">{{ $c->admin_response }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.complaints.respond', $c) }}" class="mt-3 space-y-2 border-t border-slate-100 pt-3">
                            @csrf
                            <textarea name="admin_response" rows="2" required placeholder="Tulis tanggapan resmi Admin untuk pelanggan..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">{{ old('admin_response', $c->admin_response) }}</textarea>
                            <div class="flex items-center justify-between gap-2">
                                <select name="status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                    <option value="selesai" @selected($c->status === 'selesai')>Tandai Selesai</option>
                                    <option value="diproses" @selected($c->status === 'diproses')>Status Diproses</option>
                                </select>
                                <button type="submit" class="rounded-lg bg-[#8B4513] px-4 py-1.5 font-semibold text-white hover:bg-[#70360E]">
                                    Kirim Tanggapan Resmi
                                </button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada tiket pengaduan masuk.</p>
                @endforelse
            </div>
        </div>

        {{-- Kanan: Moderasi Testimoni --}}
        <div class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-5">
            <h2 class="text-base font-semibold text-slate-800">Moderasi Testimoni ({{ $testimonials->count() }})</h2>
            <div class="space-y-3">
                @forelse($testimonials as $t)
                    <div class="rounded-xl border border-slate-200 p-4 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-slate-900">{{ $t->user?->name ?? 'Pelanggan' }}</span>
                            <span class="font-mono text-[#C87D20]">{{ str_repeat('★', $t->rating) }}</span>
                        </div>
                        <p class="mt-1.5 text-slate-700">&ldquo;{{ $t->comment }}&rdquo;</p>
                        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2">
                            <span class="font-semibold {{ $t->is_approved ? 'text-[#2E7D32]' : 'text-slate-400' }}">
                                {{ $t->is_approved ? 'Tayang di Beranda' : 'Disembunyikan' }}
                            </span>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.testimonials.toggle', $t) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg border border-slate-300 px-2.5 py-1 font-semibold text-slate-700 hover:bg-slate-50">
                                        {{ $t->is_approved ? 'Sembunyikan' : 'Tayangkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 font-semibold text-rose-700 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada testimoni pelanggan.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
