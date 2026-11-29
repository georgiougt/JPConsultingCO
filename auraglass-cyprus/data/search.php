<?php
/**
 * AuraGlass Cyprus — Search Configuration & Vocabulary
 */

declare(strict_types=1);

return [
    'intents' => [
        'buy'  => ['label' => 'Buy', 'badge' => 'For Sale', 'price_label' => 'Max Budget (€)'],
        'rent' => ['label' => 'Rent', 'badge' => 'For Rent', 'price_label' => 'Monthly Budget (€)'],
    ],
    'types' => [
        'all'       => 'All Types',
        'apartment' => 'Apartment / Penthouse',
        'house'     => 'House / Villa',
    ],
    'districts' => [
        'all'       => 'All Cyprus Districts',
        'limassol'  => 'Limassol (Coastal & Marina)',
        'paphos'    => 'Paphos (Sea Caves & Golf)',
        'larnaca'   => 'Larnaca (Marina & Promenade)',
        'nicosia'   => 'Nicosia (Capital & Diplomatic)',
        'famagusta' => 'Famagusta (Protaras & Ayia Napa)',
    ],
    'price_ranges' => [
        'buy' => [
            'min'     => 500000,
            'max'     => 10000000,
            'step'    => 250000,
            'default' => 6000000,
            'options' => [
                1000000 => 'Up to €1,000,000',
                2000000 => 'Up to €2,000,000',
                3500000 => 'Up to €3,500,000',
                5000000 => 'Up to €5,000,000',
                7500000 => 'Up to €7,500,000',
                10000000 => 'Any Budget (€10M+)',
            ],
        ],
        'rent' => [
            'min'     => 1000,
            'max'     => 15000,
            'step'    => 500,
            'default' => 10000,
            'options' => [
                2500  => 'Up to €2,500 / mo',
                4000  => 'Up to €4,000 / mo',
                6000  => 'Up to €6,000 / mo',
                8000  => 'Up to €8,000 / mo',
                12000 => 'Up to €12,000 / mo',
                15000 => 'Any Rent (€15K+/mo)',
            ],
        ],
    ],
    'bedrooms' => [
        'any' => 'Any Beds',
        '1'   => '1+ Beds',
        '2'   => '2+ Beds',
        '3'   => '3+ Beds',
        '4'   => '4+ Beds',
        '5'   => '5+ Beds',
    ],
];
