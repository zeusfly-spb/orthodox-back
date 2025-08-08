<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\TourOperator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Tour\TourOperatorStoreRequest;
use App\Http\Resources\Tour\TourOperatorResource;
use App\Models\TourOperator\TourOperator;
use Illuminate\Http\Request;

class TourOperatorIndexController extends Controller
{
    protected const array RELATIONS = [
        'legalRequisite',
        'bankAccounts',
        'managers',
        'uploads',
    ];

    protected const array REQUEST_EXCEPTS = [
        'requisites',
        'latitude',
        'longitude',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): TourOperatorResource
    {
        $model = TourOperator::with(array_filter(static::RELATIONS, static fn ($val): bool => $val !== 'uploads'))->firstOrFail();

        return new TourOperatorResource($model);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TourOperatorStoreRequest $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): TourOperatorResource
    {
        $model = TourOperator::with(static::RELATIONS)->findOrFail($id);

        return new TourOperatorResource($model);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TourOperatorStoreRequest $request): TourOperatorResource
    {
        $model = TourOperator::query()->firstOrFail();

        $model->update($request->validated());

        return new TourOperatorResource($model->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): void
    {
        //
    }
}
