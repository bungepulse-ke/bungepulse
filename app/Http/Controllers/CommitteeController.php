<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Committee;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class CommitteeController
{
    public function index(Request $request): View
    {
        $type = $request->input('type');

        $committees = Committee::where('parliament_number', config('parliament.number'))
            ->when($type, fn ($q, $v) => $q->where('type', $v))
            ->withCount('members')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        return view('committees.index', [
            'committees' => $committees,
            'type' => $type,
        ]);
    }

    public function show(Committee $committee): View
    {
        $committee->load([
            'members',
            'chair',
            'viceChair',
            'bills' => fn ($q) => $q->latest('introduced_at')->limit(10),
        ]);

        return view('committees.show', ['committee' => $committee]);
    }
}
