<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Services\LoyaltyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $type = $request->query('tipe', 'all');

        $query = Order::with(['items.product', 'user'])->latest('order_date');

        if (in_array($status, ['pending', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan'], true)) {
            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        if (in_array($type, ['online_preorder', 'pos_kasir'], true)) {
            $query->where('order_type', $type);
        } else {
            $type = 'all';
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'type'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,diproses,siap_diambil,selesai,dibatalkan'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            $order->status = $newStatus;
            $order->save();

            // Jika dibatalkan dari status aktif, kembalikan stok boks
            if ($oldStatus !== 'dibatalkan' && $newStatus === 'dibatalkan') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock_daily', $item->quantity);
                    }
                }
            }

            // Pastikan poin terkredit jika pesanan selesai dan belum pernah dicatat
            if ($newStatus === 'selesai' && $order->user_id && $order->points_earned > 0) {
                $alreadyCredited = PointTransaction::where('order_id', $order->id)
                    ->where('type', 'earn_order')
                    ->exists();

                if (! $alreadyCredited && $order->user) {
                    $expiry = now()->addMonths(LoyaltyService::POINTS_EXPIRY_MONTHS);
                    $order->user->increment('points', $order->points_earned);
                    $order->user->update(['points_expired_at' => $expiry]);

                    PointTransaction::create([
                        'user_id' => $order->user_id,
                        'order_id' => $order->id,
                        'type' => 'earn_order',
                        'points' => $order->points_earned,
                        'description' => "Poin transaksi {$order->order_code} selesai",
                        'expires_at' => $expiry,
                    ]);
                }

                if ($order->user) {
                    LoyaltyService::syncUserTier($order->user->fresh());
                }
            }
        });

        return back()->with('success', "Status pesanan {$order->order_code} berhasil diubah menjadi ".strtoupper(str_replace('_', ' ', $validated['status'])).'.');
    }
}
