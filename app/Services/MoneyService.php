<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Currency;

final class MoneyService
{
    /**
     * Convert a decimal amount into minor units.
     */
    public static function toMinor(float|int|string $amount, Currency $currency): int
    {
        return (int) round(
            (float) $amount * (10 ** $currency->minor_units)
        );
    }

    /**
     * Convert minor units back into decimal amount.
     */
    public static function fromMinor(int|float|string $amountMinor, Currency $currency): float
    {
        return (float) $amountMinor / (10 ** $currency->minor_units);
    }
}

