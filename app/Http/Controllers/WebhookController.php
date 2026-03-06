<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class WebhookController
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {}

    public function paystack(Request $request): JsonResponse
    {
        $secret = config('paystack.webhook_secret');
        $signature = $request->header('X-Paystack-Signature');

        if (!hash_equals($signature ?? '', hash_hmac('sha512', $request->getContent(), $secret))) {
            Log::warning('Paystack webhook signature mismatch');
            return response()->json(['status' => 'error'], 401);
        }

        $event = $request->input('event');
        $data = $request->input('data');

        match ($event) {
            'subscription.create' => $this->handleSubscriptionCreate($data),
            'subscription.disable' => $this->handleSubscriptionDisable($data),
            'charge.success' => $this->handleChargeSuccess($data),
            default => Log::info('Unhandled Paystack event', ['event' => $event]),
        };

        return response()->json(['status' => 'ok']);
    }

    public function telegram(Request $request): JsonResponse
    {
        Log::info('Telegram webhook received', $request->all());
        return response()->json(['status' => 'ok']);
    }

    private function handleSubscriptionCreate(array $data): void
    {
        $email = $data['customer']['email'] ?? null;
        $subscriptionCode = $data['subscription_code'] ?? null;
        $planCode = $data['plan']['plan_code'] ?? null;

        if (!$email || !$subscriptionCode || !$planCode) {
            return;
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return;
        }

        [$plan, $cycle] = $this->parsePlanCode($planCode);

        if ($plan && $cycle) {
            $this->subscriptionService->updateUserPlan($user, $plan, $cycle, $subscriptionCode);
            Log::info('Subscription created', ['user_id' => $user->id, 'plan' => $plan]);
        }
    }

    private function handleSubscriptionDisable(array $data): void
    {
        $subscriptionCode = $data['subscription_code'] ?? null;
        if (!$subscriptionCode) {
            return;
        }

        $user = User::where('paystack_subscription_code', $subscriptionCode)->first();
        if (!$user) {
            return;
        }

        $this->subscriptionService->downgradeToPublic($user);
        Log::info('Subscription disabled', ['user_id' => $user->id]);
    }

    private function handleChargeSuccess(array $data): void
    {
        $email = $data['customer']['email'] ?? null;
        $subscriptionCode = $data['metadata']['subscription_code'] ?? null;

        if (!$email || !$subscriptionCode) {
            return;
        }

        $user = User::where('email', $email)
            ->where('paystack_subscription_code', $subscriptionCode)
            ->first();

        if ($user && $user->hasActivePlan()) {
            $newExpiry = match ($user->billing_cycle) {
                'monthly' => $user->plan_expires_at->addMonth(),
                'yearly' => $user->plan_expires_at->addYear(),
                default => now()->addMonth(),
            };

            $user->update(['plan_expires_at' => $newExpiry]);
            Log::info('Subscription renewed', ['user_id' => $user->id, 'new_expiry' => $newExpiry]);
        }
    }

    private function parsePlanCode(string $planCode): array
    {
        $plans = config('paystack.plans');

        foreach ($plans as $key => $code) {
            if ($code === $planCode) {
                $parts = explode('_', $key);
                return [
                    $parts[0] ?? null,
                    $parts[1] ?? null,
                ];
            }
        }

        return [null, null];
    }
}
