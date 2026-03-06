<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Mp;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class MpController
{
    public function __construct(
        private readonly SearchService $searchService,
    ) {}

    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $filters = [
            'party' => $request->input('party'),
            'county' => $request->input('county'),
            'status' => $request->input('status', 'active'),
        ];

        if ($query) {
            $mps = $this->searchService->searchMps($query, $filters);
        } else {
            $mps = Mp::where('parliament_number', config('parliament.number'))
                ->when($filters['party'], fn ($q, $v) => $q->where('party', $v))
                ->when($filters['county'], fn ($q, $v) => $q->where('county', $v))
                ->when($filters['status'], fn ($q, $v) => $q->where('status', $v))
                ->orderBy('name')
                ->paginate(24)
                ->withQueryString();
        }

        $parties = Mp::where('parliament_number', config('parliament.number'))
            ->distinct()
            ->pluck('party')
            ->sort()
            ->values();

        $counties = collect(config('parliament.counties', []));

        return view('mps.index', [
            'mps' => $mps,
            'parties' => $parties,
            'counties' => $counties,
            'filters' => $filters,
            'query' => $query,
        ]);
    }

    public function show(Mp $mp): View
    {
        $mp->load([
            'committees',
            'sponsoredBills' => fn ($q) => $q->latest('introduced_at')->limit(10),
            'movedMotions' => fn ($q) => $q->latest('moved_at')->limit(10),
            'hansardEntries' => fn ($q) => $q->latest('sitting_date')->limit(10),
        ]);

        return view('mps.show', ['mp' => $mp]);
    }
}
