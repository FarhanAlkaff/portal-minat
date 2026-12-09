<?php

namespace App\Services;

class PhoneNormalizer
{
    /**
     * Normalize an Indonesian phone number into E.164 format (+62...).
     * Accepts local (08...), international (628..., +628...), or subscriber-only (8...) input.
     */
    public static function toIndonesianE164(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', trim($raw));
        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . ltrim($digits, '0');
        } elseif (str_starts_with($digits, '620')) {
            $digits = '62' . ltrim(substr($digits, 2), '0');
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        return '+' . $digits;
    }

    /**
     * Normalize an Indonesian phone number for database storage without leading 0 or +62/62
     * (e.g. 081234567890 or +6281234567890 -> 81234567890), because the system prepends 62 automatically.
     */
    public static function toStoredIndonesianSubscriber(?string $raw): ?string
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', trim($raw));
        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        $digits = ltrim($digits, '0');

        return $digits !== '' ? $digits : null;
    }

    /**
     * Extract local subscriber digits (without +62 / 0 prefix) for UI display.
     */
    public static function toLocalSubscriber(?string $raw): string
    {
        return self::toStoredIndonesianSubscriber($raw) ?? '';
    }
}
