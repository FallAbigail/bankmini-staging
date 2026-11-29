<?php

namespace App\Support;

use Illuminate\Support\Str;

class TextCase
{
    public static function title(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = Str::squish($value);

        return $value === ''
            ? ''
            : mb_convert_case(mb_strtolower($value, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }

    public static function sentence(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return Str::ucfirst(mb_strtolower(Str::squish($value), 'UTF-8'));
    }

    public static function schoolClass(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = mb_strtolower(Str::squish($value), 'UTF-8');

        return match ($value) {
            'x' => 'X',
            'xi' => 'XI',
            'xii' => 'XII',
            default => self::title($value),
        };
    }

    public static function major(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = mb_strtolower(Str::squish($value), 'UTF-8');

        return match ($value) {
            'tjkt1' => 'TJKT 1',
            'tjkt2' => 'TJKT 2',
            'pplg' => 'PPLG',
            'ppllg' => 'PPLLG',
            'akl' => 'AKL',
            'acp' => 'ACP',
            default => self::title($value),
        };
    }
}
