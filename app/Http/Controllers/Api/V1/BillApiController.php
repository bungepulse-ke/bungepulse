<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Bill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BillApiController
{
    public function index(Request $request): JsonResponse
    {
        $bills = Bill::where('parliament_number', config('parliament.number'))
            ->with(['sponsor'])
            ->when($request->input('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->input('category'), fn ($q, $v) => $q->where('category', $v))
            ->latest('introduced_at')
            ->paginate((int) $request->input('per_page', 20))
            ->withQueryString();

        return response()->json($bills);
    }

    public function show(Bill $bill): JsonResponse
    {
        $bill->load(['sponsor', 'committee']);
        return response()->json(['data' => $bill]);
    }
}
