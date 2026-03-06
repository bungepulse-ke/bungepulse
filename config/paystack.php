<?php

declare(strict_types=1);

return [
    'public_key' => env('PAYSTACK_PUBLIC_KEY'),
    'secret_key' => env('PAYSTACK_SECRET_KEY'),
    'webhook_secret' => env('PAYSTACK_WEBHOOK_SECRET'),
    'merchant_email' => env('PAYSTACK_MERCHANT_EMAIL', 'billing@bungepulse.ke'),

    'plans' => [
        'public_monthly' => env('PAYSTACK_PLAN_PUBLIC_MONTHLY'),
        'public_yearly' => env('PAYSTACK_PLAN_PUBLIC_YEARLY'),
        'analyst_monthly' => env('PAYSTACK_PLAN_ANALYST_MONTHLY'),
        'analyst_yearly' => env('PAYSTACK_PLAN_ANALYST_YEARLY'),
        'institution_monthly' => env('PAYSTACK_PLAN_INSTITUTION_MONTHLY'),
        'institution_yearly' => env('PAYSTACK_PLAN_INSTITUTION_YEARLY'),
    ],

    'pricing' => [
        'public' => [
            'monthly' => 0,
            'yearly' => 0,
        ],
        'analyst' => [
            'monthly' => 2500,
            'yearly' => 25000,
        ],
        'institution' => [
            'monthly' => 15000,
            'yearly' => 150000,
        ],
    ],

    'currency' => 'KES',
    'callback_url' => env('APP_URL').'/subscription/callback',
];
