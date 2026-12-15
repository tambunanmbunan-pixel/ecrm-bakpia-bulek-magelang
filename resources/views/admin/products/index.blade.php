@extends('layouts.internal')

@section('title', 'Kelola Produk & Stok Harian — Bakpia Tradisional Bulek')
@section('page_title', 'Manajemen Produk & Kuota Stok Harian')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Daftar Produk & Update Cepat Stok --}}
        <div class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 lg:col-span-8">
            <h2 class="text-base font-semibold text-slate-800">Daftar Produk Bakpia ({{ $products->count() }})</h2>
            <div class="divide-y divide-slate-100">
                @foreach($products as $product)
                    <div class="flex flex-col gap-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="h-16 w-16 shrink-0 rounded-lg object-cover border border-slate-200">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $product->status === 'active' ? 'bg-emerald-50 text-[#2E7D32]' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Isi {{ $product->pieces_per_box }} pcs · <span class="font-mono font-semibold text-[#8B4513]">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $product->shelf_life }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('admin.products.stock', $product) }}" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <label class="text-[11px] font-semibold text-slate-500">Stok:</label>
                                <input type="number" name="stock_daily" value="{{ $product->stock_daily }}" min="0" class="w-20 rounded-lg border border-slate-300 px-2 py-1 font-mono text-xs font-semibold">
                                <button type="submit" class="rounded-lg bg-[#2E7D32] px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-[#236327]">
                                    Update
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus atau nonaktifkan produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-[11px] font-semibold text-rose-700 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kanan: Form Tambah Produk Baru + Upload Foto --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-800">Tambah Produk / Paket Baru</h2>
            <p class="mt-1 text-xs text-slate-500">Produk baru langsung tampil di Katalog Web dan Kasir POS.</p>

            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700">Nama Produk</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Contoh: Bakpia Kumbu Hitam" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700">Varian</label>
                        <select name="variant" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs">
                            <option value="kacang_hijau">Kacang Hijau</option>
                            <option value="ubi_ungu">Ubi Ungu</option>
                            <option value="bundling">Paket Bundling</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700">Isi (pcs/boks)</label>
                        <input type="number" name="pieces_per_box" required value="{{ old('pieces_per_box', 20) }}" min="1" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700">Harga (Rp)</label>
                        <input type="number" name="price" required value="{{ old('price', 40000) }}" min="1000" step="500" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700">Stok Awal (boks)</label>
                        <input type="number" name="stock_daily" required value="{{ old('stock_daily', 25) }}" min="0" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-xs">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700">Daya Tahan</label>
                    <input type="text" name="shelf_life" required value="{{ old('shelf_life', '4 hari suhu ruang · 7 hari kulkas') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs" placeholder="Jelaskan rasa & keunggulan produk...">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700">Komposisi Bahan</label>
                    <input type="text" name="composition" value="{{ old('composition') }}" placeholder="Tepung terigu, gula murni, bahan lokal..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700">Upload Foto Produk (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="mt-1 w-full text-xs text-slate-600">
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#8B4513] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#70360E]">
                    + Simpan Produk Baru
                </button>
            </form>
        </div>
    </div>
@endsection
