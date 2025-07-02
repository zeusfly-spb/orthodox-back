<?php

declare(strict_types=1);

namespace App\Enums;

enum GeoTypes: string
{
    case LOCATION_RELATION = 'locatable';
    case AREA_RELATION = 'areable';

    /**
     * @return string[]
     */
    public static function valuesList(): array
    {
        $arr = [];

        foreach (self::cases() as $case) {
            $arr[] = $case->value;
        }

        return $arr;
    }
}
