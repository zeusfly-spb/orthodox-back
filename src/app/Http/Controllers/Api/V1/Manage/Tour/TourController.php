<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Tour;

use App\Enums\TourTypes;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\TaxonomyResource;
use App\Http\Resources\Tour\TourResource;
use App\Models\ReferenceTaxonomy;
use App\Models\Tour\Tour;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Tour::class)
            ->with([
                'taxonomies',
                'services',
                'days.images',
                'dates',
                'points.entity',
                'bookings.customers',
                'images',
                'uploads',
            ])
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
     */
    public function store(Request $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourResource
    {
        $item = Tour::with([
            'taxonomies',
            'services',
            'days.images',
            'dates',
            'points.entity',
            'bookings.customers',
            'images',
            'uploads',
        ])->findOrFail($id);

        return new TourResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }

    /**
     * Display a listing available parameters of the resource.
     */
    public function getParameters(Request $request): AnonymousResourceCollection
    {
        $collection = ReferenceTaxonomy::query()
            ->with('children')
            ->whereNull('parent_id')
            ->whereIn('type', TourTypes::getValues())
            ->get();

        return TaxonomyResource::collection($collection);
    }
}
