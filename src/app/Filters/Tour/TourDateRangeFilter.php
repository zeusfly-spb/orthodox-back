<?php

declare(strict_types=1);

namespace App\Filters\Tour;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class TourDateRangeFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): void
    {
        if (is_array($value)) {
            $minDate = empty($value['min']) ? null : $value['min'];
            $maxDate = empty($value['max']) ? null : $value['max'];

            if ($minDate === null && $maxDate === null) {
                return;
            }

            $minDate = Carbon::parse($minDate)->toDateString();
            $maxDate = Carbon::parse($maxDate)->toDateString();

            if ($minDate || $maxDate) {
                $query->whereHas('dates', function ($subQuery) use ($minDate, $maxDate): void {
                    if ($minDate && $maxDate) {
                        $subQuery->whereBetween('date', [$minDate, $maxDate]);
                    } elseif ($minDate !== '' && $minDate !== '0') {
                        $subQuery->where('date', '>=', $minDate);
                    } elseif ($maxDate !== '' && $maxDate !== '0') {
                        $subQuery->where('date', '<=', $maxDate);
                    }
                });
            }
        }
    }
}
