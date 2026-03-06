<?php

declare(strict_types=1);

return [
    'log_channel' => env('SECURITY_LOG_CHANNEL', 'stack'),

    'alert_thresholds' => [
        'critical' => (int) env('SECURITY_ALERT_THRESHOLD_CRITICAL', 5),
        'high' => (int) env('SECURITY_ALERT_THRESHOLD_HIGH', 10),
    ],

    'rate_limit_enabled' => env('SECURITY_RATE_LIMIT_ENABLED', true),

    'rate_limits' => [
        'public' => (int) env('RATE_LIMIT_PUBLIC', 60),
        'analyst' => (int) env('RATE_LIMIT_ANALYST', 120),
        'institution' => (int) env('RATE_LIMIT_INSTITUTION', 300),
        'internal' => (int) env('RATE_LIMIT_INTERNAL', 600),
    ],

    'internal_api_secret' => env('INTERNAL_API_SECRET'),

    'allowed_origins' => [
        env('APP_URL'),
    ],

    'max_login_attempts' => 5,
    'login_decay_minutes' => 15,

    'password_requirements' => [
        'min_length' => 12,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_symbols' => true,
    ],

    'session' => [
        'lifetime' => 120,
        'encrypt' => true,
        'secure_cookie' => env('SESSION_SECURE_COOKIE', true),
        'same_site' => 'lax',
    ],
];
