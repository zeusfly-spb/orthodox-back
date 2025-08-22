<?php

declare(strict_types=1);

namespace App\Enums;

enum TaxonomyTypes: string
{
    case CATEGORY = 'category';
    case TAG = 'tag';
    case ENTITY_TYPE = 'entityType';
    case TOUR_TYPE = 'tourType';
    case TOUR_CATEGORY = 'tourCategory';
    case TOUR_TRANSPORT = 'tourTransport';
    case TOUR_STATUS = 'tourStatus';
    case BOOKING_STATUS = 'bookingStatus';
    case PAYMENT_STATUS = 'paymentStatus';

    /**
     * @return string[]
     */
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
