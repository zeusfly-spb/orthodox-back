<?php

declare(strict_types=1);

namespace App\Enums;

enum EntityChildrenTypes: string
{
    case METROPOLITANATE = 'metropolitanate';
    case DIOCESE = 'diocese';
    case MONASTERY = 'monastery';
    case CHURCH = 'church';
    case SHRINE = 'shrine';
    case ACCOMMODATION = 'accommodation';
    case MEAL = 'meal';
    case TRANSPORT = 'transport';
    case INSURANCE = 'insurance';
    case GUIDE = 'guide';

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
            'metropolitanate' => 'Митрополия',
            'diocese' => 'Епархия',
            'monastery' => 'Монастырь',
            'church' => 'Храм',
            'shrine' => 'Святыня',
            'accommodation' => 'Объект размещения',
            'meal' => 'Пункт питания',
            'transport' => 'Транспортная компания',
            'insurance' => 'Страховая компания',
            'guide' => 'Гид',
        ];
    }
}
