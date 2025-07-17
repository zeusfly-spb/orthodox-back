<?php

declare(strict_types=1);

namespace App\Enums;

enum BookingStatuses: string
{
    case PENDING_STATUS = 'pending';
    case CONFIRMED_STATUS = 'confirmed';
    case CANCELED_STATUS = 'cancelled';
    case COMPLETED_STATUS = 'completed';

    /**
     * @return string[]
     */
    public static function valuesList(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function toArray(): array
    {
        return [
            'pending' => 'Новая',
            'confirmed' => 'В работе',
            'cancelled' => 'Аннулировано',
            'completed' => 'Завершено',
        ];
    }
}
