<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class N8nWebhookService
{
    private int $timeout;
    private int $retryAttempts;
    private int $retryDelay;

    public function __construct()
    {
        $this->timeout = (int) config('n8n.timeout', 30);
        $this->retryAttempts = (int) config('n8n.retry_attempts', 3);
        $this->retryDelay = (int) config('n8n.retry_delay', 1000);
    }

    public function triggerEditorial(array $payload): void
    {
        $this->fireAndForget('editorial_trigger', $payload);
    }

    public function triggerBillRiskAssessment(int $billId): void
    {
        $this->fireAndForget('bill_risk_assess', ['bill_id' => $billId]);
    }

    public function triggerMotionRiskAssessment(int $motionId): void
    {
        $this->fireAndForget('motion_risk_assess', ['motion_id' => $motionId]);
    }

    public function triggerBudgetRiskAssessment(int $budgetId): void
    {
        $this->fireAndForget('budget_risk_assess', ['budget_id' => $budgetId]);
    }

    public function triggerHansardSummary(int $entryId): void
    {
        $this->fireAndForget('hansard_summarize', ['entry_id' => $entryId]);
    }

    public function triggerAlertDispatch(array $payload): void
    {
        $this->fireAndForget('alert_dispatch', $payload);
    }

    public function triggerCriticalAlert(array $payload): void
    {
        $this->fireAndForget('critical_alert', $payload);
    }

    public function triggerMeilisearchReindex(string $index): void
    {
        $this->fireAndForget('meilisearch_reindex', ['index' => $index]);
    }

    private function fireAndForget(string $webhookKey, array $payload): void
    {
        $url = config("n8n.webhooks.{$webhookKey}");

        if (empty($url)) {
            Log::warning("n8n webhook URL not configured", ['key' => $webhookKey]);
            return;
        }

        try {
            Http::timeout($this->timeout)
                ->retry(times: $this->retryAttempts, sleepMilliseconds: $this->retryDelay)
                ->post($url, array_merge($payload, [
                    '_source' => 'laravel',
                    '_timestamp' => now()->toIso8601String(),
                    '_parliament_number' => (int) config('parliament.number', 13),
                ]));
        } catch (\Throwable $e) {
            Log::error("n8n webhook failed", [
                'key' => $webhookKey,
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
