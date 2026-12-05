<?php

namespace App\Support;


class Phone
{
    /** A valid Bangladeshi mobile number after normalising. */
    public const PATTERN = '/^01[3-9]\d{8}$/';

    /** "+880 1712-345678" becomes "01712345678". */
    public static function normalize(?string $value): ?string
    {
        $value = preg_replace('/[\s-]/', '', (string) $value);

        return $value === '' ? null : preg_replace('/^\+?88(?=01)/', '', $value);
    }
}
