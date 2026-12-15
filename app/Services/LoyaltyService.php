<?php

namespace App\Services;

use App\Models\User;

class LoyaltyService
{
    public const REGISTRATION_BONUS_POINTS = 20;
    public const REVIEW_BONUS_POINTS = 5;
    public const CROSS_SELL_DISCOUNT_AMOUNT = 3000;
    public const HAJATAN_TIER_DISCOUNT_RATE = 0.10;
    public const POINTS_EXPIRY_MONTHS = 6;

    /**
     * Hitung perolehan poin dari total belanja bersih:
     * Kelipatan Rp10.000 = +10 poin (pembulatan ke bawah).
     */
    public static function calculateEarnedPoints(int $totalAmount): int
    {
        if ($totalAmount <= 0) {
            return 0;
        }

        return (int) (floor($totalAmount / 10000) * 10);
    }

    /**
     * Tentukan level member berdasarkan poin, jumlah transaksi selesai, dan total boks.
     */
    public static function determineMemberTier(int $points, int $completedOrdersCount, int $totalBoxesPurchased): string
    {
        if ($points >= 800 || $totalBoxesPurchased >= 30) {
            return 'platinum';
        }

        if ($points >= 300 || $completedOrdersCount >= 5) {
            return 'gold';
        }

        return 'silver';
    }

    /**
     * Evaluasi dan perbarui level member pengguna secara otomatis.
     */
    public static function syncUserTier(User $user): string
    {
        $completedOrders = $user->orders()->where('status', 'selesai');
        $completedOrdersCount = $completedOrders->count();
        $totalBoxesPurchased = (int) $user->orders()
            ->where('status', 'selesai')
            ->withSum('items', 'quantity')
            ->get()
            ->sum('items_sum_quantity');

        $earnedTotal = (int) $user->pointTransactions()
            ->where('points', '>', 0)
            ->sum('points');

        $effectivePoints = max((int) $user->points, $earnedTotal);
        $newTier = self::determineMemberTier($effectivePoints, $completedOrdersCount, $totalBoxesPurchased);

        if ($user->level_member !== $newTier) {
            $user->update(['level_member' => $newTier]);
        }

        return $newTier;
    }
}
