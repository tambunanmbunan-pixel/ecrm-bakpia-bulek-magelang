@extends('layouts.public')

@section('title', 'Ulasan Pelanggan — Bakpia Tradisional Bulek Magelang')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <p class="text-xs font-bold uppercase tracking-widest text-[#8B4513]">Cerita Pelanggan</p>
        <h1 class="mt-2 font-display text-3xl font-bold text-[#2C1E16]">Ulasan Pembeli Terverifikasi</h1>
        <p class="mt-2 text-sm text-[#6B574A]">Ulasan berasal dari pelanggan yang telah menyelesaikan pesanan dan disetujui untuk tayang.</p>
    </div>
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($testimonials as $item)
            <article class="rounded-2xl border border-[#E6D7C7] bg-white p-5 shadow-sm">
                <div class="text-xl tracking-widest text-amber-600" aria-label="Rating {{ $item->rating }} dari 5">{{ str_repeat('★', $item->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $item->rating) }}</span></div>
                <p class="mt-3 text-sm leading-relaxed text-[#3E2C22]">“{{ $item->comment }}”</p>
                <p class="mt-4 border-t border-[#F0E4D7] pt-3 text-xs font-semibold text-[#5C4638]">{{ $item->user?->name ?? 'Pelanggan Bakpia Bulek' }} <span class="font-normal text-slate-500">· {{ $item->created_at?->translatedFormat('d M Y') }}</span></p>
            </article>
        @empty
            <p class="rounded-xl border border-[#E6D7C7] bg-white p-8 text-center text-sm text-[#6B574A] md:col-span-2 lg:col-span-3">Belum ada ulasan yang disetujui untuk ditampilkan.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $testimonials->links() }}</div>
    <div class="mt-8 text-center"><a href="{{ route('member.testimonials') }}" class="inline-flex rounded-xl bg-[#8B4513] px-5 py-3 text-sm font-semibold text-white hover:bg-[#70360E]">Tulis Ulasan</a></div>
</section>
@endsection
