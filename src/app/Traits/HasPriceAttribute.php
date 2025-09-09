<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasPriceAttribute
{
    public function price(): Attribute
    {
        return Attribute::make(
            get: fn (float|int $value): float|int => is_int($value) ? $value / 100 : $value,
            set: fn (float|int $value): float|int => is_float($value) ? $value * 100 : $value,
        );
    }

    public function getAttributesWithPrice(): array
    {
        $attributes = $this->getAttributes();

        if (isset($attributes['price']) && is_int($attributes['price'])) {
            $attributes['price'] /= 100;
        }

        return $attributes;
    }
}
