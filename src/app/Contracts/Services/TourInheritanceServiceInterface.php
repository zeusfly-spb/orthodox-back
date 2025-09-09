<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;

interface TourInheritanceServiceInterface
{
    public function createModelFromTemplate(Tour $template, array $validData, TourOperator $operator): Tour;

    public function copyRelations(Tour $template, Tour $model): void;
}
