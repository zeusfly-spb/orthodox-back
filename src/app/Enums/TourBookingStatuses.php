<?php

declare(strict_types=1);

namespace App\Enums;

enum TourBookingStatuses: string
{
    case PENDING_STATUS = 'pending';
    case CANCELED_STATUS = 'cancelled';
    case CONFIRMED_STATUS = 'confirmed';
    case COMPLETED_STATUS = 'completed';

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
