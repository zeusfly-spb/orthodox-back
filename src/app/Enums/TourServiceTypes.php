<?php

declare(strict_types=1);

namespace App\Enums;

enum TourServiceTypes: string
{
    case TOUR_SERVICE_BASIC_TYPE = 'basic';
    case TOUR_SERVICE_EXTRA_TYPE = 'extra';

    /**
     * @return string[]
     */
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function toArray(): array
    {
        return array_column(self::cases(), 'value', 'name');
    }
}
