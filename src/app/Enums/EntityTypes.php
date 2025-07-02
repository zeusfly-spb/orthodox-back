<?php

declare(strict_types=1);

namespace App\Enums;

enum EntityTypes: string
{
    case METROPOLITANATE = 'metropolitanate';
    case DIOCESE = 'diocese';
    case MONASTERY = 'monastery';
    case CHURCH = 'church';
    case SHRINE = 'shrine';
    case ACCOMMODATION = 'accommodation';
    case FOOD = 'food';
    case TRANSPORT = 'transport';
    case GUIDE = 'guide';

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
            'metropolitanate' => 'Митрополия',
            'diocese' => 'Епархия',
            'monastery' => 'Монастырь',
            'church' => 'Храм',
            'shrine' => 'Святыня',
            'accommodation' => 'Объект размещения',
            'food' => 'Пункт питания',
            'transport' => 'Транспортная компания',
            'guide' => 'Гид',
        ];
    }
}
