<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class MemberController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function dashboard(Request $request, string $tab = 'riwayat'): View
    {
        $user = auth()->user();
        $activeTab = $request->query('tab', $tab);

        $orders = $user->orders()
            ->with(['items.product', 'testimonial'])
            ->latest('order_date')
            ->get();

        $pointTransactions = $user->pointTransactions()
            ->latest()
            ->get();

        $complaints = $user->complaints()
            ->with('responder')
            ->latest()
            ->get();

        $activeVouchers = $this->checkoutService->getActiveUserVouchers($user);

        $reviewableOrders = $orders->filter(fn ($order) => $order->status === 'selesai' && $order->testimonial === null)->values();

        $myTestimonials = Testimonial::with('order')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $totalBoxes = $orders
            ->where('status', '!=', 'dibatalkan')
            ->sum(fn ($order) => $order->items->sum('quantity'));

        $points = (int) $user->points;
        $nextTier = match ($user->level_member) {
            'silver' => [
                'name' => 'Gold',
                'target' => 300,
                'pointsNeeded' => max(0, 300 - $points),
                'pct' => min(100, (int) round(($points / 300) * 100)),
            ],
            'gold' => [
                'name' => 'Platinum',
                'target' => 800,
                'pointsNeeded' => max(0, 800 - $points),
                'pct' => min(100, (int) round(($points / 800) * 100)),
            ],
            default => [
                'name' => 'Platinum Maksimal',
                'target' => 800,
                'pointsNeeded' => 0,
                'pct' => 100,
            ],
        };

        $receiptPayloads = $orders->mapWithKeys(function ($order) {
            return [
                $order->id => [
                    'id' => $order->id,
                    'order_code' => $order->order_code,
                    'order_date' => $order->order_date?->translatedFormat('d M Y, H:i') ?? '-',
                    'pickup_date' => $order->pickup_date?->translatedFormat('d M Y') ?? '-',
                    'customer_name' => $order->customer_name,
                    'customer_phone' => $order->customer_phone,
                    'order_type' => $order->order_type === 'pos_kasir' ? 'Kasir POS' : 'Online Pre-Order',
                    'payment_method' => $order->payment_method,
                    'status' => $order->status,
                    'subtotal' => $order->subtotal,
                    'discount_amount' => $order->discount_amount,
                    'total_amount' => $order->total_amount,
                    'points_earned' => $order->points_earned,
                    'promo_code' => $order->promo_code,
                    'notes' => $order->notes,
                    'receipt_url' => route('orders.receipt', $order->order_code),
                    'items' => $order->items->map(fn ($item) => [
                        'name' => $item->product?->name ?? 'Produk Bakpia',
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'subtotal' => $item->subtotal,
                    ])->values()->all(),
                ],
            ];
        });

        return view('member.dashboard', compact(
            'user',
            'activeTab',
            'orders',
            'pointTransactions',
            'complaints',
            'activeVouchers',
            'reviewableOrders',
            'myTestimonials',
            'totalBoxes',
            'nextTier',
            'receiptPayloads'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $normalizedPhone = preg_replace('/[\s\-()]/', '', (string) $request->input('phone', ''));
        $request->merge(['phone' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => [
                'required',
                'string',
                'regex:/^(\+62|62|0)8[0-9]{7,13}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'segment' => ['required', 'in:retail_lokal,wisatawan,grosir_hajatan'],
            'address' => ['nullable', 'string', 'max:400'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Masukkan nomor WhatsApp Indonesia yang valid (contoh: 081234567890).',
            'phone.unique' => 'Nomor WhatsApp tersebut sudah digunakan akun lain.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->segment = $validated['segment'];
        $user->address = $validated['address'] ?? null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('member.dashboard', ['tab' => 'profil'])
            ->with('success', 'Profil akun Anda berhasil diperbarui.');
    }

    /**
     * Penukaran Loyalty Point (100 poin = Voucher Rp5.000; 250 poin = Gratis 1 Boks).
     */
    public function redeemPoints(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reward_type' => ['required', 'in:voucher_5k,free_box'],
        ]);

        $catalog = [
            'voucher_5k' => [
                'cost' => 100,
                'prefix' => 'VCR-5K-',
                'description' => 'Penukaran Voucher Diskon Rp5.000',
            ],
            'free_box' => [
                'cost' => 250,
                'prefix' => 'VCR-BOX-',
                'description' => 'Penukaran Voucher Gratis 1 Boks Bakpia (20 pcs)',
            ],
        ];

        $reward = $catalog[$validated['reward_type']];

        try {
            $voucherCode = DB::transaction(function () use ($reward) {
                $user = User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();

                if ($user->points_expired_at && $user->points_expired_at->isPast()) {
                    throw new RuntimeException('Masa berlaku poin Anda telah kedaluwarsa. Lakukan transaksi baru untuk mengaktifkan poin.');
                }

                if ((int) $user->points < $reward['cost']) {
                    throw new RuntimeException("Saldo poin Anda belum mencukupi untuk reward ini (butuh {$reward['cost']} poin, saldo saat ini {$user->points} poin).");
                }

                do {
                    $code = $reward['prefix'].strtoupper(Str::random(6));
                } while (PointTransaction::where('voucher_code', $code)->exists());

                $user->points = (int) $user->points - $reward['cost'];
                $user->save();

                PointTransaction::create([
                    'user_id' => $user->id,
                    'order_id' => null,
                    'type' => 'redeem',
                    'points' => -$reward['cost'],
                    'description' => $reward['description'],
                    'voucher_code' => $code,
                    'expires_at' => now()->addMonths(3),
                ]);

                return $code;
            });
        } catch (RuntimeException $e) {
            return redirect()
                ->route('member.dashboard', ['tab' => 'poin'])
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('member.dashboard', ['tab' => 'poin'])
            ->with('success', "Penukaran berhasil! Kode voucher aktif Anda: {$voucherCode}. Gunakan langsung di halaman Keranjang.");
    }

    /**
     * Kirim Testimoni & Rating Bintang (1-5) untuk pesanan selesai (+5 poin, maks 1x per pesanan).
     */
    public function storeTestimonial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:600'],
        ], [
            'order_id.required' => 'Silakan pilih pesanan selesai yang ingin diulas.',
            'rating.required' => 'Silakan pilih rating bintang 1–5.',
            'comment.required' => 'Ulasan wajib diisi.',
            'comment.min' => 'Ulasan minimal 5 karakter.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $user = User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();

                $order = Order::where('id', $validated['order_id'])
                    ->where('user_id', $user->id)
                    ->where('status', 'selesai')
                    ->first();

                if (! $order) {
                    throw new RuntimeException('Hanya pesanan milik Anda yang berstatus selesai yang dapat diulas.');
                }

                if (Testimonial::where('order_id', $order->id)->exists()) {
                    throw new RuntimeException('Pesanan ini sudah pernah Anda ulas sebelumnya.');
                }

                Testimonial::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'rating' => (int) $validated['rating'],
                    'comment' => trim($validated['comment']),
                    'is_approved' => true,
                ]);

                $user->points = (int) $user->points + LoyaltyService::REVIEW_BONUS_POINTS;
                $user->save();

                PointTransaction::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'type' => 'earn_review',
                    'points' => LoyaltyService::REVIEW_BONUS_POINTS,
                    'description' => "Bonus ulasan & rating pesanan {$order->order_code}",
                    'expires_at' => $user->points_expired_at ?? now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS),
                ]);

                LoyaltyService::syncUserTier($user);
            });
        } catch (RuntimeException $e) {
            return redirect()
                ->route('member.dashboard', ['tab' => 'testimoni'])
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('member.dashboard', ['tab' => 'testimoni'])
            ->with('success', 'Terima kasih atas ulasan Anda! Bonus +5 poin loyalitas telah ditambahkan ke saldo member.');
    }

    /**
     * Buat Tiket Pengaduan Pelanggan.
     */
    public function storeComplaint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'min:4', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'category.required' => 'Kategori keluhan wajib dipilih.',
            'title.required' => 'Judul pengaduan wajib diisi.',
            'title.min' => 'Judul pengaduan minimal 4 karakter.',
            'message.required' => 'Deskripsi kendala wajib diisi.',
            'message.min' => 'Deskripsi kendala minimal 10 karakter.',
        ]);

        $prefix = 'TKT-'.now()->format('Ymd').'-';
        do {
            $ticketCode = $prefix.str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
        } while (Complaint::where('ticket_code', $ticketCode)->exists());

        Complaint::create([
            'ticket_code' => $ticketCode,
            'user_id' => auth()->id(),
            'category' => $validated['category'],
            'title' => trim($validated['title']),
            'message' => trim($validated['message']),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('member.dashboard', ['tab' => 'pengaduan'])
            ->with('success', "Tiket pengaduan {$ticketCode} berhasil dibuat dengan status Pending. Admin Bakpia Bulek akan menanggapi dalam <= 24 jam.");
    }
}
