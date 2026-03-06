<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

final class RateLimitByTierMiddleware
{
    public function __construct(
        private readonly RateLimiter $limiter,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (!config('security.rate_limit_enabled', true)) {
            return $next($request);
        }

        $user = $request->user();
        $plan = $user?->plan ?? 'public';
        $key = $user ? "rate_limit:{$user->id}" : "rate_limit:{$request->ip()}";
        $maxAttempts = (int) config("security.rate_limits.{$plan}", 60);

        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            $retryAfter = $this->limiter->availableIn($key);
            throw new TooManyRequestsHttpException(
                $retryAfter,
                'Rate limit exceeded.'
            );
        }

        $this->limiter->hit($key, 60);

        $response = $next($request);
        $response->headers->set('X-RateLimit-Limit', (string) $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', (string) $this->limiter->remaining($key, $maxAttempts));

        return $response;
    }
}
