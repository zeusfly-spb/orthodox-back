<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatuses: string
{
    case PENDING_STATUS = 'pending';
    case PAID_STATUS = 'paid';
    case PAID_PARTIALLY_STATUS = 'paid_partially';
    case CANCELED_STATUS = 'cancelled';
    case REFUNDED_STATUS = 'refunded';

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
        return [
            'pending' => 'Не оплачено',
            'paid' => 'Оплачено',
            'paid_partially' => 'Частично оплачено',
            'cancelled' => 'Аннулировано',
            'refunded' => 'Возврат',
        ];
    }
}
