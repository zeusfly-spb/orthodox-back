<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserProfileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): UserResource
    {
        /** @var User $user */
        $user = auth()->user();

        if (! $user) {
            abort(Response::HTTP_UNAUTHORIZED, 'Unauthorized');
        }

        $user->load('tourOperator');

        return new UserResource($user);
    }
}
