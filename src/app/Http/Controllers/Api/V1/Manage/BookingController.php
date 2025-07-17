<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Booking\TourBookingStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourBookingResource;
use App\Models\Booking;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Booking::class)
            ->with(['tour', 'customers'])
            ->allowedFilters([
                AllowedFilter::exact('tour.id'),
            ])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(TourBookingResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TourBookingStoreRequest $request): TourBookingResource
    {
        $item = Booking::query()->create($request->validated());

        return new TourBookingResource($item);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourBookingResource
    {
        $item = Booking::query()->with(['tour', 'customers'])->findOrFail($id);

        return new TourBookingResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TourBookingStoreRequest $request, string $id): TourBookingResource
    {
        $item = Booking::query()->with(['tour', 'customers'])->findOrFail($id);

        $item->update($request->validated());

        return new TourBookingResource($item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }
}
