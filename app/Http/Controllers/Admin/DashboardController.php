<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Lead;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function index(): View
    {
        $stats = [
            'today_orders' => Order::whereDate('order_date', today())->count(),
            'today_revenue' => (int) Order::whereDate('order_date', today())->where('status', '!=', 'dibatalkan')->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'low_stock_count' => Product::where('status', 'active')->where('stock_daily', '<=', 15)->count(),
            'total_stock' => (int) Product::where('status', 'active')->sum('stock_daily'),
            'open_complaints' => Complaint::whereIn('status', ['open', 'pending', 'diproses'])->count(),
            'new_leads' => Lead::where('status', 'new')->count(),
            'total_customers' => User::where('role', 'pelanggan')->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_testimonials' => Testimonial::count(),
            'favorite_product' => Product::query()->withSum('orderItems as sold_boxes', 'quantity')->orderByDesc('sold_boxes')->value('name') ?? 'Belum ada penjualan',
        ];

        $products = Product::where('status', 'active')->orderBy('id')->get();
        $customers = User::where('role', 'pelanggan')->orderBy('name')->get(['id', 'name', 'phone', 'level_member', 'points']);
        $activePromos = PromoCampaign::where('status', 'active')->orderBy('id')->get(['id', 'code', 'title', 'discount_type', 'discount_value', 'min_boxes']);
        $recentOrders = Order::with('items.product')->latest('order_date')->take(6)->get();

        $posProductsPayload = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'variant' => $p->variant,
            'price' => $p->price,
            'stock_daily' => $p->stock_daily,
            'image' => asset($p->image),
        ])->values();

        return view('admin.dashboard', compact(
            'stats',
            'products',
            'customers',
            'activePromos',
            'recentOrders',
            'posProductsPayload'
        ));
    }

    /**
     * Proses Transaksi Kasir POS Digital secara atomik.
     */
    public function storePos(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items_json' => ['required', 'string'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:25'],
            'payment_method' => ['required', 'in:Bayar di Toko,QRIS,Transfer Bank'],
            'paid_amount' => ['nullable', 'integer', 'min:0'],
            'cross_sell_applied' => ['nullable', 'boolean'],
            'promo_code' => ['nullable', 'string', 'max:50'],
        ]);

        $decoded = json_decode($validated['items_json'], true);
        if (! is_array($decoded) || empty($decoded)) {
            return back()->with('error', 'Keranjang Kasir POS masih kosong. Pilih minimal 1 produk.');
        }

        $rawCart = [];
        foreach ($decoded as $row) {
            $pid = (int) ($row['product_id'] ?? 0);
            $qty = (int) ($row['quantity'] ?? 0);
            if ($pid > 0 && $qty > 0) {
                $rawCart[$pid] = ($rawCart[$pid] ?? 0) + $qty;
            }
        }

        if (empty($rawCart)) {
            return back()->with('error', 'Jumlah boks harus minimal 1.');
        }

        try {
            $order = DB::transaction(function () use ($validated, $rawCart) {
                $user = ! empty($validated['user_id'])
                    ? User::where('id', $validated['user_id'])->where('role', 'pelanggan')->lockForUpdate()->first()
                    : null;

                $lockedProducts = Product::whereIn('id', array_keys($rawCart))
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $cartItems = collect();
                foreach ($rawCart as $productId => $qty) {
                    $product = $lockedProducts->get($productId);
                    if (! $product) {
                        throw new RuntimeException('Produk tidak ditemukan atau tidak aktif.');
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

                $calc = $this->checkoutService->calculateTotals(
                    $cartItems,
                    $user,
                    (bool) ($validated['cross_sell_applied'] ?? false),
                    $validated['promo_code'] ?? null
                );

                if ($calc['codeError']) {
                    throw new RuntimeException($calc['codeError']);
                }

                // Validasi pembayaran tunai kurang
                if ($validated['payment_method'] === 'Bayar di Toko') {
                    $paidAmount = (int) ($validated['paid_amount'] ?? 0);
                    if ($paidAmount < $calc['totalAmount']) {
                        throw new RuntimeException('Uang tunai diterima (Rp'.number_format($paidAmount, 0, ',', '.').') kurang dari total bayar (Rp'.number_format($calc['totalAmount'], 0, ',', '.').').');
                    }
                }

                $prefix = 'POS-'.now()->format('Ymd').'-';
                do {
                    $orderCode = $prefix.str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
                } while (Order::where('order_code', $orderCode)->exists());

                $customerName = $user ? $user->name : (trim((string) ($validated['customer_name'] ?? '')) ?: 'Pembeli Toko Langsung');
                $customerPhone = $user ? $user->phone : (trim((string) ($validated['customer_phone'] ?? '')) ?: '081200000000');

                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => $user?->id,
                    'customer_name' => $customerName,
                    'customer_phone' => $customerPhone,
                    'order_type' => 'pos_kasir',
                    'order_date' => now(),
                    'pickup_date' => now()->toDateString(),
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => in_array($validated['payment_method'], ['Bayar di Toko', 'QRIS'], true) ? 'paid' : 'pending',
                    'paid_at' => in_array($validated['payment_method'], ['Bayar di Toko', 'QRIS'], true) ? now() : null,
                    'subtotal' => $calc['subtotal'],
                    'discount_amount' => $calc['totalDiscount'],
                    'total_amount' => $calc['totalAmount'],
                    'points_earned' => $calc['earnedPoints'],
                    'promo_code' => $calc['appliedCode'] ?: null,
                    'status' => 'selesai',
                    'notes' => 'Transaksi langsung Kasir POS Dusun Karanggawang',
                ]);

                foreach ($cartItems as $item) {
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

                if ($user && $calc['earnedPoints'] > 0) {
                    $expiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);
                    $user->points = (int) $user->points + $calc['earnedPoints'];
                    $user->points_expired_at = $expiry;
                    $user->save();

                    PointTransaction::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'type' => 'earn_order',
                        'points' => $calc['earnedPoints'],
                        'description' => "Poin transaksi POS {$order->order_code} (Rp".number_format($order->total_amount, 0, ',', '.').')',
                        'expires_at' => $expiry,
                    ]);

                    LoyaltyService::syncUserTier($user);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('admin.dashboard')->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Transaksi POS {$order->order_code} selesai! Total Rp".number_format($order->total_amount, 0, ',', '.').' — Stok diperbarui.')
            ->with('pos_receipt_code', $order->order_code);
    }
}
