<?php

namespace App\Helpers;

class PhoneHelper
{
    /**
     * Normalize an Indonesian phone number to standard format (e.g., 08xxxxxxxxx).
     */
    public static function normalize(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        // 1. Strip all non-numeric characters
        $digits = preg_replace('/\D+/', '', $phone);

        // 2. Normalize 62 prefix to 0
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0'.$digits;
        }

        return $digits;
    }

    /**
     * Compare two phone numbers for equality after normalization.
     */
    public static function matches(?string $phoneA, ?string $phoneB): bool
    {
        $normalizedA = self::normalize($phoneA);
        $normalizedB = self::normalize($phoneB);

        if ($normalizedA === '' || $normalizedB === '') {
            return false;
        }

        return $normalizedA === $normalizedB;
    }
}
