<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Mp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MpApiController
{
    public function index(Request $request): JsonResponse
    {
        $mps = Mp::where('parliament_number', config('parliament.number'))
            ->when($request->input('party'), fn ($q, $v) => $q->where('party', $v))
            ->when($request->input('county'), fn ($q, $v) => $q->where('county', $v))
            ->when($request->input('status'), fn ($q, $v) => $q->where('status', $v))
            ->orderBy('name')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        return response()->json($mps);
    }

    public function show(Mp $mp): JsonResponse
    {
        $mp->load(['committees', 'sponsoredBills', 'movedMotions']);
        return response()->json(['data' => $mp]);
    }
}
