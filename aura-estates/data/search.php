<?php
/**
 * Direction 1 — search vocabulary.
 *
 * The STRUCTURE of the search: which districts, types and statuses there are,
 * and the steps of each ladder. Labels are here in English only as a reminder;
 * what visitors read comes from lang/ and, for the areas, data/areas.php.
 */

$areas = require __DIR__ . '/areas.php';

return [
    'intents' => [
        'sale' => 'For sale',
        'rent' => 'For rent',
    ],

    'districts' => [
        'limassol'  => ['label' => 'Limassol',  'areas' => $areas['limassol']],
        'paphos'    => ['label' => 'Paphos',    'areas' => $areas['paphos']],
        'larnaca'   => ['label' => 'Larnaca',   'areas' => $areas['larnaca']],
        'famagusta' => ['label' => 'Famagusta', 'areas' => $areas['famagusta']],
        'nicosia'   => ['label' => 'Nicosia',   'areas' => $areas['nicosia']],
    ],

    'types' => [
        'house'      => 'House',
        'apartment'  => 'Apartment',
        'plot'       => 'Land',
        'office'     => 'Office',
        'shop'       => 'Shop / Showroom',
        'building'   => 'Building',
        'mixed'      => 'Mixed-use building',
        'warehouse'  => 'Warehouse / Factory',
        'project'    => 'Project',
        'restaurant' => 'Restaurant',
    ],

    // Kinds of a type. A key is used once in the whole list.
    'subtypes' => [
        'house' => [
            'villa'         => 'Villa',
            'detached'      => 'Detached house',
            'semi-detached' => 'Semi-detached house',
            'maisonette'    => 'Maisonette',
            'bungalow'      => 'Bungalow',
            'estate'        => 'Country estate',
        ],
        'apartment' => [
            'penthouse'    => 'Penthouse',
            'whole-floor'  => 'Whole-floor apartment',
            'ground-floor' => 'Ground-floor apartment',
            'duplex'       => 'Duplex apartment',
            'marina'       => 'Marina residence',
        ],
        'plot' => [
            'building-plot' => 'Building plot',
            'field'         => 'Field',
            'development'   => 'Development land',
        ],
        'office' => [
            'office-floor' => 'Whole-floor office',
        ],
        'building' => [
            'residential-building' => 'Residential building',
            'commercial-building'  => 'Commercial building',
        ],
    ],

    // Planning zones, for land.
    'zonings' => [
        'residential'  => 'Residential',
        'commercial'   => 'Commercial',
        'touristic'    => 'Tourist',
        'agricultural' => 'Agricultural',
        'industrial'   => 'Industrial',
    ],

    // 'studio' is a flat with no separate bedroom; a number is "at least".
    'bedrooms' => ['studio' => 'Studio', '1' => '1+', '2' => '2+', '3' => '3+', '4' => '4+', '5' => '5+',
        '6' => '6+', '7' => '7+', '8' => '8+', '9' => '9+', '10' => '10+'],

    'prices' => [
        50000, 75000, 100000, 125000, 150000, 175000, 200000, 225000, 250000, 275000, 300000, 350000, 400000,
        450000, 500000, 600000, 700000, 800000, 900000, 1000000, 1250000, 1500000, 1750000, 2000000, 2500000,
        3000000, 4000000, 5000000, 7500000, 10000000, 15000000, 20000000,
    ],
    'prices_rent' => [
        300, 400, 500, 600, 700, 800, 900, 1000, 1250, 1500, 1750, 2000, 2500, 3000, 3500, 4000, 5000, 6000,
        7000, 8000, 10000, 12500, 15000, 20000, 30000, 40000,
    ],

    // Newest first: next year's completions down to 1960.
    'years'   => range((int) date('Y') + 3, 1960),
    'covered' => [30, 50, 75, 100, 125, 150, 175, 200, 250, 300, 350, 400, 500, 600, 750, 1000, 2000],
    'plot'    => [
        100, 200, 300, 400, 500, 600, 750, 1000, 1250, 1500, 2000, 2500, 3000, 4000, 5000, 7500, 10000,
        15000, 20000,
    ],

    'conditions' => [
        'any'          => 'Any',
        'new'          => 'Brand new',
        'key-ready'    => 'Key ready',
        'resale'       => 'Resale',
        'used'         => 'Used',
        'renovated'    => 'Recently renovated',
        'construction' => 'Under construction',
        'off-plan'     => 'Off-plan',
        'completed'    => 'Completed',
        'incomplete'   => 'Incomplete',
    ],
    // Offered for one register only; the rest are offered for both.
    'conditions_only' => ['resale' => 'sale', 'used' => 'rent'],
];
