<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Lead;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCampaign;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildAnalyticsData($request);

        return view('owner.dashboard', $data);
    }

    public function exportPdf(Request $request): View
    {
        $data = $this->buildAnalyticsData($request);

        return view('owner.report-pdf', $data);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildAnalyticsData($request);
        $orders = $data['orders'];
        $filename = 'laporan-ecrm-bakpia-bulek-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Pelanggan', 'No WA', 'Kanal', 'Metode Bayar', 'Total Boks', 'Subtotal (Rp)', 'Diskon (Rp)', 'Total Bayar (Rp)', 'Poin', 'Status']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_code,
                    $order->order_date?->format('Y-m-d H:i'),
                    $order->customer_name,
                    $order->customer_phone,
                    $order->order_type === 'pos_kasir' ? 'POS Kasir' : 'Online Pre-Order',
                    $order->payment_method,
                    $order->items->sum('quantity'),
                    $order->subtotal,
                    $order->discount_amount,
                    $order->total_amount,
                    $order->points_earned,
                    $order->status,
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildAnalyticsData(Request $request): array
    {
        $preset = $request->query('periode', 'all');
        $startDate = $request->query('dari');
        $endDate = $request->query('sampai');

        $from = null;
        $to = null;

        if ($startDate || $endDate) {
            $preset = 'custom';
            $from = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
            $to = $endDate ? Carbon::parse($endDate)->endOfDay() : null;
        } elseif ($preset === '7d') {
            $from = now()->subDays(7)->startOfDay();
            $to = now()->endOfDay();
        } elseif ($preset === '30d') {
            $from = now()->subDays(30)->startOfDay();
            $to = now()->endOfDay();
        }

        $ordersQuery = Order::with(['items.product', 'user'])
            ->where('status', '!=', 'dibatalkan');

        if ($from) {
            $ordersQuery->where('order_date', '>=', $from);
        }
        if ($to) {
            $ordersQuery->where('order_date', '<=', $to);
        }

        $orders = $ordersQuery->orderBy('order_date')->get();

        $totalRevenue = (int) $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $averageOrderValue = $totalOrders > 0 ? (int) round($totalRevenue / $totalOrders) : 0;

        $totalBoxes = 0;
        $kacangHijauBoxes = 0;
        $ubiUnguBoxes = 0;
        $bundlingBoxes = 0;

        $buyerCounts = [];
        $trendMap = [];

        foreach ($orders as $order) {
            $buyerKey = $order->user_id ? 'u:'.$order->user_id : 'p:'.$order->customer_phone;
            $buyerCounts[$buyerKey] = ($buyerCounts[$buyerKey] ?? 0) + 1;

            $orderBoxes = 0;
            foreach ($order->items as $item) {
                $qty = (int) $item->quantity;
                $totalBoxes += $qty;
                $orderBoxes += $qty;
                $variant = $item->product?->variant;
                if ($variant === 'kacang_hijau') {
                    $kacangHijauBoxes += $qty;
                } elseif ($variant === 'ubi_ungu') {
                    $ubiUnguBoxes += $qty;
                } else {
                    $bundlingBoxes += $qty;
                }
            }

            $bucketLabel = $order->order_date?->translatedFormat('d M') ?? 'Lainnya';
            if (! isset($trendMap[$bucketLabel])) {
                $trendMap[$bucketLabel] = ['label' => $bucketLabel, 'revenue' => 0, 'boxes' => 0, 'orders' => 0];
            }
            $trendMap[$bucketLabel]['revenue'] += (int) $order->total_amount;
            $trendMap[$bucketLabel]['boxes'] += $orderBoxes;
            $trendMap[$bucketLabel]['orders'] += 1;
        }

        $uniqueBuyers = count($buyerCounts);
        $repeatBuyers = count(array_filter($buyerCounts, fn ($cnt) => $cnt >= 2));
        $repeatOrderRate = $uniqueBuyers > 0 ? (int) round(($repeatBuyers / $uniqueBuyers) * 100) : 0;

        $newCustomersQuery = User::where('role', 'pelanggan');
        if ($from) {
            $newCustomersQuery->where('created_at', '>=', $from);
        }
        if ($to) {
            $newCustomersQuery->where('created_at', '<=', $to);
        }
        $newCustomersCount = $newCustomersQuery->count();
        $totalCustomers = User::where('role', 'pelanggan')->count();
        $totalLeads = Lead::count();

        $avgRating = round((float) (Testimonial::where('is_approved', true)->avg('rating') ?: 4.9), 2);
        $totalComplaints = Complaint::count();
        $resolvedComplaints = Complaint::where('status', 'selesai')->count();
        $resolutionRate = $totalComplaints > 0 ? (int) round(($resolvedComplaints / $totalComplaints) * 100) : 100;

        $campaigns = PromoCampaign::orderByDesc('delivered_count')->get();

        $totalVariantBoxes = max(1, $kacangHijauBoxes + $ubiUnguBoxes + $bundlingBoxes);
        $khPct = (int) round(($kacangHijauBoxes / $totalVariantBoxes) * 100);
        $uuPct = (int) round(($ubiUnguBoxes / $totalVariantBoxes) * 100);
        $pktPct = max(0, 100 - $khPct - $uuPct);

        return [
            'preset' => $preset,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'orders' => $orders,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'averageOrderValue' => $averageOrderValue,
            'totalBoxes' => $totalBoxes,
            'kacangHijauBoxes' => $kacangHijauBoxes,
            'ubiUnguBoxes' => $ubiUnguBoxes,
            'bundlingBoxes' => $bundlingBoxes,
            'khPct' => $khPct,
            'uuPct' => $uuPct,
            'pktPct' => $pktPct,
            'newCustomersCount' => $newCustomersCount,
            'totalCustomers' => $totalCustomers,
            'totalLeads' => $totalLeads,
            'repeatOrderRate' => $repeatOrderRate,
            'avgRating' => $avgRating,
            'totalComplaints' => $totalComplaints,
            'resolvedComplaints' => $resolvedComplaints,
            'resolutionRate' => $resolutionRate,
            'trendSeries' => array_values($trendMap),
            'campaigns' => $campaigns,
            'campaignChartPayload' => $campaigns->map(fn ($c) => [
                'code' => $c->code,
                'delivered' => $c->delivered_count,
                'opened' => $c->opened_count,
                'clicked' => $c->clicked_count,
            ])->values()->all(),
        ];
    }
}
