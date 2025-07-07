<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Tour\TourOperatorStoreRequest;
use App\Http\Resources\PaginatedResourceWrapper;
use App\Http\Resources\Tour\TourOperatorResource;
use App\Models\TourOperator\TourOperator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class TourOperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): PaginatedResourceWrapper
    {
        $collection = QueryBuilder::for(TourOperator::class)
            ->with(['legalRequisite', 'bankAccounts'])
            ->allowedFilters(['name', 'type', 'email', 'phone'])
            ->allowedSorts('id')
            ->defaultSort('-id')
            ->paginate($request->query('per_page', 15));

        return new PaginatedResourceWrapper(TourOperatorResource::collection($collection));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TourOperatorStoreRequest $request): TourOperatorResource
    {
        $item = TourOperator::query()->create($request->validated());

        return new TourOperatorResource($item);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourOperatorResource
    {
        $item = TourOperator::with(['legalRequisite', 'bankAccounts', 'managers', 'counterparties.legalRequisite'])->findOrFail($id);

        return new TourOperatorResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TourOperatorStoreRequest $request, string $id): TourOperatorResource
    {
        $item = TourOperator::query()->findOrFail($id);

        $item->update($request->validated());

        return new TourOperatorResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $item = TourOperator::query()->findOrFail($id);

        $item->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
