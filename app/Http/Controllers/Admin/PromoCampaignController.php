<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCampaign;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoCampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = PromoCampaign::latest()->get();
        $segmentCounts = [
            'all' => User::where('role', 'pelanggan')->count(),
            'grosir_hajatan' => User::where('role', 'pelanggan')->where('segment', 'grosir_hajatan')->count(),
            'wisatawan' => User::where('role', 'pelanggan')->where('segment', 'wisatawan')->count(),
            'retail_lokal' => User::where('role', 'pelanggan')->where('segment', 'retail_lokal')->count(),
        ];
        $customers = User::where('role', 'pelanggan')->orderBy('name')->get(['id', 'name', 'phone', 'segment', 'level_member']);

        return view('admin.promos.index', compact('campaigns', 'segmentCounts', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code', '')))]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'code' => ['required', 'string', 'min:3', 'max:50', 'unique:promos_campaigns,code'],
            'type' => ['required', 'in:voucher,bundling,campaign'],
            'target_segment' => ['required', 'in:all,grosir_hajatan,wisatawan,retail_lokal'],
            'discount_type' => ['required', 'in:nominal,percent,free_box'],
            'discount_value' => ['required', 'integer', 'min:0'],
            'min_boxes' => ['required', 'integer', 'min:0'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['required', 'date'],
        ], [
            'code.unique' => 'Kode promo tersebut sudah digunakan.',
        ]);

        PromoCampaign::create([
            'title' => $validated['title'],
            'code' => $validated['code'],
            'type' => $validated['type'],
            'target_segment' => $validated['target_segment'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_boxes' => $validated['min_boxes'],
            'valid_from' => $validated['valid_from'] ?? now()->toDateString(),
            'valid_until' => $validated['valid_until'],
            'status' => 'active',
        ]);

        return back()->with('success', "Kampanye promo {$validated['code']} berhasil dibuat dan diaktifkan.");
    }

    public function toggleStatus(PromoCampaign $promo): RedirectResponse
    {
        $promo->update([
            'status' => $promo->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', "Status promo {$promo->code} diubah menjadi ".strtoupper($promo->status).'.');
    }

    /**
     * Simulasi pengiriman kampanye ke segmen target (update metrik Delivered, Opened, Clicked).
     */
    public function simulateSend(PromoCampaign $promo): RedirectResponse
    {
        $query = User::where('role', 'pelanggan');
        if ($promo->target_segment !== 'all') {
            $query->where('segment', $promo->target_segment);
        }

        $audienceCount = max(12, $query->count() * 8);
        $opened = (int) round($audienceCount * 0.78);
        $clicked = (int) round($opened * 0.56);

        $promo->increment('delivered_count', $audienceCount);
        $promo->increment('opened_count', $opened);
        $promo->increment('clicked_count', $clicked);

        return back()->with(
            'success',
            "Simulasi pengiriman kampanye {$promo->code} selesai: +{$audienceCount} Delivered, +{$opened} Opened, +{$clicked} Clicked."
        );
    }

    public function destroy(PromoCampaign $promo): RedirectResponse
    {
        $code = $promo->code;
        $promo->delete();

        return back()->with('success', "Promo {$code} berhasil dihapus.");
    }
}
