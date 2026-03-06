<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Alert;
use App\Models\User;
use Illuminate\Support\Str;

final class AlertService
{
    public function __construct(
        private readonly N8nWebhookService $n8nWebhookService,
    ) {}

    public function createAndDispatch(
        string $title,
        string $summary,
        string $alertType,
        string $severity = 'info',
        ?string $dimension = null,
        ?string $alertableType = null,
        ?int $alertableId = null,
        ?string $deepLink = null,
        array $metadata = [],
    ): Alert {
        $alert = Alert::create([
            'slug' => Str::slug($title . '-' . now()->timestamp),
            'title' => $title,
            'summary' => $summary,
            'severity' => $severity,
            'alert_type' => $alertType,
            'dimension' => $dimension,
            'alertable_type' => $alertableType,
            'alertable_id' => $alertableId,
            'deep_link' => $deepLink,
            'parliament_number' => (int) config('parliament.number', 13),
            'metadata' => $metadata,
        ]);

        $users = $this->resolveTargetUsers($alert);

        $pivotData = [];
        foreach ($users as $user) {
            $pivotData[$user->id] = ['is_read' => false];
        }
        $alert->users()->attach($pivotData);

        $this->n8nWebhookService->triggerAlertDispatch([
            'alert_id' => $alert->id,
            'alert_type' => $alertType,
            'severity' => $severity,
            'title' => $title,
            'summary' => $summary,
            'dimension' => $dimension,
            'user_ids' => $users->pluck('id')->toArray(),
        ]);

        if ($severity === 'critical') {
            $this->n8nWebhookService->triggerCriticalAlert([
                'alert_id' => $alert->id,
                'title' => $title,
                'summary' => $summary,
            ]);
        }

        return $alert;
    }

    private function resolveTargetUsers(Alert $alert): \Illuminate\Database\Eloquent\Collection
    {
        $query = User::where('alert_web', true);

        if ($alert->dimension) {
            $query->where(function ($q) use ($alert) {
                $q->whereNull('watched_dimensions')
                    ->orWhereJsonContains('watched_dimensions', $alert->dimension);
            });
        }

        return $query->get();
    }
}
