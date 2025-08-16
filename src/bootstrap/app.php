<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'jwt' => App\Http\Middleware\JwtMiddleware::class,
            'role' => Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'tour_operator' => App\Http\Middleware\ToutOperatorMiddleware::class,
            'rate_limit' => App\Http\Middleware\RateLimitRequestMiddleware::class,
        ]);

        $middleware->prepend([
            App\Http\Middleware\EnsureJsonResponseMiddleware::class,
        ]);

        $middleware->append([
            App\Http\Middleware\PaginationMiddleware::class,
        ]);

        $middleware->redirectUsersTo(static function (Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return route('api.home');
            }

            return null;
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReportDuplicates();
        $exceptions->shouldRenderJsonWhen(static fn ($request) => $request->is('api/*') || $request->expectsJson());

        //        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
        //            if ($request->is('api/*')) {
        //                return response()->json([
        //                    'message' => 'Not found',
        //                ], 404);
        //            }
        //
        //            return $request->expectsJson();
        //        });
    })->create();
