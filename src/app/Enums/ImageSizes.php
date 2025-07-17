<?php

declare(strict_types=1);

namespace App\Enums;

enum ImageSizes: string
{
    case THUMB = '240';
    case SMALL = '480';
    case MEDIUM = '960';
    case LARGE = '1440';
    case FHD = '1920';
    case UHD = '3840';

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
