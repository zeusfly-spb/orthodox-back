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

        if ($user->hasRole(Roles::SYSTEM_ADMIN) || $user->currentTourOperator) {
            if ($user->currentTourOperator) {
                $request->merge(['tour_operator' => $user->currentTourOperator()->first()]);
            }

            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN, 'Forbidden');
    }
}
