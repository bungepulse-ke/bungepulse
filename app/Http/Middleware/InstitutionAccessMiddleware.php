<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class InstitutionAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Authentication required.'], 401);
            }
            return redirect()->route('login');
        }

        if (!$user->isInstitutionTier() || !$user->hasActivePlan()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Institution plan required.',
                    'upgrade_url' => '/pricing',
                ], 403);
            }
            return redirect()->route('pricing')
                ->with('warning', __('messages.upgrade_required_institution'));
        }

        return $next($request);
    }
}
