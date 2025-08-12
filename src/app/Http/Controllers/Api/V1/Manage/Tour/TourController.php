<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Tour;

use App\Enums\TourTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Tour\TourStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\TaxonomyResource;
use App\Http\Resources\Tour\TourResource;
use App\Models\ReferenceTaxonomy;
use App\Models\Tour\Tour;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class TourController extends Controller
{
    protected const array RELATIONS = [
        'taxonomies',
        'services',
        'days.images',
        'dates.tour',
        'points.entity.geoLocation',
        'bookings.customers',
        'images',
        'uploads',
    ];

    protected const array REQUEST_EXCEPTS = [
        'dates',
        'days',
        'points',
        'parameters',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Tour::class)
            ->with(array_filter(static::RELATIONS, static fn ($val): bool => $val !== 'bookings.customers'))
            ->allowedFilters([
                AllowedFilter::exact('tourType.id'),
                AllowedFilter::partial('tourType.title'),
                AllowedFilter::partial('tourType.slug'),
                AllowedFilter::exact('tourTransport.id'),
                AllowedFilter::partial('tourTransport.title'),
                AllowedFilter::partial('tourTransport.slug'),
                AllowedFilter::exact('tourCategory.id'),
                AllowedFilter::partial('tourCategory.title'),
                AllowedFilter::partial('tourCategory.slug'),
                AllowedFilter::exact('tourStatus.id'),
                AllowedFilter::partial('tourStatus.title'),
                AllowedFilter::partial('tourStatus.slug'),
                'title',
                'route',
                'duration',
                'price',
                'seats',
            ])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(TourResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(TourStoreRequest $request): TourResource
    {
        /** @var User $user */
        $user = Auth::user();
        $modelId = null;

        DB::transaction(function () use ($request, $user, &$modelId): void {
            $validated = $request->validated();
            $storeData = Arr::except($validated, static::REQUEST_EXCEPTS);

            /** @var Tour $model */
            $model = $user->tourOperator->tours()->create($storeData);

            $this->syncDates($model, $request->input('dates'));
            $this->syncDays($model, $request->input('days'));
            $this->syncPoints($model, $request->input('points'));
            $this->syncParameters($model, $request->input('parameters'));
            $modelId = $model->getKey();
        });

        $freshModel = Tour::with(static::RELATIONS)->findOrFail($modelId);

        return new TourResource($freshModel);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourResource
    {
        $model = Tour::with(static::RELATIONS)->findOrFail($id);

        return new TourResource($model);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(TourStoreRequest $request, string $id): TourResource
    {
        $model = Tour::query()->findOrFail($id);

        DB::transaction(function () use ($request, $model): void {
            $validated = $request->validated();
            $storeData = Arr::except($validated, static::REQUEST_EXCEPTS);

            $model->update($storeData);

            $this->syncDates($model, $request->input('dates'), true);
            $this->syncDays($model, $request->input('days'), true);
            $this->syncPoints($model, $request->input('points'));
            $this->syncParameters($model, $request->input('parameters'));
        });

        $freshModel = Tour::with(static::RELATIONS)->find($model->getKey());

        return new TourResource($freshModel);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }

    /**
     * Display available parameters of the resource.
     */
    public function getParameters(Request $request): AnonymousResourceCollection
    {
        $collection = ReferenceTaxonomy::query()
            ->with('children', fn ($query) => $query->orderBy('title'))
            ->whereNull('parent_id')
            ->whereIn('type', TourTypes::getValues())
            ->get();

        return TaxonomyResource::collection($collection);
    }

    /**
     * Sync parameters of the resource.
     */
    protected function syncParameters(Tour $model, ?array $parameters): void
    {
        if ($parameters === null || $parameters === []) {
            return;
        }

        $model->syncTaxonomies(array_values($parameters));
    }

    /**
     * Создать или обновить даты тура
     */
    protected function syncDates(Tour $tour, ?array $dates, bool $isUpdate = false): void
    {
        if ($dates === null || $dates === []) {
            return;
        }

        if ($isUpdate && $tour->dates()->exists()) {
            $tour->dates()->delete();
        }

        $datesData = array_map(fn ($date): array => [
            'date' => $date,
        ], $dates);

        $tour->dates()->createManyQuietly($datesData);
    }

    /**
     * Создать или обновить дни тура
     */
    protected function syncDays(Tour $tour, ?array $days, bool $isUpdate = false): void
    {
        if ($days === null || $days === []) {
            return;
        }

        if ($isUpdate && $tour->days()->exists()) {
            $tour->days()->delete();
        }

        $daysData = [];

        foreach ($days as $index => $day) {
            $daysData[] = [
                'title' => data_get($day, 'title'),
                'description' => data_get($day, 'description'),
                'order_column' => $index + 1,
            ];
        }

        $tour->days()->createManyQuietly($daysData);
    }

    /**
     * Создать или обновить объекты тура
     */
    protected function syncPoints(Tour $tour, ?array $points): void
    {
        if ($points === null || $points === []) {
            return;
        }

        if ($tour->points()->exists()) {
            $tour->points()->delete();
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

        $tour->points()->createManyQuietly($pointsData);
    }
}
