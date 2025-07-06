<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Support\Str;

class FormatHelper
{
    public static function getGender(?string $gender): ?string
    {
        if (! is_null($gender)) {
            $gender = Str::lower(static::removePunctuation($gender));
        }

        if (Str::contains($gender, 'муж') || Str::startsWith($gender, 'м')) {
            $gender = 'male';
        }

        if (Str::contains($gender, 'жен') || Str::startsWith($gender, 'ж')) {
            return 'female';
        }

        return $gender;
    }

    public static function removePunctuation(string $string): string
    {
        return preg_replace('/[\p{P}\p{S}]+/u', '', $string);
    }

    protected static function onlyDigits(?string $number): array|string|null
    {
        return preg_replace('/\D/', '', (string) $number);
    }
}
