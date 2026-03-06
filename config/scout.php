<?php

declare(strict_types=1);

return [
    'driver' => env('SCOUT_DRIVER', 'meilisearch'),

    'prefix' => env('SCOUT_PREFIX', ''),

    'queue' => env('SCOUT_QUEUE', true),

    'after_commit' => false,

    'chunk' => [
        'searchable' => 500,
        'unsearchable' => 500,
    ],

    'soft_delete' => false,

    'identify' => env('SCOUT_IDENTIFY', false),

    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST', 'http://meilisearch:7700'),
        'key' => env('MEILISEARCH_KEY'),
        'index-settings' => [
            'mps' => [
                'filterableAttributes' => ['party', 'constituency', 'county', 'status'],
                'sortableAttributes' => ['name', 'created_at'],
                'searchableAttributes' => ['name', 'constituency', 'county', 'party'],
                'rankingRules' => [
                    'words',
                    'typo',
                    'proximity',
                    'attribute',
                    'sort',
                    'exactness',
                ],
            ],
            'bills' => [
                'filterableAttributes' => ['status', 'category', 'sponsor_type', 'parliament_number'],
                'sortableAttributes' => ['title', 'introduced_at', 'created_at'],
                'searchableAttributes' => ['title', 'bill_number', 'summary', 'sponsor_name'],
                'rankingRules' => [
                    'words',
                    'typo',
                    'proximity',
                    'attribute',
                    'sort',
                    'exactness',
                ],
            ],
            'motions' => [
                'filterableAttributes' => ['status', 'category', 'parliament_number'],
                'sortableAttributes' => ['title', 'moved_at', 'created_at'],
                'searchableAttributes' => ['title', 'motion_number', 'summary', 'mover_name'],
                'rankingRules' => [
                    'words',
                    'typo',
                    'proximity',
                    'attribute',
                    'sort',
                    'exactness',
                ],
            ],
            'hansard_entries' => [
                'filterableAttributes' => ['entry_type', 'sitting_date', 'parliament_number'],
                'sortableAttributes' => ['sitting_date', 'created_at'],
                'searchableAttributes' => ['title', 'content', 'speaker_name'],
                'rankingRules' => [
                    'words',
                    'typo',
                    'proximity',
                    'attribute',
                    'sort',
                    'exactness',
                ],
            ],
            'editorials' => [
                'filterableAttributes' => ['dimension', 'evidence_strength', 'published_at'],
                'sortableAttributes' => ['published_at', 'created_at'],
                'searchableAttributes' => ['title', 'summary', 'body', 'key_points'],
                'rankingRules' => [
                    'words',
                    'typo',
                    'proximity',
                    'attribute',
                    'sort',
                    'exactness',
                ],
            ],
        ],
    ],

    'algolia' => [
        'id' => env('ALGOLIA_APP_ID', ''),
        'secret' => env('ALGOLIA_SECRET', ''),
    ],
];
