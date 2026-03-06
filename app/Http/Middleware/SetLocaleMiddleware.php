<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('lang')
            ?? $request->cookie('locale')
            ?? $request->user()?->locale
            ?? config('app.locale', 'en');

        if (!in_array($locale, ['en', 'sw'], true)) {
            $locale = 'en';
        }

        app()->setLocale($locale);

        $response = $next($request);

        if ($request->query('lang')) {
            $response->cookie('locale', $locale, 43200);
        }

        return $response;
    }
}
