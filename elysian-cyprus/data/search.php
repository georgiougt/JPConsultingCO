<?php
/**
 * Direction 3 — search vocabulary.
 *
 * Self-contained. The type list leans towards what an investor actually shops
 * for, including whole buildings and tenanted portfolios.
 */

return [
    'intents' => [
        'sale' => 'For sale',
        'rent' => 'For rent',
    ],

    'districts' => [
        'limassol' => [
            'label' => 'Limassol',
            'areas' => [
                'marina'      => 'Limassol Marina',
                'neapolis'    => 'Neapolis',
                'germasogeia' => 'Germasogeia',
                'potamos'     => 'Potamos Germasogeias',
                'mouttagiaka' => 'Mouttagiaka',
                'agios-athan' => 'Agios Athanasios',
                'pissouri'    => 'Pissouri',
            ],
        ],
        'paphos' => [
            'label' => 'Paphos',
            'areas' => [
                'kato-paphos' => 'Kato Paphos',
                'chloraka'    => 'Chloraka',
                'peyia'       => 'Peyia',
                'coral-bay'   => 'Coral Bay',
                'tala'        => 'Tala',
                'konia'       => 'Konia',
                'geroskipou'  => 'Geroskipou',
                'aphrodite'   => 'Aphrodite Hills',
            ],
        ],
        'larnaca' => [
            'label' => 'Larnaca',
            'areas' => [
                'mackenzie' => 'Mackenzie',
                'oroklini'  => 'Oroklini',
                'pyla'      => 'Pyla',
                'dhekelia'  => 'Dhekelia Road',
                'aradippou' => 'Aradippou',
                'pervolia'  => 'Pervolia',
            ],
        ],
        'nicosia' => [
            'label' => 'Nicosia',
            'areas' => [
                'old-town'  => 'Old Town',
                'aglantzia' => 'Aglantzia',
                'strovolos' => 'Strovolos',
                'engomi'    => 'Engomi',
                'latsia'    => 'Latsia',
                'lakatamia' => 'Lakatamia',
            ],
        ],
        'famagusta' => [
            'label' => 'Famagusta',
            'areas' => [
                'protaras'  => 'Protaras',
                'ayia-napa' => 'Ayia Napa',
                'pernera'   => 'Pernera',
                'kapparis'  => 'Kapparis',
                'paralimni' => 'Paralimni',
            ],
        ],
    ],

    'types' => [
        'apartment'  => 'Apartment',
        'villa'      => 'Villa',
        'house'      => 'House',
        'townhouse'  => 'Townhouse',
        'building'   => 'Whole building',
        'portfolio'  => 'Tenanted portfolio',
        'commercial' => 'Commercial',
        'plot'       => 'Land / Plot',
    ],

    'bedrooms' => [
        'studio' => 'Studio',
        '1'      => '1+',
        '2'      => '2+',
        '3'      => '3+',
        '4'      => '4+',
        '5'      => '5+',
    ],

    'prices'      => [150000, 200000, 300000, 400000, 500000, 750000, 1000000, 1500000, 2000000, 3000000, 5000000],
    'prices_rent' => [500, 750, 1000, 1500, 2000, 3000, 5000, 8000],

    'years'   => [1990, 2000, 2010, 2015, 2018, 2020, 2022, 2024, 2026, 2027],
    'covered' => [50, 100, 150, 200, 250, 300, 400, 500, 750, 1000],
    'plot'    => [200, 400, 500, 750, 1000, 1500, 2000, 4000],

    'conditions' => [
        'any'          => 'Any',
        'new'          => 'Brand new',
        'resale'       => 'Resale',
        'construction' => 'Under construction',
        'off-plan'     => 'Off-plan',
        'tenanted'     => 'Tenanted',
        'renovated'    => 'Recently renovated',
    ],
];
