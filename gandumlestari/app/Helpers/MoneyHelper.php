<?php

namespace App\Helpers;

class MoneyHelper
{
    /**
     * Convert input dari satuan ke ribu (multiply 1000)
     * Input: 10 → Output: 10000
     */
    public static function convertToThousands($value)
    {
        if (!$value || !is_numeric($value)) {
            return 0;
        }
        return (int) ($value * 1000);
    }

    /**
     * Convert dari database ke display (divide 1000)
     * Input: 10000 → Output: 10
     */
    public static function convertFromThousands($value)
    {
        if (!$value) {
            return 0;
        }
        return (int) ($value / 1000);
    }

    /**
     * Format untuk display dengan pemisah ribu
     * Input: 10000 → Output: "10.000"
     */
    public static function formatThousands($value)
    {
        if (!$value) {
            return 'Rp 0';
        }
        return 'Rp ' . number_format($value ?? 0, 0, ',', '.');
    }
}
