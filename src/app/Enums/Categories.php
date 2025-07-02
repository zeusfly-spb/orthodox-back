<?php

declare(strict_types=1);

namespace App\Enums;

enum Categories: string
{
    case METROPOLITANATE = 'metropolitanate';
    case DIOCESE = 'diocese';
    case MONASTERY = 'monastery';
    case CHURCH = 'church';
    case SHRINE = 'shrine';
    case ACCOMMODATION = 'accommodation';
    case FOOD = 'food';
    case TRANSPORT = 'transport';
    case GUIDE = 'guide';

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
