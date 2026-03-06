<?php

declare(strict_types=1);

namespace App\Http\Controllers\Internal;

use App\Services\ParliamentService;
use Illuminate\Http\JsonResponse;

final class DimensionKeywordsController
{
    public function __construct(
        private readonly ParliamentService $parliamentService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'data' => $this->parliamentService->getAllDimensions(),
        ]);
    }

    public function show(string $dimension): JsonResponse
    {
        $keywords = $this->parliamentService->getDimensionKeywords($dimension);

        if (empty($keywords)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dimension not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'data' => ['keywords' => $keywords],
        ]);
    }
}
