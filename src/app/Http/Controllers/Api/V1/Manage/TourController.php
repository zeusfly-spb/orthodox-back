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
                'tourType:id,name',
                'tourTransport:id,name',
                'tourCategory:id,name',
                'tourStatus:id,name',
                'services',
                'dates',
                'days',
                'points.entity',
                'bookings',
                'customers',
                'images',
                'uploads',
            ])->allowedFilters(['title', 'route', 'duration', 'price', 'seats'])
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
            'tourType:id,name',
            'tourTransport:id,name',
            'tourCategory:id,name',
            'tourStatus:id,name',
            'services',
            'dates',
            'days',
            'points.entity',
            'bookings',
            'customers',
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
