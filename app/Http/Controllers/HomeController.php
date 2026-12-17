<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::where('status', 'active')
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get();

        $featuredProducts = $products->take(3);
        $totalStock = (int) $products->sum('stock_daily');

        $activePromos = PromoCampaign::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()->toDateString());
            })
            ->orderBy('id')
            ->take(2)
            ->get();

        $testimonials = Testimonial::with('user')
            ->where('is_approved', true)
            ->latest()
            ->take(3)
            ->get();

        $avgRating = Testimonial::where('is_approved', true)->avg('rating') ?: 4.9;

        return view('storefront.home', compact(
            'products',
            'featuredProducts',
            'totalStock',
            'activePromos',
            'testimonials',
            'avgRating'
        ));
    }

    public function reviews(): View
    {
        $testimonials = Testimonial::with('user')
            ->where('is_approved', true)
            ->latest()
            ->paginate(12);

        return view('storefront.reviews', compact('testimonials'));
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'segment' => ['required', 'in:grosir_hajatan,wisatawan,retail_lokal'],
            'interest_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Masukkan nomor WhatsApp Indonesia yang valid (contoh: 081234567890).',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $parts = preg_split('/\s+/', trim($validated['name']), 2);
        $firstName = $parts[0] ?? $validated['name'];
        $lastName = $parts[1] ?? null;

        $segmentLabel = match ($validated['segment']) {
            'grosir_hajatan' => 'Grosir / Hajatan (>10 boks)',
            'wisatawan' => 'Wisatawan / Oleh-Oleh',
            default => 'Retail Lokal / Keluarga',
        };

        $notes = trim((string) ($validated['interest_notes'] ?? ''));
        $combinedNotes = "[{$segmentLabel}] ".($notes !== '' ? $notes : 'Permintaan katalog harga & penawaran dari Form Beranda.');

        Lead::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'company' => $validated['segment'] === 'grosir_hajatan' ? 'Calon Pemesan Hajatan' : null,
            'email' => $validated['email'] ?: null,
            'phone' => preg_replace('/[\s\-()]/', '', $validated['phone']),
            'city' => $validated['city'] ?: 'Magelang',
            'interest_notes' => $combinedNotes,
            'status' => 'new',
        ]);

        return redirect()
            ->to(url('/').'#form-penawaran')
            ->with('lead_success', 'Terima kasih! Data permintaan Anda telah tersimpan dan tim Bakpia Bulek akan segera menghubungi Anda via WhatsApp.');
    }
}
