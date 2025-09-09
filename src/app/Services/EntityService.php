<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\EntityServiceInterface;
use App\Models\Entity\Entity;
use App\Models\TourOperator\TourOperator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class EntityService implements EntityServiceInterface
{
    /**
     * @throws Throwable
     */
    public function createOrUpdateModel(array $validData, array $allData, TourOperator $operator, ?Entity $model = null): Entity
    {
        return DB::transaction(function () use ($validData, $operator, $model) {
            $storeData = Arr::except($validData, Entity::REQUEST_EXCEPTS);

            $model = $model instanceof Entity
                ? tap($model)->update($storeData)
                : $operator->entities()->create($storeData);

            $parameters = Arr::get($validData, 'parameters', []);
            $tags = Arr::get($validData, 'tags', []);
            $requisite = Arr::get($validData, 'requisite', []);
            $lat = Arr::get($validData, 'latitude');
            $lng = Arr::get($validData, 'longitude');

            $this->syncParameters($model, [...$parameters, ...$tags]);

            if ($lat && $lng) {
                $model->storeGeoLocation((float) $lat, (float) $lng);
            }

            $legalName = Arr::get($requisite, 'legal_name', $model->title);
            $model->legalRequisite()->updateOrCreate([], [...$requisite, 'legal_name' => $legalName]);

            return $model->fresh(Entity::RELATIONS);
        });
    }

    /**
     * Sync parameters of the model.
     */
    public function syncParameters(Entity $model, ?array $parameters): void
    {
        if ($parameters === null || $parameters === []) {
            return;
        }

        $model->syncTaxonomies(array_values($parameters));
    }
}
