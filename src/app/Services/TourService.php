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

class TourService implements TourServiceInterface
{
    /**
     * Создать или обновить тур
     *
     * @throws Throwable
     */
    public function createOrUpdateTour(array $tourData, array $allData, TourOperator $operator, ?Tour $tour = null): Tour
    {
        return DB::transaction(function () use ($tourData, $allData, $operator, $tour) {
            $storeData = Arr::except($tourData, Tour::REQUEST_EXCEPTS);

            if ($tour instanceof Tour) {
                $tour->update($storeData);
            } else {
                $tour = $operator->tours()->create($storeData);
            }

            $this->syncDates($tour, data_get($allData, 'dates'), (bool) $tour);
            $this->syncDays($tour, data_get($allData, 'days'), (bool) $tour);
            $this->syncPoints($tour, data_get($allData, 'points'), (bool) $tour);
            $this->syncParameters($tour, [
                ...data_get($allData, 'parameters', []),
                ...data_get($allData, 'tags', []),
            ]);

            return $tour->fresh(Tour::RELATIONS);
        });
    }

    /**
     * Создать или обновить даты тура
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
            'date' => $date,
        ], $dates);

        $model->dates()->createManyQuietly($datesData);
    }

    /**
     * Создать или обновить дни тура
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
     * Создать или обновить объекты тура
     */
    public function syncPoints(Tour $model, ?array $points, bool $isUpdate = false): void
    {
        if ($points === null || $points === []) {
            return;
        }

        if ($isUpdate && $model->points()->exists()) {
            $model->points()->delete();
        }

        $pointsData = [];

        foreach ($points as $index => $point) {
            $time = data_get($point, 'time');

            $pointsData[] = [
                'entity_id' => data_get($point, 'entity_id'),
                'title' => data_get($point, 'title'),
                'description' => data_get($point, 'description'),
                'time' => $time ? Carbon::parse($time)->toTimeString() : null,
                'order_column' => $index + 1,
            ];
        }

        $model->points()->createManyQuietly($pointsData);
    }

    /**
     * Sync parameters of the resource.
     */
    public function syncParameters(Tour $model, ?array $parameters): void
    {
        if ($parameters === null || $parameters === []) {
            return;
        }

        $model->syncTaxonomies(array_values($parameters));
    }
}
