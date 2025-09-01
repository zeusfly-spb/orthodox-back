<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;

interface TourServiceInterface
{
    public function createOrUpdateModel(array $validData, array $allData, TourOperator $operator, ?Tour $model = null): Tour;

    public function syncDates(Tour $model, ?array $dates, bool $isUpdate = false): void;

    public function syncDays(Tour $model, ?array $days, bool $isUpdate = false): void;

    public function syncPoints(Tour $model, ?array $points, bool $isUpdate = false): void;

    public function syncServices(Tour $model, ?array $services, bool $isUpdate = false): void;

    public function syncParameters(Tour $model, ?array $parameters): void;
}
