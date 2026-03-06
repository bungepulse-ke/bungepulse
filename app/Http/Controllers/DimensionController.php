<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AiAssessment;
use App\Models\Bill;
use App\Models\Editorial;
use App\Models\Motion;
use Illuminate\View\View;

final class DimensionController
{
    public function index(): View
    {
        $dimensions = config('ai.dimensions', []);

        return view('dimensions.index', ['dimensions' => $dimensions]);
    }

    public function show(string $dimension): View
    {
        $dimensions = config('ai.dimensions', []);

        if (!isset($dimensions[$dimension])) {
            abort(404);
        }

        $parliamentNumber = (int) config('parliament.number');

        $bills = Bill::where('parliament_number', $parliamentNumber)
            ->whereJsonContains('dimensions', $dimension)
            ->latest('introduced_at')
            ->limit(10)
            ->get();

        $motions = Motion::where('parliament_number', $parliamentNumber)
            ->whereJsonContains('dimensions', $dimension)
            ->latest('moved_at')
            ->limit(10)
            ->get();

        $editorials = Editorial::where('parliament_number', $parliamentNumber)
            ->where('dimension', $dimension)
            ->where('status', 'published')
            ->latest('published_at')
            ->limit(10)
            ->get();

        $assessments = AiAssessment::where('parliament_number', $parliamentNumber)
            ->whereJsonContains('affected_dimensions', $dimension)
            ->where('status', 'completed')
            ->latest('assessed_at')
            ->limit(10)
            ->get();

        return view('dimensions.show', [
            'dimensionKey' => $dimension,
            'dimension' => $dimensions[$dimension],
            'bills' => $bills,
            'motions' => $motions,
            'editorials' => $editorials,
            'assessments' => $assessments,
        ]);
    }
}
