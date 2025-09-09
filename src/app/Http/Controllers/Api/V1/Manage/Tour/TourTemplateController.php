<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Tour;

use App\Contracts\Services\TourServiceInterface;
use App\Filters\MinMaxRangeFilter;
use App\Filters\Tour\TourCustomerCountRangeFilter;
use App\Filters\Tour\TourDateRangeFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Filter\TourFilterRequest;
use App\Http\Requests\Manage\Tour\TourStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourResource;
use App\Models\Tour\Tour;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class TourTemplateController extends Controller
{
    public function __construct(
        private readonly TourServiceInterface $tourService,
    ) {
        //
    }

    /**
     * Display a listing of the resource.
     */
    public function index(TourFilterRequest $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Tour::templates())
            ->with(array_filter(Tour::RELATIONS, static fn (string $val): bool => ! in_array($val, ['bookings.customers', 'parent'])))
            ->allowedFilters([
                AllowedFilter::exact('tourType.id'),
                AllowedFilter::partial('tourType.title'),
                AllowedFilter::exact('tourType.slug'),
                AllowedFilter::exact('tourTransport.id'),
                AllowedFilter::partial('tourTransport.title'),
                AllowedFilter::exact('tourTransport.slug'),
                AllowedFilter::exact('tourCategory.id'),
                AllowedFilter::partial('tourCategory.title'),
                AllowedFilter::exact('tourCategory.slug'),
                AllowedFilter::exact('tourStatus.id'),
                AllowedFilter::partial('tourStatus.title'),
                AllowedFilter::exact('tourStatus.slug'),
                AllowedFilter::exact('tags.slug'),
                AllowedFilter::custom('price', new MinMaxRangeFilter),
                AllowedFilter::custom('duration', new MinMaxRangeFilter),
                AllowedFilter::custom('customers', new TourCustomerCountRangeFilter),
                AllowedFilter::custom('dates', new TourDateRangeFilter),
                'title',
                'route',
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

        $validData = [...$request->validated(), ...[Tour::TEMPLATE_KEY => null, 'is_template' => true]];

        $model = $this->tourService->createOrUpdateModel($validData, $request->all(), $user->tourOperator);

        return new TourResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourResource
    {
        $model = Tour::templates()->with(Tour::RELATIONS)->findOrFail($id);

        return new TourResource($model);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(TourStoreRequest $request, string $id): TourResource
    {
        /** @var User $user */
        $user = Auth::user();

        $model = Tour::templates()->findOrFail($id);

        $validData = [...$request->validated(), ...[Tour::TEMPLATE_KEY => null, 'is_template' => true]];

        $model = $this->tourService->createOrUpdateModel($validData, $request->all(), $user->tourOperator, $model);

        return new TourResource($model);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }

    /**
     * Get children instances of template.
     */
    public function children(string $id): PaginatedResourceWrapper
    {
        $template = Tour::templates()->findOrFail($id);

        $collection = QueryBuilder::for($template->children())
            ->with(Tour::RELATIONS)
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate();

        return new PaginatedResourceWrapper(TourResource::collection($collection));
    }
}
