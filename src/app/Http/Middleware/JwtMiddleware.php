<?php

declare(strict_types=1);

namespace App\Http\Middleware;

// use App\Actions\Token\RefreshTokenAction;
use Closure;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

readonly class JwtMiddleware
{
    //    public function __construct(
    //        private RefreshTokenAction $refreshTokenAction
    //    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //        if ($request->route()->named('auth.logout')) {
        //            try {
        //                JWTAuth::parseToken()->authenticate();
        //            } catch (TokenBlacklistedException|TokenInvalidException) {
        //                abort(Response::HTTP_UNAUTHORIZED, 'Token invalid');
        //            } catch (TokenExpiredException|JWTException|Throwable) {
        //                //
        //            }
        //
        //            return $next($request);
        //        }

        $response = $next($request);

        try {
            /** @var Authenticatable $authenticatable */
            $authenticatable = JWTAuth::parseToken()->authenticate();
        } catch (TokenBlacklistedException|TokenInvalidException) {
            abort(Response::HTTP_UNAUTHORIZED, 'Token invalid');
        } catch (TokenExpiredException) {
            abort(Response::HTTP_UNAUTHORIZED, 'Token expired');
            // $response = $this->refreshTokenAction->handle(JWTAuth::getToken(), $response);
        } catch (JWTException|Throwable $e) {
            abort(Response::HTTP_UNAUTHORIZED, $e->getMessage());
        }

        $traceId = Str::uuid()->toString();

        app()->instance('trace_id', $traceId);

        Context::add([
            'trace_id' => $traceId,
            'authenticatable' => $authenticatable->toArray(),
        ]);

        return $response;
    }
}
