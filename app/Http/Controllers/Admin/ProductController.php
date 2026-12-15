<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::orderBy('id')->get();

        return view('admin.products.index', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'variant' => ['required', 'in:kacang_hijau,ubi_ungu,bundling'],
            'description' => ['required', 'string', 'max:1000'],
            'composition' => ['nullable', 'string', 'max:600'],
            'pieces_per_box' => ['required', 'integer', 'min:1', 'max:1000'],
            'shelf_life' => ['required', 'string', 'max:120'],
            'price' => ['required', 'integer', 'min:1000'],
            'stock_daily' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = match ($validated['variant']) {
            'kacang_hijau' => 'images/products/bakpia_kacang_hijau_1797351194069.jpg',
            'ubi_ungu' => 'images/products/bakpia_ubi_ungu_1797351197139.jpg',
            default => 'images/products/bakpia_paket_hajatan_1797351196500.jpg',
        };

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'bakpia_'.Str::slug($validated['name']).'_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $filename);
            $imagePath = 'images/products/'.$filename;
        }

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        Product::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'variant' => $validated['variant'],
            'description' => $validated['description'],
            'composition' => $validated['composition'] ?: 'Bahan pilihan lokal Magelang tanpa pengawet buatan.',
            'pieces_per_box' => $validated['pieces_per_box'],
            'shelf_life' => $validated['shelf_life'],
            'price' => $validated['price'],
            'stock_daily' => $validated['stock_daily'],
            'image' => $imagePath,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'status' => 'active',
        ]);

        return redirect()->route('admin.products.index')->with('success', "Produk {$validated['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'variant' => ['required', 'in:kacang_hijau,ubi_ungu,bundling'],
            'description' => ['required', 'string', 'max:1000'],
            'composition' => ['nullable', 'string', 'max:600'],
            'pieces_per_box' => ['required', 'integer', 'min:1', 'max:1000'],
            'shelf_life' => ['required', 'string', 'max:120'],
            'price' => ['required', 'integer', 'min:1000'],
            'stock_daily' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'bakpia_'.Str::slug($validated['name']).'_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $filename);
            $imagePath = 'images/products/'.$filename;
        }

        $product->update([
            'name' => $validated['name'],
            'variant' => $validated['variant'],
            'description' => $validated['description'],
            'composition' => $validated['composition'] ?: $product->composition,
            'pieces_per_box' => $validated['pieces_per_box'],
            'shelf_life' => $validated['shelf_life'],
            'price' => $validated['price'],
            'stock_daily' => $validated['stock_daily'],
            'status' => $validated['status'],
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock_daily' => ['required', 'integer', 'min:0', 'max:5000'],
        ]);

        $product->update(['stock_daily' => $validated['stock_daily']]);

        return back()->with('success', "Stok harian {$product->name} diperbarui menjadi {$validated['stock_daily']} boks.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            $product->update(['status' => 'inactive']);

            return back()->with('success', "Produk {$product->name} dinonaktifkan karena sudah tercatat pada riwayat transaksi.");
        }

        $name = $product->name;
        $product->delete();

        return back()->with('success', "Produk {$name} berhasil dihapus.");
    }
}
