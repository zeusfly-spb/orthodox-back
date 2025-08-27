<?php

declare(strict_types=1);

namespace App\Filters\Tour;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\Filters\Filter;

class TourCustomerCountRangeFilter implements Filter
{
    public function __invoke(Builder $query, mixed $value, string $property): void
    {
        if (is_array($value)) {
            $min = $value['min'] ?? null;
            $max = $value['max'] ?? null;

            if ($min === null && $max === null) {
                return;
            }

            $min = abs((int) $min);
            $max = abs((int) $max);

            $query->where(function ($q) use ($min, $max): void {
                $q->whereExists(function ($subQuery) use ($min, $max): void {
                    $subQuery->select(DB::raw(1))
                        ->from('bookings')
                        ->join('booking_customer', 'bookings.id', '=', 'booking_customer.booking_id')
                        ->whereColumn('bookings.tour_id', 'tours.id')
                        ->groupBy('bookings.tour_id');

                    if ($min !== null && $max !== null) {
                        $subQuery->havingRaw('COUNT(DISTINCT booking_customer.customer_id) BETWEEN ? AND ?', [$min, $max]);
                    } elseif ($min !== null) {
                        $subQuery->havingRaw('COUNT(DISTINCT booking_customer.customer_id) >= ?', [$min]);
                    } elseif ($max !== null) {
                        $subQuery->havingRaw('COUNT(DISTINCT booking_customer.customer_id) <= ?', [$max]);
                    }
                });
            });
        }
    }
}
