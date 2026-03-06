<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ParliamentService;
use Illuminate\View\View;

final class DashboardController
{
    public function __construct(
        private readonly ParliamentService $parliamentService,
    ) {}

    public function __invoke(): View
    {
        $stats = $this->parliamentService->getDashboardStats();
        $activity = $this->parliamentService->getRecentActivity(limit: 8);

        return view('dashboard', [
            'stats' => $stats,
            'activity' => $activity,
            'parliamentNumber' => $this->parliamentService->getParliamentNumber(),
        ]);
    }
}
