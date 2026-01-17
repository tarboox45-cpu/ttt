<?php

namespace App\Services;

use InvalidArgumentException;

class BillingService
{
    public const MONTH_SECONDS = 2592000;

    public const PERIODS = [
        'hour' => 3600,
        'week' => 604800,
        'month' => 2592000,
        '3months' => 7776000,
        '6months' => 15552000,
        'year' => 31536000,
    ];

    public static function periodSeconds(string $key): int
    {
        if (!array_key_exists($key, self::PERIODS)) {
            throw new InvalidArgumentException("Invalid period key: {$key}");
        }

        return self::PERIODS[$key];
    }

    public static function calculateAmount(int $monthPrice, int $periodSeconds): int
    {
        return (int) round($monthPrice * ($periodSeconds / self::MONTH_SECONDS));
    }

    public static function calculateRefund(int $periodPrice, int $periodSeconds, int $remainingSeconds): int
    {
        if ($periodSeconds <= 0 || $periodPrice <= 0 || $remainingSeconds <= 0) {
            return 0;
        }

        return (int) round($periodPrice * ($remainingSeconds / $periodSeconds));
    }

    public static function calculateUpgradeDue(
        int $oldPeriodPrice,
        int $oldPeriodSeconds,
        int $newMonthPrice,
        int $remainingSeconds
    ): int {
        if ($remainingSeconds <= 0) {
            return 0;
        }

        $oldRemainingValue = (int) round($oldPeriodPrice * ($remainingSeconds / $oldPeriodSeconds));
        $newRemainingCost = (int) round($newMonthPrice * ($remainingSeconds / self::MONTH_SECONDS));

        return max(0, $newRemainingCost - $oldRemainingValue);
    }
}
