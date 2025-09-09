<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasPriceAttribute
{
    public function price(): Attribute
    {
        return Attribute::make(
            get: fn (null|float|int $value): null|float|int => is_int($value) ? $value / 100 : $value,
            set: fn (null|float|int $value): null|float|int => is_float($value) ? $value * 100 : $value,
        );
    }

    public function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): string => number_format($this->price ?? 0, 2, ',', ' '),
        );
    }

    public function getAttributesWithPrice(): array
    {
        $attributes = $this->getAttributes();

        if (isset($attributes['price']) && is_int($attributes['price'])) {
            $attributes['price'] = number_format($attributes['price'] / 100, 2, '.');
        }

        return $attributes;
    }
}
