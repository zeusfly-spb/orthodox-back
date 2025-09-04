<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Enums\BookingStatuses;
use App\Enums\PaymentStatuses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Booking\TourBookingStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourBookingResource;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Tour\Tour;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Booking::class)
            ->with(['tour.dates.tour', 'tour.taxonomies', 'customers'])
            ->allowedFilters([
                AllowedFilter::exact('tour.id'),
                AllowedFilter::exact('customers.id'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('payment_status'),
            ])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(TourBookingResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(TourBookingStoreRequest $request): TourBookingResource
    {
        $validated = $request->validated();

        $booking = DB::transaction(function () use ($validated) {
            $tour = Tour::query()->findOrFail(data_get($validated, 'tour_id'));

            $booking = $tour->bookings()->create(Arr::except($validated, ['customers', 'tour_id']));

            $customers = data_get($validated, 'customers', []);

            static::syncCustomers($customers, $booking);

            return $booking->load('tour.dates.tour', 'customers');
        });

        return new TourBookingResource($booking);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourBookingResource
    {
        $item = Booking::query()->with(['tour.dates.tour', 'tour.taxonomies', 'customers'])->findOrFail($id);

        return new TourBookingResource($item);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(TourBookingStoreRequest $request, string $id): TourBookingResource
    {
        $validated = $request->validated();

        $booking = DB::transaction(function () use ($validated, $id) {
            $booking = Booking::query()->findOrFail($id);

            $booking->update(Arr::except($validated, ['customers', 'tour_id']));

            $customers = data_get($validated, 'customers', []);

            static::syncCustomers($customers, $booking);

            return $booking->load('tour.dates.tour', 'customers');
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

    /**
     * Display available parameters of the resource.
     */
    public function getParameters(Request $request): JsonResponse
    {
        return response()->json([
            'data' => [
                [
                    'title' => 'Статусы заявок',
                    'type' => 'status',
                    'children' => BookingStatuses::toArray(),
                ],
                [
                    'title' => 'Статусы оплаты',
                    'type' => 'payment_status',
                    'children' => PaymentStatuses::toArray(),
                ],
            ],
        ]);
    }

    /**
     * Sync Customers
     */
    protected static function syncCustomers(mixed $customers, Booking $booking): void
    {
        $customerIds = [];

        foreach ($customers as $customerData) {
            /** @var User $user */
            $user = auth()->user();

            $customer = Customer::query()
                ->updateOrCreate(
                    [
                        'firstname' => data_get($customerData, 'firstname'),
                        'lastname' => data_get($customerData, 'lastname'),
                        'patronymic' => data_get($customerData, 'patronymic'),
                        'passport_series' => data_get($customerData, 'passport_series'),
                        'passport_number' => data_get($customerData, 'passport_number'),
                    ],
                    $customerData
                );

            $customerIds[] = $customer->id;
        }

        $booking->customers()->sync($customerIds);
    }
}
