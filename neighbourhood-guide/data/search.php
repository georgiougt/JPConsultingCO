<?php
/**
 * Direction 2 — search vocabulary.
 *
 * Self-contained, like the rest of this folder. The ladder starts low because
 * this direction covers the whole register, not just prime stock.
 */

return [
    'intents' => [
        'sale' => 'Buy',
        'rent' => 'Rent',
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
                'parekklisia' => 'Parekklisia',
                'pissouri'    => 'Pissouri',
                'episkopi'    => 'Episkopi',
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
                'tsada'       => 'Tsada',
                'konia'       => 'Konia',
                'geroskipou'  => 'Geroskipou',
                'aphrodite'   => 'Aphrodite Hills',
                'polis'       => 'Polis Chrysochous',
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
                'kiti'      => 'Kiti',
                'lefkara'   => 'Pano Lefkara',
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
                'dali'      => 'Dali',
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
                'sotira'    => 'Sotira',
            ],
        ],
    ],

    'types' => [
        'apartment'  => 'Apartment',
        'penthouse'  => 'Penthouse',
        'house'      => 'House',
        'villa'      => 'Villa',
        'townhouse'  => 'Townhouse',
        'bungalow'   => 'Bungalow',
        'plot'       => 'Land / Plot',
        'commercial' => 'Commercial',
    ],

    'bedrooms' => [
        'studio' => 'Studio',
        '1'      => '1+',
        '2'      => '2+',
        '3'      => '3+',
        '4'      => '4+',
        '5'      => '5+',
    ],

    'prices'      => [100000, 150000, 200000, 250000, 300000, 400000, 500000, 750000, 1000000, 1500000, 2000000, 3000000],
    'prices_rent' => [300, 500, 750, 1000, 1500, 2000, 3000, 5000, 8000],

    'years'   => [1980, 1990, 2000, 2010, 2015, 2018, 2020, 2022, 2024, 2026, 2027],
    'covered' => [50, 75, 100, 125, 150, 200, 250, 300, 400, 500, 750],
    'plot'    => [200, 300, 400, 500, 750, 1000, 1500, 2000],

    'conditions' => [
        'any'          => 'Any',
        'new'          => 'Brand new',
        'resale'       => 'Resale',
        'construction' => 'Under construction',
        'off-plan'     => 'Off-plan',
        'renovated'    => 'Recently renovated',
        'needs-work'   => 'Needs renovation',
    ],
];
