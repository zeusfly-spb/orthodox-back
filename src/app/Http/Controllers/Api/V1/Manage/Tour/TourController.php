<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Tour;

use App\Contracts\Services\TourInheritanceServiceInterface;
use App\Contracts\Services\TourServiceInterface;
use App\Enums\TourTypes;
use App\Filters\MinMaxRangeFilter;
use App\Filters\Tour\TourCustomerCountRangeFilter;
use App\Filters\Tour\TourDateRangeFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Filter\TourFilterRequest;
use App\Http\Requests\Manage\Tour\TourStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\TaxonomyResource;
use App\Http\Resources\Tour\TourResource;
use App\Models\ReferenceTaxonomy;
use App\Models\Tour\Tour;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class TourController extends Controller
{
    public function __construct(
        private readonly TourServiceInterface $tourService,
        private readonly TourInheritanceServiceInterface $tourInheritanceService,
    ) {
        //
    }

    /**
     * Display a listing of the resource.
     */
    public function index(TourFilterRequest $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Tour::instances()->withCustomersCount())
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

        if ($request->has(Tour::TEMPLATE_KEY)) {
            $template = Tour::templates()->findOrFail($request->input(Tour::TEMPLATE_KEY));

            $model = $this->tourInheritanceService->createModelFromTemplate(
                $template,
                $request->validated(),
                $user->tourOperator
            );

            return new TourResource($model);
        }

        $model = $this->tourService->createOrUpdateModel($request->validated(), $request->all(), $user->tourOperator);

        return new TourResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourResource
    {
        $model = Tour::instances()
            ->with(Tour::RELATIONS)
            ->withCustomersCount()
            ->findOrFail($id);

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

        $model = Tour::instances()->findOrFail($id);

        $model = $this->tourService->createOrUpdateModel($request->validated(), $request->all(), $user->tourOperator, $model);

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
}
