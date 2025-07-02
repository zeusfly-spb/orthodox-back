<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Actions\Token\RefreshTokenAction;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

readonly class JwtMiddleware
{
    public function __construct(
        private RefreshTokenAction $refreshTokenAction
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            JWTAuth::parseToken()->authenticate();
        } catch (TokenBlacklistedException|TokenInvalidException) {
            abort(Response::HTTP_UNAUTHORIZED, 'Token invalid');
        } catch (TokenExpiredException) {
            $response = $this->refreshTokenAction->handle(JWTAuth::getToken(), $response);
        } catch (JWTException|Throwable $e) {
            abort(Response::HTTP_UNAUTHORIZED, $e->getMessage());
        }

        return $response;
    }
}
