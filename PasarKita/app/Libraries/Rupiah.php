<?php

declare(strict_types=1);

namespace App\Libraries;

use DomainException;

final class Rupiah
{
    public static function minor(string|int|float $amount): int
    {
        $text = trim((string) $amount);
        if (preg_match('/\A(\d+)(?:\.(\d{1,2}))?\z/', $text, $match) !== 1) {
            throw new DomainException('Format nominal tidak valid.');
        }

        $whole = (int) $match[1];
        $frac = str_pad($match[2] ?? '', 2, '0');

        return $whole * 100 + (int) $frac;
    }

    public static function decimal(int $minor): string
    {
        $whole = intdiv($minor, 100);
        $frac = abs($minor % 100);

        return $whole . '.' . str_pad((string) $frac, 2, '0', STR_PAD_LEFT);
    }

    public static function format(string|int|float $amount): string
    {
        return self::formatMinor(self::minor((string) $amount));
    }

    public static function formatMinor(int $minor): string
    {
        $whole = intdiv($minor, 100);

        return 'Rp ' . number_format($whole, 0, ',', '.');
    }

    public static function line(int $unitMinor, int $quantity): int
    {
        return $unitMinor * $quantity;
    }

    public static function sum(int $a, int $b): int
    {
        return $a + $b;
    }
}
