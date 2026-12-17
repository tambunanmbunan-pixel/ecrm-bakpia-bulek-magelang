<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutService
{
    /**
     * Ambil daftar item keranjang terhidrasi dengan model Product dari database.
     *
     * @param  array<int|string, int>  $rawCart
     * @return Collection<int, array{product: Product, quantity: int, subtotal: int}>
     */
    public function hydrateCart(array $rawCart): Collection
    {
        if (empty($rawCart)) {
            return collect();
        }

        $productIds = array_map('intval', array_keys($rawCart));
        $products = Product::whereIn('id', $productIds)
            ->where('status', 'active')
            ->get()
            ->keyBy('id');

        $items = collect();
        foreach ($rawCart as $productId => $qty) {
            $qty = (int) $qty;
            $product = $products->get((int) $productId);
            if ($product && $qty > 0) {
                $items->push([
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $product->price * $qty,
                ]);
            }
        }

        return $items;
    }

    /**
     * Evaluasi rekomendasi Cross-Selling & Up-Selling sesuai PRD 6.2.
     */
    public function evaluateRecommendations(Collection $cartItems): array
    {
        $kacangHijauBoxes = 0;
        $ubiUnguBoxes = 0;
        $totalBoxes = 0;

        foreach ($cartItems as $item) {
            $product = $item['product'];
            $qty = $item['quantity'];
            $totalBoxes += $qty;

            if ($product->variant === 'kacang_hijau') {
                $kacangHijauBoxes += $qty;
            } elseif ($product->variant === 'ubi_ungu') {
                $ubiUnguBoxes += $qty;
            }
        }

        $ubiUnguProduct = Product::where('variant', 'ubi_ungu')
            ->where('status', 'active')
            ->where('stock_daily', '>', 0)
            ->first();

        $crossSellAvailable = $kacangHijauBoxes >= 3 && $ubiUnguBoxes === 0 && $ubiUnguProduct !== null;
        $upSellAvailable = $totalBoxes >= 15;

        return [
            'crossSellAvailable' => $crossSellAvailable,
            'crossSellProduct' => $ubiUnguProduct,
            'crossSellMessage' => $crossSellAvailable
                ? 'Tambah 1 Boks Bakpia Ubi Ungu dengan potongan harga Rp3.000!'
                : null,
            'upSellAvailable' => $upSellAvailable,
            'upSellMessage' => $upSellAvailable
                ? 'Pesanan >= 15 boks! Upgrade ke Paket Hantaran Premium 20 Boks dengan gratis stiker ucapan acara.'
                : null,
            'totalBoxes' => $totalBoxes,
            'kacangHijauBoxes' => $kacangHijauBoxes,
            'ubiUnguBoxes' => $ubiUnguBoxes,
        ];
    }

    /**
     * Ambil daftar voucher poin aktif milik pelanggan yang belum dipakai di tabel orders.
     */
    public function getActiveUserVouchers(?User $user): Collection
    {
        if (! $user || $user->role !== 'pelanggan') {
            return collect();
        }

        $usedCodes = Order::where('user_id', $user->id)
            ->whereNotNull('promo_code')
            ->where('status', '!=', 'dibatalkan')
            ->pluck('promo_code')
            ->map(fn ($c) => strtoupper((string) $c))
            ->all();

        return PointTransaction::where('user_id', $user->id)
            ->where('type', 'redeem')
            ->whereNotNull('voucher_code')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->latest()
            ->get()
            ->filter(fn (PointTransaction $pt) => ! in_array(strtoupper((string) $pt->voucher_code), $usedCodes, true))
            ->values();
    }

    /**
     * Hitung rincian total belanja, stok, diskon cross-selling, diskon tier, voucher/promo, & poin.
     */
    public function calculateTotals(
        Collection $cartItems,
        ?User $user = null,
        bool $crossSellApplied = false,
        ?string $appliedCode = null
    ): array {
        $stockErrors = [];
        $subtotal = 0;
        $totalBoxes = 0;
        $kacangHijauBoxes = 0;
        $ubiUnguBoxes = 0;
        $lowestSingleBoxPrice = null;

        foreach ($cartItems as $item) {
            /** @var Product $product */
            $product = $item['product'];
            $qty = $item['quantity'];

            if ($qty > $product->stock_daily) {
                $stockErrors[] = "Stok {$product->name} tidak mencukupi (tersisa {$product->stock_daily} boks).";
            }

            $subtotal += $product->price * $qty;
            $totalBoxes += $qty;

            if ($product->variant === 'kacang_hijau') {
                $kacangHijauBoxes += $qty;
            } elseif ($product->variant === 'ubi_ungu') {
                $ubiUnguBoxes += $qty;
            }

            if ($product->variant !== 'bundling') {
                $lowestSingleBoxPrice = $lowestSingleBoxPrice === null
                    ? $product->price
                    : min($lowestSingleBoxPrice, $product->price);
            }
        }

        // Cross-selling discount otomatis aktif jika >= 3 Kacang Hijau + >= 1 Ubi Ungu dan crossSellApplied
        $crossSellDiscount = ($crossSellApplied && $kacangHijauBoxes >= 3 && $ubiUnguBoxes >= 1)
            ? LoyaltyService::CROSS_SELL_DISCOUNT_AMOUNT
            : 0;

        // Diskon Member Gold & Platinum: 10% untuk pemesanan paket hajatan (> 10 boks)
        $tierDiscount = 0;
        $tierDiscountLabel = null;
        if ($user && $user->role === 'pelanggan' && in_array($user->level_member, ['gold', 'platinum'], true) && $totalBoxes > 10) {
            $tierDiscount = (int) round($subtotal * LoyaltyService::HAJATAN_TIER_DISCOUNT_RATE);
            $tierDiscountLabel = 'Diskon '.ucfirst($user->level_member).' (10% > 10 boks)';
        }

        $voucherDiscount = 0;
        $codeError = null;
        $appliedCodeLabel = null;
        $normalizedCode = strtoupper(trim((string) $appliedCode));

        if ($normalizedCode !== '') {
            // 1. Cek voucher poin loyalitas milik user
            $userVoucher = null;
            if ($user) {
                $userVoucher = PointTransaction::where('user_id', $user->id)
                    ->where('type', 'redeem')
                    ->whereRaw('UPPER(voucher_code) = ?', [$normalizedCode])
                    ->first();
            }

            if ($userVoucher) {
                $alreadyUsed = Order::where('promo_code', $userVoucher->voucher_code)
                    ->where('status', '!=', 'dibatalkan')
                    ->exists();

                if ($alreadyUsed) {
                    $codeError = 'Kode voucher ini sudah pernah digunakan.';
                } elseif ($userVoucher->expires_at && $userVoucher->expires_at->isPast()) {
                    $codeError = 'Kode voucher sudah melewati masa berlaku.';
                } else {
                    $isFreeBox = abs($userVoucher->points) >= 250 || str_contains(strtoupper($userVoucher->voucher_code), 'BOX');
                    if ($isFreeBox) {
                        $voucherDiscount = $lowestSingleBoxPrice ?? 38000;
                        $appliedCodeLabel = $userVoucher->description ?: 'Voucher Gratis 1 Boks Bakpia';
                    } elseif ($subtotal < 20000) {
                        $codeError = 'Minimal belanja Rp20.000 untuk menggunakan voucher diskon Rp5.000.';
                    } else {
                        $voucherDiscount = 5000;
                        $appliedCodeLabel = $userVoucher->description ?: 'Voucher Diskon Rp5.000';
                    }
                }
            } else {
                // 2. Cek kode promo dari tabel promos_campaigns
                $promo = PromoCampaign::whereRaw('UPPER(code) = ?', [$normalizedCode])
                    ->where('status', 'active')
                    ->first();

                if (! $promo) {
                    $codeError = 'Kode promo atau voucher tidak ditemukan atau sudah tidak aktif.';
                } elseif ($promo->valid_from && now()->startOfDay()->lt($promo->valid_from)) {
                    $codeError = 'Kode promo belum memasuki masa berlaku.';
                } elseif ($promo->valid_until && now()->startOfDay()->gt($promo->valid_until)) {
                    $codeError = 'Kode promo sudah melewati masa berlaku.';
                } elseif ($promo->min_boxes > 0 && $totalBoxes < $promo->min_boxes) {
                    $codeError = "Minimal pembelian {$promo->min_boxes} boks untuk kode promo {$promo->code}.";
                } else {
                    if ($promo->discount_type === 'percent') {
                        $voucherDiscount = (int) round(($subtotal * $promo->discount_value) / 100);
                    } elseif ($promo->discount_type === 'free_box') {
                        $voucherDiscount = $lowestSingleBoxPrice ?? 38000;
                    } else {
                        $voucherDiscount = (int) $promo->discount_value;
                    }
                    $appliedCodeLabel = $promo->title;
                }
            }
        }

        $totalDiscount = min($subtotal, $crossSellDiscount + $tierDiscount + $voucherDiscount);
        $totalAmount = max(0, $subtotal - $totalDiscount);
        $earnedPoints = LoyaltyService::calculateEarnedPoints($totalAmount);

        return [
            'valid' => empty($stockErrors) && $totalBoxes > 0 && $codeError === null,
            'stockErrors' => $stockErrors,
            'codeError' => $codeError,
            'appliedCode' => $codeError === null ? $normalizedCode : null,
            'appliedCodeLabel' => $appliedCodeLabel,
            'subtotal' => $subtotal,
            'crossSellDiscount' => $crossSellDiscount,
            'tierDiscount' => $tierDiscount,
            'tierDiscountLabel' => $tierDiscountLabel,
            'voucherDiscount' => $voucherDiscount,
            'totalDiscount' => $totalDiscount,
            'totalAmount' => $totalAmount,
            'earnedPoints' => $earnedPoints,
            'totalBoxes' => $totalBoxes,
        ];
    }

    /**
     * Proses checkout secara atomik (DB::transaction):
     * - Kunci dan validasi stok harian
     * - Simpan orders & order_items
     * - Potong stock_daily
     * - Tambahkan poin loyalitas ke users & point_transactions
     * - Evaluasi dan perbarui tier member otomatis
     */
    public function placeOrder(array $payload, array $rawCart, ?User $user = null): Order
    {
        return DB::transaction(function () use ($payload, $rawCart, $user) {
            if (empty($rawCart)) {
                throw new RuntimeException('Keranjang belanja Anda masih kosong.');
            }

            $productIds = array_map('intval', array_keys($rawCart));
            $lockedProducts = Product::whereIn('id', $productIds)
                ->where('status', 'active')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $cartItems = collect();
            foreach ($rawCart as $productId => $qty) {
                $qty = (int) $qty;
                $product = $lockedProducts->get((int) $productId);
                if (! $product || $qty <= 0) {
                    continue;
                }
                if ($qty > $product->stock_daily) {
                    throw new RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$product->stock_daily} boks).");
                }
                $cartItems->push([
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $product->price * $qty,
                ]);
            }

            if ($cartItems->isEmpty()) {
                throw new RuntimeException('Tidak ada produk valid di keranjang belanja.');
            }

            $calc = $this->calculateTotals(
                $cartItems,
                $user,
                (bool) ($payload['cross_sell_applied'] ?? false),
                $payload['promo_code'] ?? null
            );

            if (! empty($calc['stockErrors'])) {
                throw new RuntimeException($calc['stockErrors'][0]);
            }

            $orderCode = $this->generateOrderCode();

            $notes = trim((string) ($payload['notes'] ?? ''));
            if (! empty($payload['upsell_accepted'])) {
                $upsellNote = 'Upgrade Paket Hantaran Premium 20 Boks (Gratis Stiker Ucapan)';
                $notes = $notes !== '' ? "{$notes} | {$upsellNote}" : $upsellNote;
            }

            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => $user?->id,
                'customer_name' => $payload['customer_name'],
                'customer_phone' => $payload['customer_phone'],
                'order_type' => 'online_preorder',
                'order_date' => now(),
                'pickup_date' => $payload['pickup_date'],
                'payment_method' => $payload['payment_method'],
                'payment_status' => $payload['payment_method'] === 'Bayar di Toko' ? 'paid' : 'pending',
                'paid_at' => $payload['payment_method'] === 'Bayar di Toko' ? now() : null,
                'subtotal' => $calc['subtotal'],
                'discount_amount' => $calc['totalDiscount'],
                'total_amount' => $calc['totalAmount'],
                'points_earned' => $calc['earnedPoints'],
                'promo_code' => $calc['appliedCode'] ?: null,
                'status' => 'pending',
                'notes' => $notes !== '' ? $notes : null,
            ]);

            foreach ($cartItems as $item) {
                /** @var Product $product */
                $product = $item['product'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement('stock_daily', $item['quantity']);
            }

            // Kreditkan poin loyalitas ke member & evaluasi kenaikan tier otomatis
            if ($user && $user->role === 'pelanggan' && $calc['earnedPoints'] > 0 && $order->payment_status === 'paid') {
                $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();
                if ($lockedUser) {
                    $newExpiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);
                    $lockedUser->points = (int) $lockedUser->points + $calc['earnedPoints'];
                    $lockedUser->points_expired_at = $newExpiry;
                    $lockedUser->save();

                    PointTransaction::create([
                        'user_id' => $lockedUser->id,
                        'order_id' => $order->id,
                        'type' => 'earn_order',
                        'points' => $calc['earnedPoints'],
                        'description' => "Poin transaksi {$order->order_code} (Rp".number_format($order->total_amount, 0, ',', '.').')',
                        'expires_at' => $newExpiry,
                    ]);

                    LoyaltyService::syncUserTier($lockedUser);
                }
            }

            return $order->load('items.product');
        });
    }

    private function generateOrderCode(): string
    {
        $prefix = 'BBM-'.now()->format('Ymd').'-';
        do {
            $code = $prefix.str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
