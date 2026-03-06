<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AiAssessment;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AiAuditController
{
    public function index(Request $request): View
    {
        $assessments = AiAssessment::where('parliament_number', config('parliament.number'))
            ->where('status', 'completed')
            ->latest('assessed_at')
            ->paginate(20)
            ->withQueryString();

        return view('ai-audit.index', ['assessments' => $assessments]);
    }

    public function show(AiAssessment $assessment): View
    {
        $assessment->load('assessable');
        return view('ai-audit.show', ['assessment' => $assessment]);
    }
}
