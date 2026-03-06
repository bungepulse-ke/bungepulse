<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\HansardEntry;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class HansardController
{
    public function __construct(
        private readonly SearchService $searchService,
    ) {}

    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $filters = [
            'entry_type' => $request->input('entry_type'),
            'sitting_date' => $request->input('sitting_date'),
        ];

        if ($query) {
            $entries = $this->searchService->searchHansard($query, $filters);
        } else {
            $entries = HansardEntry::where('parliament_number', config('parliament.number'))
                ->with(['speaker'])
                ->when($filters['entry_type'], fn ($q, $v) => $q->where('entry_type', $v))
                ->when($filters['sitting_date'], fn ($q, $v) => $q->where('sitting_date', $v))
                ->latest('sitting_date')
                ->paginate(20)
                ->withQueryString();
        }

        $sittingDates = HansardEntry::where('parliament_number', config('parliament.number'))
            ->distinct()
            ->orderByDesc('sitting_date')
            ->limit(60)
            ->pluck('sitting_date');

        return view('hansard.index', [
            'entries' => $entries,
            'filters' => $filters,
            'query' => $query,
            'sittingDates' => $sittingDates,
        ]);
    }

    public function show(HansardEntry $hansardEntry): View
    {
        $hansardEntry->load([
            'speaker',
            'relatedBill',
            'relatedMotion',
        ]);

        return view('hansard.show', ['entry' => $hansardEntry]);
    }
}
