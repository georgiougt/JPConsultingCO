<?php
/**
 * Direction 1 — search vocabulary.
 *
 * Self-contained: this direction owns its districts, types and price ladder, so
 * the folder can be lifted out and run on its own. The ladder starts at €500K
 * because this is the prime-property direction; nothing below that is listed here.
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
                'pervolia'  => 'Pervolia',
                'kiti'      => 'Kiti',
                'lefkara'   => 'Pano Lefkara',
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
        'nicosia' => [
            'label' => 'Nicosia',
            'areas' => [
                'engomi'    => 'Engomi',
                'aglantzia' => 'Aglantzia',
                'strovolos' => 'Strovolos',
                'old-town'  => 'Old Town',
            ],
        ],
    ],

    'types' => [
        'villa'      => 'Villa',
        'penthouse'  => 'Penthouse',
        'marina'     => 'Marina residence',
        'estate'     => 'Country estate',
        'house'      => 'House',
        'apartment'  => 'Apartment',
        'plot'       => 'Land / Plot',
    ],

    'bedrooms' => ['2' => '2+', '3' => '3+', '4' => '4+', '5' => '5+', '6' => '6+'],

    'prices'      => [500000, 750000, 1000000, 1500000, 2000000, 3000000, 5000000, 7500000, 10000000],
    'prices_rent' => [2000, 3000, 5000, 8000, 12000, 20000],

    'years'   => [1990, 2000, 2010, 2015, 2018, 2020, 2022, 2024, 2026, 2027],
    'covered' => [150, 200, 250, 300, 400, 500, 750, 1000],
    'plot'    => [500, 750, 1000, 1500, 2000, 4000],

    'conditions' => [
        'any'          => 'Any',
        'new'          => 'Brand new',
        'resale'       => 'Resale',
        'construction' => 'Under construction',
        'off-plan'     => 'Off-plan',
        'renovated'    => 'Recently renovated',
    ],
];
