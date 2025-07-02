<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Manage;

use App\Actions\User\CreateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\User\UserStoreRequest;
use App\Http\Requests\Manage\User\UserUpdateRequest;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $users = User::withTrashed()->orderByDesc('created_at')->cursorPaginate(config('app.pagination.per_page'));

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request): UserResource
    {
        $user = CreateUserAction::fromArray($request->validated());

        return new UserResource($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $userId): UserResource
    {
        $user = User::withTrashed()->findOrFail($userId);

        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, string $userId): UserResource
    {
        $user = User::withTrashed()->findOrFail($userId);

        $user->update($request->validated());

        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): UserResource
    {
        $user->delete();

        return new UserResource($user);
    }

    /**
     * Restore the specified resource to storage.
     */
    public function restore(string $userId): UserResource
    {
        $user = User::onlyTrashed()->findOrFail($userId);

        $user->restore();

        return new UserResource($user);
    }

    /**
     * Remove the specified resource forever.
     */
    public function delete(string $userId): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($userId);

        $user->forceDelete();

        return response()->json(['message' => 'Deleted permanently']);
    }
}
