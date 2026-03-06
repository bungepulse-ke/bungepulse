<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Editorial;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class EditorialController
{
    public function __construct(
        private readonly SearchService $searchService,
    ) {}

    public function index(Request $request): View
    {
        $query = $request->input('q', '');
        $dimension = $request->input('dimension');

        if ($query) {
            $editorials = $this->searchService->searchEditorials($query, [
                'dimension' => $dimension,
            ]);
        } else {
            $editorials = Editorial::where('parliament_number', config('parliament.number'))
                ->where('status', 'published')
                ->when($dimension, fn ($q, $v) => $q->where('dimension', $v))
                ->latest('published_at')
                ->paginate(12)
                ->withQueryString();
        }

        $dimensions = config('ai.dimensions', []);

        return view('editorials.index', [
            'editorials' => $editorials,
            'dimensions' => $dimensions,
            'selectedDimension' => $dimension,
            'query' => $query,
        ]);
    }

    public function show(Editorial $editorial): View
    {
        return view('editorials.show', ['editorial' => $editorial]);
    }
}
