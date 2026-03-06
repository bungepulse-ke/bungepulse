<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/health',
        then: function () {
            Route::middleware('web')
                ->prefix('internal/api')
                ->name('internal.')
                ->group(base_path('routes/internal.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        
        $middleware->alias([
            'public_access' => \App\Http\Middleware\PublicAccessMiddleware::class,
            'analyst_access' => \App\Http\Middleware\AnalystAccessMiddleware::class,
            'institution_access' => \App\Http\Middleware\InstitutionAccessMiddleware::class,
            'internal_api' => \App\Http\Middleware\InternalApiMiddleware::class,
            'rate_limit_tier' => \App\Http\Middleware\RateLimitByTierMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'webhooks/paystack',
            'webhooks/telegram',
            'n8n/*',
            'internal/api/*',
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocaleMiddleware::class,
        ]);

        $middleware->api(prepend: [
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Resource not found.',
                ], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        $exceptions->render(function (TooManyRequestsHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Rate limit exceeded. Please try again later.',
                    'retry_after' => $e->getHeaders()['Retry-After'] ?? 60,
                ], 429);
            }

            return response()->view('errors.429', [
                'retry_after' => $e->getHeaders()['Retry-After'] ?? 60,
            ], 429);
        });

        $exceptions->throttle(function (Throwable $e) {
            if ($e instanceof TooManyRequestsHttpException) {
                return true;
            }
            return false;
        });
    })->create();
