<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Entity\Entity;
use App\Models\TourOperator\TourOperator;

interface EntityServiceInterface
{
    public function createOrUpdateModel(array $validData, array $allData, TourOperator $operator, ?Entity $model = null): Entity;

    public function syncParameters(Entity $model, ?array $parameters): void;
}
