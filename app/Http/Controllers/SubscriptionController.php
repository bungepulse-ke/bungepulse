<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\InitiateSubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class SubscriptionController
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {}

    public function initiate(InitiateSubscriptionRequest $request): View
    {
        $plan = $request->validated('plan');
        $cycle = $request->validated('cycle');
        $planCode = $this->subscriptionService->getPlanCode($plan, $cycle);

        return view('subscription.initiate', [
            'plan' => $plan,
            'cycle' => $cycle,
            'planCode' => $planCode,
            'paystackPublicKey' => config('paystack.public_key'),
            'email' => $request->user()->email,
            'amount' => config("paystack.pricing.{$plan}.{$cycle}") * 100,
        ]);
    }

    public function callback(Request $request): RedirectResponse
    {
        return redirect()->route('profile.show')
            ->with('success', __('messages.subscription_processing'));
    }
}
