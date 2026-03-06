<?php

declare(strict_types=1);

namespace App\Http\Controllers\Internal;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

final class HealthController
{
    public function __invoke(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            $dbStatus = 'ok';
        } catch (\Throwable) {
            $dbStatus = 'error';
        }

        return response()->json([
            'status' => $dbStatus === 'ok' ? 'healthy' : 'degraded',
            'database' => $dbStatus,
            'timestamp' => now()->toIso8601String(),
            'parliament_number' => (int) config('parliament.number'),
        ]);
    }
}
