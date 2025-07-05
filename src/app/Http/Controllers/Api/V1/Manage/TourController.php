<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourResource;
use App\Models\Tour\Tour;
use Illuminate\Http\Request;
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
                'tour_type:id,title,slug',
                'tour_transport:id,title,slug',
                'tour_category:id,title,slug',
                'tour_status:id,title,slug',
                'services',
                'dates',
                'days',
                'points.entity',
                'bookings.customer',
                'images',
                'uploads',
            ])->allowedFilters([
                'tour_type.id',
                'tour_type.title',
                'tour_type.slug',
                'tour_transport.id',
                'tour_transport.title',
                'tour_transport.slug',
                'tour_category.id',
                'tour_category.title',
                'tour_category.slug',
                'tour_status.id',
                'tour_status.title',
                'tour_status.slug',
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
            'tour_type:id,title,slug',
            'tour_transport:id,title,slug',
            'tour_category:id,title,slug',
            'tour_status:id,title,slug',
            'services',
            'dates',
            'days',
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
