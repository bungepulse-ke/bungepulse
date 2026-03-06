<?php

declare(strict_types=1);

return [
    'host' => env('N8N_HOST', 'n8n.bungepulse.local'),
    'editor_base_url' => env('N8N_EDITOR_BASE_URL', 'http://localhost:5678'),
    'webhook_url' => env('N8N_WEBHOOK_URL', 'http://nginx/n8n'),

    'webhooks' => [
        'editorial_trigger' => env('N8N_WEBHOOK_EDITORIAL_TRIGGER'),
        'bill_risk_assess' => env('N8N_WEBHOOK_BILL_RISK_ASSESS'),
        'motion_risk_assess' => env('N8N_WEBHOOK_MOTION_RISK_ASSESS'),
        'budget_risk_assess' => env('N8N_WEBHOOK_BUDGET_RISK_ASSESS'),
        'hansard_summarize' => env('N8N_WEBHOOK_HANSARD_SUMMARIZE'),
        'alert_dispatch' => env('N8N_WEBHOOK_ALERT_DISPATCH'),
        'critical_alert' => env('N8N_WEBHOOK_CRITICAL_ALERT'),
        'chat_command' => env('N8N_WEBHOOK_CHAT_COMMAND'),
        'sms_command' => env('N8N_WEBHOOK_SMS_COMMAND'),
        'meilisearch_reindex' => env('N8N_WEBHOOK_MEILISEARCH_REINDEX'),
    ],

    'timeout' => 30,
    'retry_attempts' => 3,
    'retry_delay' => 1000,

    'features' => [
        'ai_assessments' => env('FEATURE_AI_ASSESSMENTS', true),
        'editorial_engine' => env('FEATURE_EDITORIAL_ENGINE', true),
        'whatsapp_alerts' => env('FEATURE_WHATSAPP_ALERTS', true),
        'telegram_alerts' => env('FEATURE_TELEGRAM_ALERTS', true),
        'sms_alerts' => env('FEATURE_SMS_ALERTS', true),
        'chat_commands' => env('FEATURE_CHAT_COMMANDS', true),
    ],
];
