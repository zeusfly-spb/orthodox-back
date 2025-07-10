<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourResource;
use App\Models\Tour\Tour;
use Illuminate\Http\Request;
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
                'tourType:id,title,slug',
                'tourTransport:id,title,slug',
                'tourCategory:id,title,slug',
                'tourStatus:id,title,slug',
                'services',
                'days.images',
                'dates',
                'points.entity',
                'bookings.customer',
                'images',
                'uploads',
            ])->allowedFilters([
                AllowedFilter::exact('tourType.id'),
                'tourType.title',
                'tourType.slug',
                AllowedFilter::exact('tourTransport.id'),
                'tourTransport.title',
                'tourTransport.slug',
                AllowedFilter::exact('tourCategory.id'),
                'tourCategory.title',
                'tourCategory.slug',
                AllowedFilter::exact('tourStatus.id'),
                'tourStatus.title',
                'tourStatus.slug',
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
            'tourType:id,title,slug',
            'tourTransport:id,title,slug',
            'tourCategory:id,title,slug',
            'tourStatus:id,title,slug',
            'services',
            'days.images',
            'dates',
            'points.entity',
            'bookings.customer',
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
}
