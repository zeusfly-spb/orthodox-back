<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Actions\User\CreateUserAction;
use App\Enums\Roles;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SignUpRequest;
use App\Http\Resources\Token\AccessTokenResource;
use App\Http\Resources\User\UserResource;
use App\Models\TourOperator\TourOperator;
use App\Notifications\Auth\UserWelcomeNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Tymon\JWTAuth\Facades\JWTAuth;

class SignUpController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @throws Throwable
     */
    public function __invoke(SignUpRequest $request): JsonResponse
    {
        return DB::transaction(function () use ($request) {
            if ($request->filled('tour_operator_id')) {
                $tourOperator = TourOperator::query()
                    ->withoutGlobalScopes()
                    ->where('is_active', '=', true)
                    ->findOrFail($request->input('tour_operator_id'));
            }

            $userRole = Roles::USER->value;

            if (! empty($tourOperator)) {
                if ($tourOperator->getAttribute('email') === $request->input('email')) {
                    $userRole = Roles::TOUR_ADMIN->value;
                } else {
                    $userRole = Roles::TOUR_MANAGER->value;
                }
            }

            // Creating user
            $user = CreateUserAction::fromArray($request->validated(), $userRole);

            // Attaching to Tour Operator
            if (! empty($tourOperator)) {
                $tourOperator->managers()->attach([$user->getKey()]);
                $user->update(['tour_operator_id' => $tourOperator->getKey()]);
            }

            // Creating token
            if ($token = JWTAuth::fromUser($user)) {
                $mergedRequest = $request->merge(['token' => $token]);

                // $user->notify(new UserWelcomeNotification());

                return response()->json(['message' => 'Success'], Response::HTTP_CREATED);

                //            return response()->json([
                //                ...(new AccessTokenResource($mergedRequest))->resolve(),
                //                'user' => (new UserResource($user)),
                //            ], Response::HTTP_CREATED);
            }

            abort(Response::HTTP_UNAUTHORIZED, 'SignUp failed');
        });
    }
}
