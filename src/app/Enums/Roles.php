<?php

declare(strict_types=1);

namespace App\Enums;

enum Roles: string
{
    case SYSTEM_ADMIN = 'system_admin';
    case SYSTEM_MODERATOR = 'system_moderator';
    case TOUR_ADMIN = 'tour_admin';
    case TOUR_MANAGER = 'tour_manager';
    case USER = 'user';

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
