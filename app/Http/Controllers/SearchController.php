<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class SearchController
{
    public function __construct(
        private readonly SearchService $searchService,
    ) {}

    public function __invoke(Request $request): View
    {
        $query = $request->input('q', '');
        $results = [];

        if (mb_strlen($query) >= 2) {
            $results = $this->searchService->globalSearch($query, perPage: 10);
        }

        return view('search.index', [
            'query' => $query,
            'results' => $results,
        ]);
    }
}
