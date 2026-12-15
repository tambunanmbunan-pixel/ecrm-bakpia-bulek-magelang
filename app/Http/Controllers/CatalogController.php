<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $variant = $request->query('varian', 'all');
        $search = trim((string) $request->query('cari', ''));

        $allActiveProducts = Product::where('status', 'active')->orderBy('id')->get();
        $totalStock = (int) $allActiveProducts->sum('stock_daily');

        $query = Product::where('status', 'active');

        if (in_array($variant, ['kacang_hijau', 'ubi_ungu', 'bundling'], true)) {
            $query->where('variant', $variant);
        } else {
            $variant = 'all';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('id')->get();

        return view('storefront.catalog', compact(
            'products',
            'allActiveProducts',
            'totalStock',
            'variant',
            'search'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $relatedProducts = Product::where('status', 'active')
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();

        return view('storefront.product-detail', compact('product', 'relatedProducts'));
    }
}
