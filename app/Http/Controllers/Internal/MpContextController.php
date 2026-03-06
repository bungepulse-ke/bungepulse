<?php

declare(strict_types=1);

namespace App\Http\Controllers\Internal;

use App\Models\Mp;
use App\Services\ParliamentService;
use Illuminate\Http\JsonResponse;

final class MpContextController
{
    public function __construct(
        private readonly ParliamentService $parliamentService,
    ) {}

    public function show(int $mpId): JsonResponse
    {
        $mp = Mp::findOrFail($mpId);
        $context = $this->parliamentService->getMpProfileContext($mp);

        return response()->json([
            'status' => 'ok',
            'data' => $context,
        ]);
    }
}
