<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Tour;

use App\Contracts\TourServiceInterface;
use App\Enums\TourTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Tour\TourStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\TaxonomyResource;
use App\Http\Resources\Tour\TourResource;
use App\Models\ReferenceTaxonomy;
use App\Models\Tour\Tour;
use App\Models\User;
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

    public function __construct(private readonly TourServiceInterface $tourService)
    {
        //
    }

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
        return $this->saveTour($request);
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

        return $this->saveTour($request, $model);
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
     * Save tour
     *
     * @throws Throwable
     */
    private function saveTour(TourStoreRequest $request, ?Tour $tour = null): TourResource
    {
        /** @var User $user */
        $user = Auth::user();

        $model = DB::transaction(function () use ($request, $user, $tour) {
            $validated = $request->validated();
            $storeData = Arr::except($validated, static::REQUEST_EXCEPTS);

            if ($tour instanceof Tour) {
                $tour->update($storeData);
                $model = $tour;
            } else {
                $model = $user->tourOperator->tours()->create($storeData);
            }

            $this->tourService->syncDates($model, $request->input('dates'), (bool) $tour);
            $this->tourService->syncDays($model, $request->input('days'), (bool) $tour);
            $this->tourService->syncPoints($model, $request->input('points'), (bool) $tour);
            $this->tourService->syncParameters($model, $request->input('parameters'));

            return $model;
        });

        return new TourResource($model->load(static::RELATIONS));
    }
}
