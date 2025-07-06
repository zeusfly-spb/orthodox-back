<?php

declare(strict_types=1);

namespace App\Enums;

enum Roles: string
{
    case SYSTEM_ADMIN = 'system_admin';
    case SYSTEM_EDITOR = 'system_editor';
    case TOUR_ADMIN = 'tour_admin';
    case TOUR_MANAGER = 'tour_manager';
    case USER = 'user';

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
