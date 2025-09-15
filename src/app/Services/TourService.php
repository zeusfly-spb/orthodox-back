<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\TourServiceInterface;
use App\Models\Tour\Tour;
use App\Models\TourOperator\TourOperator;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;

readonly class TourService implements TourServiceInterface
{
    /**
     * Создать или обновить тур
     *
     * @throws Throwable
     */
    public function createOrUpdateModel(array $validData, array $allData, TourOperator $operator, ?Tour $model = null): Tour
    {
        return DB::transaction(function () use ($validData, $allData, $operator, $model) {
            $storeData = Arr::except($validData, Tour::REQUEST_EXCEPTS);

            $model = $model instanceof Tour
                ? tap($model)->update($storeData)
                : $operator->tours()->create($storeData);

            // $this->syncDates($model, data_get($validData, 'dates'), (bool) $model);
            $this->syncDays($model, data_get($allData, 'days'), (bool) $model);
            $this->syncEntities($model, data_get($allData, 'entities'), (bool) $model);
            $this->syncPoints($model, data_get($allData, 'points'), (bool) $model);
            $this->syncServices($model, data_get($allData, 'services'), (bool) $model);
            $this->syncParameters($model, [
                ...data_get($allData, 'parameters', []),
                ...data_get($allData, 'tags', []),
            ]);

            $notes = data_get($allData, 'notes', []);
            if (! empty($notes)) {
                $model->syncNotes($notes);
            }

            return $model->fresh(Tour::RELATIONS);
        });
    }

    /**
     * Sync dates of the model.
     */
    public function syncDates(Tour $model, ?array $dates, bool $isUpdate = false): void
    {
        if ($dates === null || $dates === []) {
            return;
        }

        if ($isUpdate && $model->dates()->exists()) {
            $model->dates()->delete();
        }

        $datesData = array_map(fn ($date): array => [
            'datetime' => $date,
            'date' => data_get($date, 'date') ?? data_get(explode(' ', (string) $date), 0),
            'time' => data_get($date, 'time') ?? data_get(explode(' ', (string) $date), 1),
            'seats' => data_get($date, 'seats'),
        ], $dates);

        $model->dates()->createManyQuietly($datesData);
    }

    /**
     * Sync days of the model.
     */
    public function syncDays(Tour $model, ?array $days, bool $isUpdate = false): void
    {
        if ($days === null || $days === []) {
            return;
        }

        if ($isUpdate && $model->days()->exists()) {
            $model->days()->delete();
        }

        $daysData = [];

        foreach ($days as $index => $day) {
            $daysData[] = [
                'title' => data_get($day, 'title'),
                'description' => data_get($day, 'description'),
                'order_column' => $index + 1,
            ];
        }

        $model->days()->createManyQuietly($daysData);
    }

    /**
     * Sync entities of the model.
     */
    public function syncEntities(Tour $model, ?array $data, bool $isUpdate = false): void
    {
        if ($data === null || $data === []) {
            return;
        }

        if ($isUpdate && $model->entities()->exists()) {
            $model->entities()->delete();
        }

        $storeData = [];

        foreach ($data as $index => $item) {
            $storeData[] = [
                'entity_id' => data_get($item, 'entity_id'),
                'order_column' => $index + 1,
            ];
        }

        $model->entities()->createManyQuietly($storeData);
    }

    /**
     * Sync points of the model.
     */
    public function syncPoints(Tour $model, ?array $points, bool $isUpdate = false): void
    {
        if ($points === null || $points === []) {
            return;
        }

        if ($isUpdate && $model->pointsRelation()->exists()) {
            // Delete one by one for removing relations properly
            $model->pointsRelation->each(fn ($point) => $point->delete());
        }

        $pointsData = [];

        foreach ($points as $index => $point) {
            $date = data_get($point, 'date');
            $time = data_get($point, 'time');
            $lat = data_get($point, 'latitude');
            $lng = data_get($point, 'longitude');

            $pointData = [
                'entity_id' => data_get($point, 'entity_id'),
                'title' => data_get($point, 'title'),
                'description' => data_get($point, 'description'),
                'address' => data_get($point, 'address'),
                'date' => $date ? Carbon::parse($date)->toDateString() : null,
                'time' => $time ? Carbon::parse($time)->toTimeString() : null,
                'order_column' => $index + 1,
            ];

            if ($lat && $lng) {
                $newPoint = $model->points()->createQuietly($pointData);
                $newPoint->storeGeoLocation((float) $lat, (float) $lng);

                continue;
            }

            $pointsData[] = $pointData;
        }

        $model->points()->createManyQuietly($pointsData);
    }

    /**
     * Sync services of the model.
     */
    public function syncServices(Tour $model, ?array $services, bool $isUpdate = false): void
    {
        if ($services === null || $services === []) {
            return;
        }

        if ($isUpdate && $model->services()->exists()) {
            $model->services()->delete();
        }

        $servicesData = [];

        foreach ($services as $service) {
            $serviceData = [
                'uuid' => data_get($service, 'uuid'),
                'title' => data_get($service, 'title'),
                'description' => data_get($service, 'description'),
                'type' => data_get($service, 'type'),
                'price' => data_get($service, 'price'),
                'is_active' => data_get($service, 'is_active', true),
                'entity_id' => data_get($service, 'entity_id') ?? data_get($service, 'entity'),
            ];

            $servicesData[] = $serviceData;
        }

        $model->services()->createManyQuietly($servicesData);
    }

    /**
     * Sync parameters of the model.
     */
    public function syncParameters(Tour $model, ?array $parameters): void
    {
        if ($parameters === null || $parameters === []) {
            return;
        }

        $model->syncTaxonomies(array_values($parameters));
    }
}
