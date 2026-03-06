<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;

final class SubscriptionService
{
    public function getPlanFeatures(string $plan): array
    {
        return match ($plan) {
            'public' => [
                'mp_profiles' => true,
                'bill_tracking' => true,
                'motion_tracking' => true,
                'committee_info' => true,
                'hansard_browse' => true,
                'basic_search' => true,
                'public_editorials' => true,
                'web_alerts' => true,
                'ai_assessments' => false,
                'full_editorials' => false,
                'email_alerts' => false,
                'whatsapp_alerts' => false,
                'telegram_alerts' => false,
                'sms_alerts' => false,
                'api_access' => false,
                'institutional_api' => false,
                'budget_anomalies' => false,
                'chat_commands' => false,
            ],
            'analyst' => [
                'mp_profiles' => true,
                'bill_tracking' => true,
                'motion_tracking' => true,
                'committee_info' => true,
                'hansard_browse' => true,
                'basic_search' => true,
                'public_editorials' => true,
                'web_alerts' => true,
                'ai_assessments' => true,
                'full_editorials' => true,
                'email_alerts' => true,
                'whatsapp_alerts' => true,
                'telegram_alerts' => true,
                'sms_alerts' => false,
                'api_access' => true,
                'institutional_api' => false,
                'budget_anomalies' => true,
                'chat_commands' => true,
            ],
            'institution' => [
                'mp_profiles' => true,
                'bill_tracking' => true,
                'motion_tracking' => true,
                'committee_info' => true,
                'hansard_browse' => true,
                'basic_search' => true,
                'public_editorials' => true,
                'web_alerts' => true,
                'ai_assessments' => true,
                'full_editorials' => true,
                'email_alerts' => true,
                'whatsapp_alerts' => true,
                'telegram_alerts' => true,
                'sms_alerts' => true,
                'api_access' => true,
                'institutional_api' => true,
                'budget_anomalies' => true,
                'chat_commands' => true,
            ],
            default => $this->getPlanFeatures('public'),
        };
    }

    public function userCanAccess(User $user, string $feature): bool
    {
        if (!$user->hasActivePlan()) {
            $features = $this->getPlanFeatures('public');
        } else {
            $features = $this->getPlanFeatures($user->plan);
        }

        return $features[$feature] ?? false;
    }

    public function getPricing(): array
    {
        return config('paystack.pricing', []);
    }

    public function getPlanCode(string $plan, string $cycle): ?string
    {
        $key = "{$plan}_{$cycle}";
        return config("paystack.plans.{$key}");
    }

    public function updateUserPlan(User $user, string $plan, string $cycle, ?string $subscriptionCode = null): void
    {
        $user->update([
            'plan' => $plan,
            'billing_cycle' => $cycle,
            'plan_code' => $this->getPlanCode($plan, $cycle),
            'paystack_subscription_code' => $subscriptionCode ?? $user->paystack_subscription_code,
            'plan_expires_at' => match ($cycle) {
                'monthly' => now()->addMonth(),
                'yearly' => now()->addYear(),
                default => now()->addMonth(),
            },
        ]);
    }

    public function downgradeToPublic(User $user): void
    {
        $user->update([
            'plan' => 'public',
            'billing_cycle' => null,
            'plan_code' => null,
            'paystack_subscription_code' => null,
            'plan_expires_at' => null,
        ]);
    }
}
