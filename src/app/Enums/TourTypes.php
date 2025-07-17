<?php

declare(strict_types=1);

namespace App\Enums;

enum TourTypes: string
{
    case TOUR_TYPE = 'tourType';
    case TOUR_CATEGORY = 'tourCategory';
    case TOUR_TRANSPORT = 'tourTransport';
    case TOUR_STATUS = 'tourStatus';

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
