<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Tour\Tour;

interface TourServiceInterface
{
    public function syncDates(Tour $model, ?array $dates, bool $isUpdate = false): void;

    public function syncDays(Tour $model, ?array $days, bool $isUpdate = false): void;

    public function syncPoints(Tour $model, ?array $points, bool $isUpdate = false): void;

    public function syncParameters(Tour $model, ?array $parameters): void;
}
