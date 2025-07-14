<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Tour\TourOperatorStoreRequest;
use App\Http\Resources\Tour\TourOperatorResource;
use App\Http\Resources\User\UserResource;
use App\Models\TourOperator\TourOperator;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourOperatorManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): UserResource
    {
        $item = TourOperator::with(['managers.roles'])->firstOrFail();

        return new UserResource($item->managers);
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
    public function show(string $id): UserResource
    {
        $item = TourOperator::with(['managers'])->firstOrFail();

        $manager = $item->managers->filter(fn ($manager) => $manager->id === (int)$id);

        $user = User::with('roles')->findOrFail($manager->value('id'));

        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TourOperatorStoreRequest $request): TourOperatorResource
    {
//        $item = TourOperator::with(['managers'])->firstOrFail();
//
//        $item->update($request->validated());
//
//        return new TourOperatorResource($item->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        //
    }
}
