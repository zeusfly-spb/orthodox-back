<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Roles;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ToutOperatorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user === null) {
            abort(Response::HTTP_FORBIDDEN, 'Forbidden');
        }

        if ($user->hasRole(Roles::SYSTEM_ADMIN) || $user->tourOperator) {
            if ($user->tourOperator) {
                app()->instance('tour_operator', $user->tourOperator);
            }

            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN, 'Forbidden');
    }
}
