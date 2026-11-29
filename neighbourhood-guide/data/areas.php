<?php
/**
 * JP Consulting Co, Direction 2 — mock dataset.
 *
 * The page is organised around places rather than listings, so `areas` is the
 * primary collection. `traits` drives the lifestyle filter; every value used
 * there must exist in `filters` below.
 */

return [
    'filters' => [
        ['slug' => 'all',       'label' => 'Every area'],
        ['slug' => 'sea',       'label' => 'By the sea'],
        ['slug' => 'walkable',  'label' => 'Walkable'],
        ['slug' => 'family',    'label' => 'Good for families'],
        ['slug' => 'quiet',     'label' => 'Quiet'],
        ['slug' => 'investment','label' => 'Strong rental demand'],
        ['slug' => 'expat',     'label' => 'Established expat community'],
    ],

    'areas' => [
        [
            'slug'     => 'limassol-marina',
            'name'     => 'Limassol Marina',
            'city'     => 'Limassol',
            'blurb'    => 'Buzzy and cosmopolitan. Restaurants, berths and offices all within a ten-minute walk.',
            'traits'   => ['sea', 'walkable', 'investment'],
            'price_m2' => 6400,
            'homes'    => 41,
            'yield'    => 4.2,
            'minutes'  => ['beach' => 2, 'airport' => 45, 'school' => 12],
            'image'    => 'https://images.pexels.com/photos/8332871/pexels-photo-8332871.jpeg',
        ],
        [
            'slug'     => 'germasogeia',
            'name'     => 'Germasogeia',
            'city'     => 'Limassol',
            'blurb'    => 'The established family side of Limassol — international schools, quiet streets, the beach at the end of them.',
            'traits'   => ['sea', 'family', 'expat'],
            'price_m2' => 4800,
            'homes'    => 57,
            'yield'    => 4.6,
            'minutes'  => ['beach' => 6, 'airport' => 42, 'school' => 5],
            'image'    => 'https://images.pexels.com/photos/4967376/pexels-photo-4967376.jpeg',
        ],
        [
            'slug'     => 'pissouri',
            'name'     => 'Pissouri',
            'city'     => 'Limassol',
            'blurb'    => 'A hill village looking down a long empty bay. Nothing happens quickly here, which is the point.',
            'traits'   => ['sea', 'quiet', 'expat'],
            'price_m2' => 3100,
            'homes'    => 18,
            'yield'    => 4.9,
            'minutes'  => ['beach' => 8, 'airport' => 55, 'school' => 25],
            'image'    => 'https://images.pexels.com/photos/8615872/pexels-photo-8615872.jpeg',
        ],
        [
            'slug'     => 'kato-paphos',
            'name'     => 'Kato Paphos',
            'city'     => 'Paphos',
            'blurb'    => 'Walkable from your door to the harbour, the tavernas and the archaeological park.',
            'traits'   => ['sea', 'walkable', 'investment', 'expat'],
            'price_m2' => 3450,
            'homes'    => 63,
            'yield'    => 6.1,
            'minutes'  => ['beach' => 4, 'airport' => 20, 'school' => 15],
            'image'    => 'https://images.pexels.com/photos/30563689/pexels-photo-30563689.jpeg',
        ],
        [
            'slug'     => 'coral-bay',
            'name'     => 'Coral Bay & Peyia',
            'city'     => 'Paphos',
            'blurb'    => 'Hillside villas with long sea views, and the island\'s largest British and Nordic community below them.',
            'traits'   => ['sea', 'quiet', 'expat'],
            'price_m2' => 3200,
            'homes'    => 34,
            'yield'    => 5.4,
            'minutes'  => ['beach' => 7, 'airport' => 35, 'school' => 18],
            'image'    => 'https://images.pexels.com/photos/9255956/pexels-photo-9255956.jpeg',
        ],
        [
            'slug'     => 'oroklini',
            'name'     => 'Oroklini',
            'city'     => 'Larnaca',
            'blurb'    => 'The best value per square metre on the south coast, ten minutes from the airport road.',
            'traits'   => ['family', 'quiet', 'investment'],
            'price_m2' => 2700,
            'homes'    => 46,
            'yield'    => 5.8,
            'minutes'  => ['beach' => 5, 'airport' => 12, 'school' => 8],
            'image'    => 'https://images.pexels.com/photos/33794344/pexels-photo-33794344.jpeg',
        ],
        [
            'slug'     => 'protaras',
            'name'     => 'Protaras',
            'city'     => 'Famagusta',
            'blurb'    => 'Short-let country. Half-empty in February, booked solid from May, with the numbers to match.',
            'traits'   => ['sea', 'investment'],
            'price_m2' => 3900,
            'homes'    => 29,
            'yield'    => 7.2,
            'minutes'  => ['beach' => 3, 'airport' => 50, 'school' => 22],
            'image'    => 'https://images.pexels.com/photos/10067361/pexels-photo-10067361.jpeg',
        ],
        [
            'slug'     => 'aglantzia',
            'name'     => 'Aglantzia',
            'city'     => 'Nicosia',
            'blurb'    => 'A leafy capital suburb next to the university — year-round tenants, no tourist season to plan around.',
            'traits'   => ['family', 'walkable', 'investment'],
            'price_m2' => 2450,
            'homes'    => 52,
            'yield'    => 6.4,
            'minutes'  => ['beach' => 40, 'airport' => 38, 'school' => 4],
            'image'    => 'https://images.pexels.com/photos/2308592/pexels-photo-2308592.jpeg',
        ],
    ],

    /** The area given the long-form treatment further down the page. */
    'spotlight' => [
        'slug'   => 'limassol-marina',
        'name'   => 'Limassol Marina',
        'city'   => 'Limassol',
        'image'  => 'https://images.pexels.com/photos/36933845/pexels-photo-36933845.jpeg',
        'lede'   => 'The closest thing Cyprus has to a city centre you can swim from.',
        'copy'   => [
            'Fifteen years ago this was a working port. Today it is the address most international
             buyers name first — a walkable grid of restaurants, offices and berths where the
             island\'s legal and shipping firms have quietly relocated.',
            'That concentration is what holds prices up. Stock is tight, roughly forty homes trade
             in a typical year, and almost nothing sits unsold through a second summer. Come with
             a decision already made.',
        ],
        'stats'  => [
            ['label' => 'Average price',    'value' => '€6,400/m²', 'note' => 'Highest on the island'],
            ['label' => 'Gross yield',      'value' => '4.2%',      'note' => 'Long-let, furnished'],
            ['label' => 'To the beach',     'value' => '2 min',     'note' => 'On foot'],
            ['label' => 'To the airport',   'value' => '45 min',    'note' => 'Larnaca'],
        ],
        'good_for' => ['Working here year-round', 'Walking everywhere', 'Letting to professionals'],
        'less_for' => ['Big plots and gardens', 'Budgets under €600K', 'Complete quiet'],
    ],

    /** A small strip of homes, shown as "what this buys you" evidence. */
    'homes' => [
        [
            'id'    => 'JP-3081',
            'title' => 'Seafront apartment with a corner terrace',
            'area'  => 'Limassol Marina',
            'price' => 1180000,
            'beds'  => 3,
            'baths' => 2,
            'size'  => 148,
            'image' => 'https://images.pexels.com/photos/2102587/pexels-photo-2102587.jpeg',
        ],
        [
            'id'    => 'JP-3098',
            'title' => 'Restored townhouse, two streets from the harbour',
            'area'  => 'Kato Paphos',
            'price' => 389000,
            'beds'  => 2,
            'baths' => 2,
            'size'  => 96,
            'image' => 'https://images.pexels.com/photos/259588/pexels-photo-259588.jpeg',
        ],
        [
            'id'    => 'JP-3142',
            'title' => 'Family villa with a pool and mature garden',
            'area'  => 'Oroklini',
            'price' => 645000,
            'beds'  => 4,
            'baths' => 3,
            'size'  => 212,
            'image' => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
        ],
    ],
];
