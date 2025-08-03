<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class SignOutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        try {
            if ($token = JWTAuth::getToken()) {
                JWTAuth::invalidate($token);
            }

            auth()->logout();

            return response()->json(['message' => 'Signed out successfully']);
        } catch (JWTException $e) {
            return response()->json(['message' => 'Signed out successfully']);
            // return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
