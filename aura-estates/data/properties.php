<?php
/**
 * JP Consulting Co, Direction 1 — mock dataset.
 * Swap this file for a repository/API call; the templates only read the keys below.
 */

return [
    'featured' => [
        [
            'id'        => 'JP-1042',
            'title'     => 'Villa Thalassa',
            'location'  => 'Amathus Coast, Limassol',
            'price'     => 4850000,
            'beds'      => 5,
            'baths'     => 6,
            'area'      => 620,
            'plot'      => 1450,
            'badges'    => ['Sea View', 'New Build'],
            'image'     => 'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg',
            'blurb'     => 'Infinity-edge pool and 40m of private shoreline, minutes from Limassol Marina.',
        ],
        [
            'id'        => 'JP-0987',
            'title'     => 'Casa Aphrodite',
            'location'  => 'Sea Caves, Paphos',
            'price'     => 3290000,
            'beds'      => 4,
            'baths'     => 5,
            'area'      => 480,
            'plot'      => 2100,
            'badges'    => ['Beachfront', 'Exclusive'],
            'image'     => 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg',
            'blurb'     => 'Cantilevered living pavilion facing the Akamas peninsula sunset line.',
        ],
        [
            'id'        => 'JP-1121',
            'title'     => 'The Olive Residence',
            'location'  => 'Pissouri Bay, Limassol',
            'price'     => 2740000,
            'beds'      => 4,
            'baths'     => 4,
            'area'      => 410,
            'plot'      => 1800,
            'badges'    => ['Sea View', 'Turnkey'],
            'image'     => 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg',
            'blurb'     => 'Terraced stone-and-glass estate set in a mature grove of century-old olives.',
        ],
        [
            'id'        => 'JP-1160',
            'title'     => 'Marina Penthouse 21',
            'location'  => 'Limassol Marina, Limassol',
            'price'     => 5600000,
            'beds'      => 3,
            'baths'     => 4,
            'area'      => 355,
            'plot'      => 0,
            'badges'    => ['New Build', 'Berth Included'],
            'image'     => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
            'blurb'     => 'Full-floor penthouse with a private 18m berth and 270° harbour outlook.',
        ],
        [
            'id'        => 'JP-1014',
            'title'     => 'Villa Kyrenia Sands',
            'location'  => 'Coral Bay, Paphos',
            'price'     => 1980000,
            'beds'      => 4,
            'baths'     => 3,
            'area'      => 320,
            'plot'      => 960,
            'badges'    => ['Sea View', 'Rental Yield 5.2%'],
            'image'     => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
            'blurb'     => 'Shaded courtyard villa a short walk from the Blue Flag beaches of Coral Bay.',
        ],
        [
            'id'        => 'JP-1188',
            'title'     => 'Cape Greco House',
            'location'  => 'Protaras, Famagusta',
            'price'     => 2150000,
            'beds'      => 5,
            'baths'     => 4,
            'area'      => 445,
            'plot'      => 1250,
            'badges'    => ['New Build', 'Smart Home'],
            'image'     => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
            'blurb'     => 'Low-slung modernist villa framing the national-park headland and open sea.',
        ],
    ],

    // The figures are numerals in every language; the words come from the
    // catalogue. '2 months' and '340 days' carry a noun, so those are keyed too.
    'lifestyle' => [
        [
            'stat'  => '€300,000',
            'title' => t('perk.1_title'),
            'copy'  => t('perk.1_copy'),
        ],
        [
            'stat'  => t('perk.2_stat'),
            'title' => t('perk.2_title'),
            'copy'  => t('perk.2_copy'),
        ],
        [
            'stat'  => t('perk.3_stat'),
            'title' => t('perk.3_title'),
            'copy'  => t('perk.3_copy'),
        ],
        [
            'stat'  => '0%',
            'title' => t('perk.4_title'),
            'copy'  => t('perk.4_copy'),
        ],
    ],
];
