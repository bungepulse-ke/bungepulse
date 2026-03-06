<?php

declare(strict_types=1);

return [
    'name' => env('PWA_NAME', 'BungePulse NSI'),
    'short_name' => env('PWA_SHORT_NAME', 'BungePulse'),
    'description' => 'Kenyan parliamentary oversight and national-security intelligence for the 13th Parliament',
    'theme_color' => env('PWA_THEME_COLOR', '#1e293b'),
    'background_color' => env('PWA_BACKGROUND_COLOR', '#0f172a'),
    'display' => env('PWA_DISPLAY', 'standalone'),
    'scope' => env('PWA_SCOPE', '/'),
    'start_url' => env('PWA_START_URL', '/'),
    'orientation' => 'portrait',
    
    'icons' => [
        [
            'src' => '/images/icon-192.png',
            'sizes' => '192x192',
            'type' => 'image/png',
            'purpose' => 'any maskable',
        ],
        [
            'src' => '/images/icon-512.png',
            'sizes' => '512x512',
            'type' => 'image/png',
            'purpose' => 'any maskable',
        ],
    ],

    'shortcuts' => [
        [
            'name' => 'MPs',
            'url' => '/mps',
            'description' => 'View all Members of Parliament',
        ],
        [
            'name' => 'Bills',
            'url' => '/bills',
            'description' => 'Browse parliamentary bills',
        ],
        [
            'name' => 'Alerts',
            'url' => '/alerts',
            'description' => 'View your alerts',
        ],
    ],

    'categories' => ['government', 'news', 'politics'],
    
    'cache' => [
        'enabled' => true,
        'strategies' => [
            'pages' => 'network_first',
            'assets' => 'cache_first',
            'api' => 'network_only',
        ],
        'max_age' => [
            'pages' => 86400,
            'assets' => 2592000,
        ],
    ],

    'offline_page' => '/offline',
];
