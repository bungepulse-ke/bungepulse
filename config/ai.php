<?php

declare(strict_types=1);

return [
    'provider' => env('AI_PROVIDER', 'anthropic'),
    'api_key' => env('AI_API_KEY'),
    'model' => env('AI_MODEL', 'claude-3-5-sonnet-20241022'),
    'max_tokens' => (int) env('AI_MAX_TOKENS', 4096),
    'temperature' => (float) env('AI_TEMPERATURE', 0.3),

    'timeout' => 120,
    'retry_attempts' => 3,
    'retry_delay' => 2000,

    'dimensions' => [
        'security_defense' => [
            'name' => 'Security & Defense',
            'keywords' => [
                'security', 'defense', 'military', 'police', 'intelligence',
                'terrorism', 'surveillance', 'border', 'weapons', 'national security',
            ],
        ],
        'governance_accountability' => [
            'name' => 'Governance & Accountability',
            'keywords' => [
                'corruption', 'transparency', 'accountability', 'audit', 'ethics',
                'procurement', 'oversight', 'integrity', 'compliance', 'governance',
            ],
        ],
        'judiciary_justice' => [
            'name' => 'Judiciary & Justice',
            'keywords' => [
                'judiciary', 'courts', 'justice', 'legal', 'prosecution',
                'human rights', 'rule of law', 'judicial', 'magistrate', 'tribunal',
            ],
        ],
        'public_finance' => [
            'name' => 'Public Finance',
            'keywords' => [
                'budget', 'finance', 'revenue', 'taxation', 'expenditure',
                'debt', 'treasury', 'fiscal', 'allocation', 'appropriation',
            ],
        ],
        'devolution_counties' => [
            'name' => 'Devolution & Counties',
            'keywords' => [
                'devolution', 'county', 'governor', 'CRA', 'equalization',
                'intergovernmental', 'local', 'senate', 'marginal', 'ward',
            ],
        ],
        'health' => [
            'name' => 'Health',
            'keywords' => [
                'health', 'medical', 'hospital', 'NHIF', 'SHA', 'doctor',
                'nurse', 'disease', 'vaccine', 'pandemic', 'healthcare',
            ],
        ],
        'education' => [
            'name' => 'Education',
            'keywords' => [
                'education', 'school', 'university', 'CBC', 'teacher', 'student',
                'curriculum', 'HELB', 'scholarship', 'learning', 'examination',
            ],
        ],
        'agriculture_food' => [
            'name' => 'Agriculture & Food',
            'keywords' => [
                'agriculture', 'farming', 'food', 'crop', 'livestock', 'irrigation',
                'subsidy', 'fertilizer', 'coffee', 'tea', 'maize', 'drought',
            ],
        ],
        'infrastructure_energy' => [
            'name' => 'Infrastructure & Energy',
            'keywords' => [
                'infrastructure', 'road', 'energy', 'power', 'electricity', 'water',
                'transport', 'construction', 'SGR', 'port', 'airport', 'renewable',
            ],
        ],
        'environment_climate' => [
            'name' => 'Environment & Climate',
            'keywords' => [
                'environment', 'climate', 'forest', 'conservation', 'pollution',
                'wildlife', 'NEMA', 'KFS', 'emissions', 'green', 'sustainability',
            ],
        ],
    ],
];
