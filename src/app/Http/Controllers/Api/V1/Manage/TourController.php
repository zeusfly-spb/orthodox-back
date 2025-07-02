<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Resources\Tour\TourResource;
use App\Models\Tour\Tour;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $collection = Tour::with([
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
        ])
            ->orderByDesc('id')
            ->paginate(config('app.pagination.per_page'));

        return TourResource::collection($collection);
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
