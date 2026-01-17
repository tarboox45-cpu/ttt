<?php

namespace App\Services\Billing;

class BillingPeriod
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

    public static function secondsFor(string $periodKey): int
    {
        return self::PERIODS[$periodKey] ?? self::MONTH_SECONDS;
    }

    public static function amountForPeriod(int $monthPrice, string $periodKey): int
    {
        $seconds = self::secondsFor($periodKey);
        return (int) round($monthPrice * ($seconds / self::MONTH_SECONDS));
    }
}
