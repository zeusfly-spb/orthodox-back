<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\Partners;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\CounterParty\CounterPartyStoreRequest;
use App\Http\Resources\CounterParty\CounterPartyResource;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Models\CounterParty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class CounterPartyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(CounterParty::class)
            ->with(['legalRequisite', 'bankAccounts', 'tourOperator.legalRequisite'])
            ->allowedFilters(['name', 'email', 'phone'])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(CounterPartyResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CounterPartyStoreRequest $request): CounterPartyResource
    {
        $item = CounterParty::query()->create($request->validated());

        return new CounterPartyResource($item);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): CounterPartyResource
    {
        $item = CounterParty::query()->with(['legalRequisite', 'bankAccounts', 'tourOperator.legalRequisite'])->findOrFail($id);

        return new CounterPartyResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CounterPartyStoreRequest $request, string $id): CounterPartyResource
    {
        $item = CounterParty::query()->findOrFail($id);

        $item->update($request->validated());

        return new CounterPartyResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $item = CounterParty::query()->findOrFail($id);

        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
