<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage\TourOperator;

use App\Http\Controllers\Controller;
use App\Http\Resources\Tour\TourOperatorResource;
use App\Http\Resources\User\UserResource;
use App\Models\TourOperator\TourOperator;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TourOperatorManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $item = TourOperator::with(['managers.roles'])->firstOrFail();

        return UserResource::collection($item->managers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): TourOperatorResource
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): UserResource
    {
        $item = TourOperator::with(['managers.roles'])->firstOrFail();

        $manager = $item->managers->filter(fn ($manager): bool => $manager->id === (int) $id);

        $user = User::with('roles')->findOrFail($manager->value('id'));

        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request): void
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
