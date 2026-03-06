<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class InternalApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('security.internal_api_secret');
        $provided = $request->header('X-Internal-Secret');

        if (empty($secret) || !hash_equals($secret, (string) $provided)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        return $next($request);
    }
}
