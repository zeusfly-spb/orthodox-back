<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatuses: string
{
    case PENDING_STATUS = 'pending';
    case PAID_STATUS = 'paid';
    case CANCELED_STATUS = 'cancelled';
    case REFUNDED_STATUS = 'refunded';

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

    /**
     * @return string[]
     */
    public static function getTranslationsList(): array
    {
        return [
            'pending' => 'Не оплачено',
            'paid' => 'Оплачено',
            'cancelled' => 'Аннулировано',
            'refunded' => 'Возвращено',
        ];
    }
}
