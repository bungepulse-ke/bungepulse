<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\View\View;

final class PricingController
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {}

    public function __invoke(): View
    {
        $pricing = $this->subscriptionService->getPricing();
        $features = [
            'public' => $this->subscriptionService->getPlanFeatures('public'),
            'analyst' => $this->subscriptionService->getPlanFeatures('analyst'),
            'institution' => $this->subscriptionService->getPlanFeatures('institution'),
        ];

        return view('pricing', [
            'pricing' => $pricing,
            'features' => $features,
        ]);
    }
}
