<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Customer\CustomerStoreRequest;
use App\Http\Resources\Customer\CustomerResource;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(Customer::class)
            ->with(['tourOperator'])
            ->allowedFilters(['firstname', 'lastname', 'email', 'phone'])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(CustomerResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerStoreRequest $request): CustomerResource
    {
        $item = Customer::query()->create($request->validated());

        return new CustomerResource($item);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): CustomerResource
    {
        $item = Customer::query()->with(['bookings.tour', 'tourOperator'])->findOrFail($id);

        return new CustomerResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerStoreRequest $request, string $id): CustomerResource
    {
        $item = Customer::query()->with(['bookings.tour', 'tourOperator'])->findOrFail($id);

        $item->update($request->validated());

        return new CustomerResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $item = Customer::query()->findOrFail($id);

        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
