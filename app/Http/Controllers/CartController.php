<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function index(): View
    {
        $rawCart = session('cart', []);
        $cartItems = $this->checkoutService->hydrateCart($rawCart);
        $recommendations = $this->checkoutService->evaluateRecommendations($cartItems);

        $crossSellApplied = (bool) session('cart_cross_sell', false);
        $upsellAccepted = (bool) session('cart_upsell', false);
        $appliedCode = (string) session('cart_promo_code', '');

        $user = auth()->user();
        $userVouchers = $this->checkoutService->getActiveUserVouchers($user);

        $calc = $this->checkoutService->calculateTotals(
            $cartItems,
            $user,
            $crossSellApplied,
            $appliedCode
        );

        $receiptOrder = null;
        if (session('last_receipt_order_id')) {
            $receiptOrder = Order::with('items.product')->find(session('last_receipt_order_id'));
        }

        return view('storefront.cart', compact(
            'cartItems',
            'recommendations',
            'crossSellApplied',
            'upsellAccepted',
            'appliedCode',
            'userVouchers',
            'calc',
            'receiptOrder'
        ));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'redirect_to' => ['nullable', 'string'],
        ]);

        $product = Product::where('id', $validated['product_id'])
            ->where('status', 'active')
            ->firstOrFail();

        $qtyToAdd = (int) ($validated['quantity'] ?? 1);
        $cart = session('cart', []);
        $currentQty = (int) ($cart[$product->id] ?? 0);
        $nextQty = $currentQty + $qtyToAdd;

        if ($nextQty > $product->stock_daily) {
            return back()->with('error', "Stok {$product->name} tidak mencukupi (tersisa {$product->stock_daily} boks).");
        }

        $cart[$product->id] = $nextQty;
        session(['cart' => $cart]);

        if (($validated['redirect_to'] ?? null) === 'cart') {
            return redirect()->route('cart.index')->with('success', "{$qtyToAdd} boks {$product->name} ditambahkan ke keranjang.");
        }

        return back()->with('success', "{$qtyToAdd} boks {$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:0', 'max:200'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $qty = (int) $validated['quantity'];
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$product->id]);
            session(['cart' => $cart]);

            return redirect()->route('cart.index')->with('success', "{$product->name} dihapus dari keranjang.");
        }

        if ($qty > $product->stock_daily) {
            return redirect()->route('cart.index')->with('error', "Stok {$product->name} tidak mencukupi (tersisa {$product->stock_daily} boks).");
        }

        $cart[$product->id] = $qty;
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', "{$product->name} dihapus dari keranjang.");
    }

    public function applyCrossSell(): RedirectResponse
    {
        $ubiUngu = Product::where('variant', 'ubi_ungu')
            ->where('status', 'active')
            ->first();

        if (! $ubiUngu || $ubiUngu->stock_daily < 1) {
            return redirect()->route('cart.index')->with('error', 'Maaf, stok Bakpia Ubi Ungu sedang habis.');
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$ubiUngu->id] ?? 0);
        if ($currentQty + 1 > $ubiUngu->stock_daily) {
            return redirect()->route('cart.index')->with('error', "Stok {$ubiUngu->name} tidak mencukupi (tersisa {$ubiUngu->stock_daily} boks).");
        }

        $cart[$ubiUngu->id] = $currentQty + 1;
        session([
            'cart' => $cart,
            'cart_cross_sell' => true,
        ]);

        return redirect()->route('cart.index')->with('success', 'Cross-Selling aktif! 1 boks Bakpia Ubi Ungu ditambahkan dengan potongan Rp3.000.');
    }

    public function toggleUpsell(): RedirectResponse
    {
        $next = ! (bool) session('cart_upsell', false);
        session(['cart_upsell' => $next]);

        return redirect()->route('cart.index')->with(
            'success',
            $next
                ? 'Upgrade Paket Hantaran Premium 20 Boks (Gratis Stiker Ucapan) ditambahkan ke catatan pesanan.'
                : 'Opsi stiker ucapan Paket Hantaran dibatalkan.'
        );
    }

    public function applyPromo(Request $request): RedirectResponse
    {
        $code = strtoupper(trim((string) $request->input('promo_code', '')));
        session(['cart_promo_code' => $code]);

        if ($code === '') {
            return redirect()->route('cart.index')->with('success', 'Kode promo/voucher dihapus.');
        }

        $cartItems = $this->checkoutService->hydrateCart(session('cart', []));
        $calc = $this->checkoutService->calculateTotals(
            $cartItems,
            auth()->user(),
            (bool) session('cart_cross_sell', false),
            $code
        );

        if ($calc['codeError']) {
            return redirect()->route('cart.index')->with('error', $calc['codeError']);
        }

        return redirect()->route('cart.index')->with('success', "Kode {$code} berhasil diterapkan ({$calc['appliedCodeLabel']}).");
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:150'],
            'customer_phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,13}$/'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:Transfer Bank,QRIS,Bayar di Toko'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama lengkap pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_phone.regex' => 'Masukkan nomor WhatsApp Indonesia yang valid (contoh: 081234567890).',
            'pickup_date.required' => 'Tanggal ambil / pre-order wajib dipilih.',
            'pickup_date.after_or_equal' => 'Tanggal ambil tidak boleh sebelum hari ini.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
        ]);

        try {
            $order = $this->checkoutService->placeOrder(
                [
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => preg_replace('/[\s\-()]/', '', $validated['customer_phone']),
                    'pickup_date' => $validated['pickup_date'],
                    'payment_method' => $validated['payment_method'],
                    'notes' => $validated['notes'] ?? null,
                    'cross_sell_applied' => (bool) session('cart_cross_sell', false),
                    'upsell_accepted' => (bool) session('cart_upsell', false),
                    'promo_code' => (string) session('cart_promo_code', ''),
                ],
                session('cart', []),
                auth()->user()
            );
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->withInput()->with('error', $e->getMessage());
        }

        // Bersihkan state keranjang setelah transaksi berhasil
        session()->forget(['cart', 'cart_cross_sell', 'cart_upsell', 'cart_promo_code']);
        session()->flash('last_receipt_order_id', $order->id);

        return redirect()
            ->route('orders.receipt', $order->order_code)
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat! Stok boks diperbarui dan Struk Digital telah diterbitkan.");
    }

    public function confirmQris(string $orderCode): RedirectResponse
    {
        $order = DB::transaction(function () use ($orderCode) {
            $order = Order::where('order_code', $orderCode)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_method !== 'QRIS') {
                abort(422, 'Pesanan ini tidak menggunakan pembayaran QRIS.');
            }

            if ($order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
                if ($order->user_id && $order->points_earned > 0 && ! PointTransaction::where('order_id', $order->id)->where('type', 'earn_order')->exists()) {
                    $user = User::whereKey($order->user_id)->lockForUpdate()->firstOrFail();
                    $expiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);
                    $user->increment('points', $order->points_earned);
                    $user->update(['points_expired_at' => $expiry]);
                    PointTransaction::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'type' => 'earn_order',
                        'points' => $order->points_earned,
                        'description' => "Poin transaksi QRIS {$order->order_code}",
                        'expires_at' => $expiry,
                    ]);
                    LoyaltyService::syncUserTier($user->fresh());
                }
            }

            return $order;
        });

        return redirect()->route('orders.receipt', $order->order_code)
            ->with('success', 'Pembayaran QRIS simulasi berhasil dikonfirmasi. Struk digital Anda siap.');
    }

    public function receipt(string $orderCode): View
    {
        $order = Order::with(['items.product', 'user'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return view('storefront.receipt', compact('order'));
    }
}
