<?php

use App\Http\Middleware\JobSecretMiddleware;
use App\Http\Middleware\NoStoreApiMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', NoStoreApiMiddleware::class])
                ->prefix('api/admin')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', NoStoreApiMiddleware::class])
                ->prefix('api/teacher')
                ->group(base_path('routes/teacher.php'));

            Route::middleware([JobSecretMiddleware::class, NoStoreApiMiddleware::class])
                ->prefix('api/jobs')
                ->group(base_path('routes/jobs.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->statefulApi();
        $middleware->append(NoStoreApiMiddleware::class);
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
