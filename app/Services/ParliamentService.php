<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Bill;
use App\Models\Budget;
use App\Models\Committee;
use App\Models\HansardEntry;
use App\Models\Motion;
use App\Models\Mp;
use Illuminate\Support\Collection;

final class ParliamentService
{
    private int $parliamentNumber;

    public function __construct()
    {
        $this->parliamentNumber = (int) config('parliament.number', 13);
    }

    public function getDashboardStats(): array
    {
        return [
            'total_mps' => Mp::where('parliament_number', $this->parliamentNumber)
                ->where('status', 'active')
                ->count(),
            'total_bills' => Bill::where('parliament_number', $this->parliamentNumber)->count(),
            'bills_passed' => Bill::where('parliament_number', $this->parliamentNumber)
                ->whereIn('status', ['passed', 'assented'])
                ->count(),
            'total_motions' => Motion::where('parliament_number', $this->parliamentNumber)->count(),
            'motions_adopted' => Motion::where('parliament_number', $this->parliamentNumber)
                ->where('status', 'adopted')
                ->count(),
            'total_committees' => Committee::where('parliament_number', $this->parliamentNumber)
                ->where('status', 'active')
                ->count(),
            'hansard_entries' => HansardEntry::where('parliament_number', $this->parliamentNumber)->count(),
            'total_budgets' => Budget::where('parliament_number', $this->parliamentNumber)->count(),
        ];
    }

    public function getRecentActivity(int $limit = 10): array
    {
        $recentBills = Bill::where('parliament_number', $this->parliamentNumber)
            ->latest('updated_at')
            ->limit($limit)
            ->get(['id', 'slug', 'title', 'status', 'updated_at']);

        $recentMotions = Motion::where('parliament_number', $this->parliamentNumber)
            ->latest('updated_at')
            ->limit($limit)
            ->get(['id', 'slug', 'title', 'status', 'updated_at']);

        $recentHansard = HansardEntry::where('parliament_number', $this->parliamentNumber)
            ->latest('sitting_date')
            ->limit($limit)
            ->get(['id', 'slug', 'title', 'sitting_date', 'entry_type']);

        return [
            'bills' => $recentBills,
            'motions' => $recentMotions,
            'hansard' => $recentHansard,
        ];
    }

    public function getMpProfileContext(Mp $mp): array
    {
        $mp->load([
            'committees',
            'sponsoredBills' => fn ($q) => $q->latest('introduced_at')->limit(20),
            'movedMotions' => fn ($q) => $q->latest('moved_at')->limit(20),
            'attendance' => fn ($q) => $q->latest('sitting_date')->limit(50),
        ]);

        $attendanceRecords = $mp->attendance;
        $totalSittings = $attendanceRecords->count();
        $presentCount = $attendanceRecords->where('status', 'present')->count();

        return [
            'mp' => $mp->toArray(),
            'committees' => $mp->committees->toArray(),
            'bills_sponsored' => $mp->sponsoredBills->count(),
            'motions_moved' => $mp->movedMotions->count(),
            'attendance_summary' => [
                'total_sittings_tracked' => $totalSittings,
                'present' => $presentCount,
                'absent' => $attendanceRecords->where('status', 'absent')->count(),
                'attendance_rate' => $totalSittings > 0
                    ? round(($presentCount / $totalSittings) * 100, 1)
                    : null,
            ],
            'recent_bills' => $mp->sponsoredBills->map(fn (Bill $b) => [
                'title' => $b->title,
                'status' => $b->status,
                'introduced_at' => $b->introduced_at?->toDateString(),
            ])->toArray(),
            'recent_motions' => $mp->movedMotions->map(fn (Motion $m) => [
                'title' => $m->title,
                'status' => $m->status,
                'moved_at' => $m->moved_at?->toDateString(),
            ])->toArray(),
        ];
    }

    public function getDimensionKeywords(string $dimension): array
    {
        $dimensions = config('ai.dimensions', []);
        return $dimensions[$dimension]['keywords'] ?? [];
    }

    public function getAllDimensions(): array
    {
        return config('ai.dimensions', []);
    }

    public function getParliamentNumber(): int
    {
        return $this->parliamentNumber;
    }
}
