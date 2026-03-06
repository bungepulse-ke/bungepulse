<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class BillController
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
            'sponsor_type' => $request->input('sponsor_type'),
        ];

        if ($query) {
            $bills = $this->searchService->searchBills($query, $filters);
        } else {
            $bills = Bill::where('parliament_number', config('parliament.number'))
                ->with(['sponsor'])
                ->when($filters['status'], fn ($q, $v) => $q->where('status', $v))
                ->when($filters['category'], fn ($q, $v) => $q->where('category', $v))
                ->when($filters['sponsor_type'], fn ($q, $v) => $q->where('sponsor_type', $v))
                ->latest('introduced_at')
                ->paginate(20)
                ->withQueryString();
        }

        return view('bills.index', [
            'bills' => $bills,
            'filters' => $filters,
            'query' => $query,
        ]);
    }

    public function show(Bill $bill): View
    {
        $bill->load([
            'sponsor',
            'committee',
            'hansardEntries' => fn ($q) => $q->latest('sitting_date')->limit(10),
            'assessments' => fn ($q) => $q->where('status', 'completed')->latest('assessed_at'),
        ]);

        return view('bills.show', ['bill' => $bill]);
    }
}
