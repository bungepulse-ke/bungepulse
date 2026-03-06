<?php

declare(strict_types=1);

return [
    'number' => (int) env('PARLIAMENT_NUMBER', 13),
    'start_date' => env('PARLIAMENT_START_DATE', '2022-09-13'),
    'end_date' => env('PARLIAMENT_END_DATE', '2027-08-08'),

    'total_seats' => 349,
    'constituencies' => 290,
    'women_representatives' => 47,
    'special_seats' => 12,

    'committees' => [
        'departmental' => 19,
        'select' => 3,
        'joint' => 5,
    ],

    'sources' => [
        'parliament_ke' => 'http://www.parliament.go.ke',
        'hansard' => 'http://www.parliament.go.ke/the-national-assembly/house-business/hansard',
        'bills' => 'http://www.parliament.go.ke/the-national-assembly/house-business/bills',
        'budget' => 'http://www.parliament.go.ke/the-national-assembly/house-business/budget',
    ],

    'counties' => [
        'Mombasa', 'Kwale', 'Kilifi', 'Tana River', 'Lamu', 'Taita Taveta', 'Garissa',
        'Wajir', 'Mandera', 'Marsabit', 'Isiolo', 'Meru', 'Tharaka Nithi', 'Embu',
        'Kitui', 'Machakos', 'Makueni', 'Nyandarua', 'Nyeri', 'Kirinyaga', 'Muranga',
        'Kiambu', 'Turkana', 'West Pokot', 'Samburu', 'Trans Nzoia', 'Uasin Gishu',
        'Elgeyo Marakwet', 'Nandi', 'Baringo', 'Laikipia', 'Nakuru', 'Narok', 'Kajiado',
        'Kericho', 'Bomet', 'Kakamega', 'Vihiga', 'Bungoma', 'Busia', 'Siaya', 'Kisumu',
        'Homa Bay', 'Migori', 'Kisii', 'Nyamira', 'Nairobi',
    ],
];
