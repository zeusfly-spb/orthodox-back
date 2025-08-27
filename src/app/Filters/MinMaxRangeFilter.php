<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class MinMaxRangeFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): void
    {
        if (is_array($value)) {
            $min = isset($value['min']) ? abs((int) $value['min']) : null;
            $max = isset($value['max']) ? abs((int) $value['max']) : null;

            if ($min !== null && $max !== null) {
                $query->whereBetween($property, [$min, $max]);
            } elseif ($min !== null) {
                $query->where($property, '>=', $min);
            } elseif ($max !== null) {
                $query->where($property, '<=', $max);
            }
        }
    }
}
