<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Tour\TourOperatorStoreRequest;
use App\Http\Resources\Tour\TourOperatorResource;
use App\Models\TourOperator\TourOperator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourOperatorIndexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): TourOperatorResource
    {
        $item = TourOperator::with(['legalRequisite', 'bankAccounts', 'managers'])->firstOrFail();

        return new TourOperatorResource($item);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TourOperatorStoreRequest $request): TourOperatorResource
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourOperatorResource
    {
        $item = TourOperator::with(['legalRequisite', 'bankAccounts', 'managers'])->findOrFail($id);

        return new TourOperatorResource($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TourOperatorStoreRequest $request): TourOperatorResource
    {
        $item = TourOperator::query()->firstOrFail();

        $item->update($request->validated());

        return new TourOperatorResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        //
    }
}
