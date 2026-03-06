<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class BudgetController
{
    public function index(Request $request): View
    {
        $fiscalYear = $request->input('fiscal_year');
        $type = $request->input('type');

        $budgets = Budget::where('parliament_number', config('parliament.number'))
            ->when($fiscalYear, fn ($q, $v) => $q->where('fiscal_year', $v))
            ->when($type, fn ($q, $v) => $q->where('type', $v))
            ->withCount('anomalies')
            ->latest('tabled_at')
            ->paginate(20)
            ->withQueryString();

        return view('budgets.index', [
            'budgets' => $budgets,
            'fiscalYear' => $fiscalYear,
            'type' => $type,
        ]);
    }

    public function show(Budget $budget): View
    {
        $budget->load([
            'anomalies' => fn ($q) => $q->orderByDesc('severity'),
            'assessments' => fn ($q) => $q->where('status', 'completed')->latest('assessed_at'),
        ]);

        return view('budgets.show', ['budget' => $budget]);
    }
}
