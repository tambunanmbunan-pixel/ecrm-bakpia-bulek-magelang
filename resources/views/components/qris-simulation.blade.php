@props(['amount'])
<div class="mx-auto w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
    <div class="flex items-center justify-center gap-2 text-2xl font-black tracking-wide text-slate-900"><span class="text-rose-600">▦</span> QRIS</div>
    <p class="mt-1 text-sm font-semibold text-slate-800">Bakpia Tradisional Bulek Magelang</p>
    <p class="text-xs text-slate-500">NMID Simulasi: ID1026000881234</p>
    <div class="mx-auto my-4 w-48 rounded-xl border-4 border-white bg-white p-2 shadow ring-1 ring-slate-200" aria-label="QR Code QRIS simulasi">
        <svg viewBox="0 0 210 210" role="img" aria-label="Kode QR simulasi" class="block h-full w-full">
            <rect width="210" height="210" fill="white"/>
            @for($y = 0; $y < 21; $y++)
                @for($x = 0; $x < 21; $x++)
                    @php
                        $finder = (($x < 7 && $y < 7) || ($x > 13 && $y < 7) || ($x < 7 && $y > 13));
                        $on = (($x * 17 + $y * 23 + $x * $y * 3) % 11) < 5;
                    @endphp
                    @if(!$finder && $on)<rect x="{{ $x * 10 }}" y="{{ $y * 10 }}" width="10" height="10" fill="#111827"/>@endif
                @endfor
            @endfor
            @foreach([[0,0],[140,0],[0,140]] as [$x,$y])
                <rect x="{{ $x }}" y="{{ $y }}" width="70" height="70" fill="#111827"/>
                <rect x="{{ $x + 10 }}" y="{{ $y + 10 }}" width="50" height="50" fill="white"/>
                <rect x="{{ $x + 20 }}" y="{{ $y + 20 }}" width="30" height="30" fill="#111827"/>
            @endforeach
        </svg>
    </div>
    <p class="text-xs text-slate-500">Total pembayaran</p>
    <p class="font-mono text-2xl font-bold text-slate-900">Rp{{ number_format($amount, 0, ',', '.') }}</p>
    <p class="mt-2 text-xs text-amber-700">Simulasi demo • berlaku selama <span data-qris-timer>05:00</span></p>
</div>
