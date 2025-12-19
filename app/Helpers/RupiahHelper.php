<?php

namespace App\Helpers;

class RupiahHelper
{
    /**
     * Format integer to Rupiah display (Rp 800.000)
     * 
     * @param int|null $value
     * @return string
     */
    public static function formatRupiah(?int $value): string
    {
        if ($value === null || $value === 0) {
            return 'Rp 0';
        }
        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    /**
     * Sanitize input string to integer (remove Rp, dots, spaces, commas)
     * 
     * @param string|null $input
     * @return int
     */
    public static function sanitizeRupiah(?string $input): int
    {
        if (empty($input)) {
            return 0;
        }
        // Remove everything except digits
        $cleaned = preg_replace('/[^0-9]/', '', $input);
        return (int) ($cleaned ?: 0);
    }

    /**
     * Format for input field (800.000 without Rp prefix)
     * 
     * @param int|null $value
     * @return string
     */
    public static function formatRupiahInput(?int $value): string
    {
        if ($value === null || $value === 0) {
            return '';
        }
        return number_format($value, 0, ',', '.');
    }
}
