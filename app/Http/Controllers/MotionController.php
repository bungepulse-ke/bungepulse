<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Motion;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class MotionController
{
    public function __construct(
        private readonly SearchService $searchService,
    ) {}

    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $filters = [
            'status' => $request->input('status'),
            'category' => $request->input('category'),
        ];

        if ($query) {
            $motions = $this->searchService->searchMotions($query, $filters);
        } else {
            $motions = Motion::where('parliament_number', config('parliament.number'))
                ->with(['mover'])
                ->when($filters['status'], fn ($q, $v) => $q->where('status', $v))
                ->when($filters['category'], fn ($q, $v) => $q->where('category', $v))
                ->latest('moved_at')
                ->paginate(20)
                ->withQueryString();
        }

        return view('motions.index', [
            'motions' => $motions,
            'filters' => $filters,
            'query' => $query,
        ]);
    }

    public function show(Motion $motion): View
    {
        $motion->load([
            'mover',
            'seconder',
            'hansardEntries' => fn ($q) => $q->latest('sitting_date')->limit(10),
            'assessments' => fn ($q) => $q->where('status', 'completed')->latest('assessed_at'),
        ]);

        return view('motions.show', ['motion' => $motion]);
    }
}
