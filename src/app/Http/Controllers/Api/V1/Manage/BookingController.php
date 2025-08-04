<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Booking\TourBookingStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourBookingResource;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $validated = $request->validated();
        $customers = data_get($request->validated(), 'customers', []);

        $booking = DB::transaction(function () use ($validated, $customers) {
            $booking = Booking::query()->create([
                'tour_id' => data_get($validated, 'tour_id'),
                'description' => data_get($validated, 'description'),
                'json_attributes' => data_get($validated, 'json_attributes'),
            ]);

            $customerIds = [];
            foreach ($customers as $customerData) {
                /** @var User $user */
                $user = auth()->user();

                $customer = Customer::query()->firstOrCreate(
                    [
                        'firstname' => data_get($customerData, 'firstname'),
                        'lastname' => data_get($customerData, 'lastname'),
                        'passport_series' => data_get($customerData, 'passport_series'),
                        'passport_number' => data_get($customerData, 'passport_number'),
                        'tour_operator_id' => $user->tourOperator->id,
                    ],
                    $customerData
                );

                if (! in_array($customer->id, $customerIds)) {
                    $customerIds[] = $customer->id;
                }
            }

            $booking->customers()->sync($customerIds);

            return $booking->load('customers');
        });

        return new TourBookingResource($booking);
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
        $validated = $request->validated();
        $customers = data_get($request->validated(), 'customers', []);

        $booking = DB::transaction(function () use ($validated, $customers, $id) {
            $booking = Booking::with(['tour', 'customers'])->findOrFail($id);

            // Исключаем customers и id тура
            $booking->update(collect($validated)->except('customers', 'tour_id')->toArray());

            $customerIds = [];
            foreach ($customers as $customerData) {
                /** @var User $user */
                $user = auth()->user();

                $customer = Customer::query()->firstOrCreate(
                    [
                        'firstname' => data_get($customerData, 'firstname'),
                        'lastname' => data_get($customerData, 'lastname'),
                        'passport_series' => data_get($customerData, 'passport_series'),
                        'passport_number' => data_get($customerData, 'passport_number'),
                        'tour_operator_id' => $user->tourOperator->id,
                    ],
                    $customerData
                );

                if (! in_array($customer->id, $customerIds)) {
                    $customerIds[] = $customer->id;
                }
            }

            $booking->customers()->sync($customerIds);

            return $booking->load('customers');
        });

        return new TourBookingResource($booking);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }
}
