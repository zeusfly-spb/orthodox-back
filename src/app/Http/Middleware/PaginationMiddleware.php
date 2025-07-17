<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PaginationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Request|Response)  $next
     */
    public function handle(Request $request, Closure $next): Request|Response
    {
        if ($request->isMethod('OPTIONS')
            || $request->isMethod('TRACE')
            || ! $request->route()
        ) {
            return $next($request);
        }

        $perPage = config('app.pagination.per_page', 15);
        $perPageMin = config('app.pagination.per_page_min', 15);
        $perPageMax = config('app.pagination.per_page_max', 100);

        $perPage = $request->filled('per_page') ? min(max((int) ($request->input('per_page', 0)), $perPageMin), $perPageMax) : $perPage;
        $currentPage = $request->filled('current_page') ? max((int) ($request->input('current_page', 1)), 1) : 1;
        $pageOffset = $perPage * ($currentPage - 1);

        $mutatedBody = [
            'per_page' => (int) $perPage,
            'current_page' => (int) $currentPage,
            'offset_page' => (int) $pageOffset,
        ];

        $request->merge($mutatedBody);

        return $next($request);
    }
}
