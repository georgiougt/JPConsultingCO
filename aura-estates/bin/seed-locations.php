<?php
/**
 * Seed the five district landing pages.
 *
 * Run: php bin/seed-locations.php [--fresh]
 *
 * THE COPY BELOW IS A DRAFT FOR THE CLIENT TO REPLACE. It is deliberately
 * qualitative — the character of each market, who buys there, what to watch —
 * and contains no invented statistics, because a location page that quotes
 * made-up numbers is worse than one that quotes none. Every figure shown on the
 * published page is computed from the live register instead.
 *
 * Limassol and Paphos are seeded as published because they carry enough stock
 * to be worth indexing. Larnaca, Famagusta and Nicosia are seeded as drafts:
 * a district page listing one property is thin whatever the copy says. Publish
 * them from the admin panel once the real register is loaded.
 */

declare(strict_types=1);

// Command line only: over the web this would overwrite the client's work. Some
// hosts run cron through php-cgi, so ask about the request, not just the SAPI.
if (isset($_SERVER['REQUEST_METHOD'])) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../src/bootstrap.php';

if (in_array('--fresh', $argv, true)) {
    db()->exec('DELETE FROM locations');
    db()->exec("DELETE FROM translations WHERE entity = 'location'");
    db()->exec("DELETE FROM sqlite_sequence WHERE name = 'locations'");
    echo "Cleared locations.\n";
}

$locations = [
    [
        'district' => 'limassol',
        'slug'     => 'limassol',
        'title'    => 'Property for sale in Limassol',
        'status'   => 'published',
        'sort_order' => 1,
        'image'    => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'meta_description' => 'Villas, marina penthouses and apartments for sale in Limassol, from the Amathus coast road to the old town. Honest advice from realestatemarket.cy.',
        'intro'    => 'The most expensive district on the island, and the only one where the buyer is as likely to be relocating for work as buying a second home.',
        'body'     => "Limassol is the district people mean when they talk about the Cyprus property market having changed. Two decades ago it was a working port with a seafront road; it is now where the shipping companies, the law firms and the relocating families are, and the housing stock has followed.\n\n## Who buys here\n\nMore than anywhere else on the island, Limassol buyers are moving rather than holidaying. That changes what matters: school runs, a commute that works in January as well as August, and a building that is pleasant to live in when it rains. Clients who buy here on a summer viewing and nothing else are often the first to sell again.\n\n## The coast road and the marina\n\nThe Amathus stretch east of town holds the older frontline villas, many built in the 1980s on plots that could not be assembled today. They rarely reach the open market. The marina is the opposite: a planned development where the question is less about the house than about the berth, the service charge and whether the outlook can be built out.\n\n> An outlook nobody can build on is the one thing a later building cannot take away from you. An interior unit has no such protection.\n\n## What to watch\n\nNew-build apartments dominate the supply, and delivery records vary widely between developers. Visit the last three buildings a developer completed before signing anything off-plan, and have your advocate lodge the contract with the Land Registry.\n\nService charges here are high by Cyprus standards. What matters is what they cover; in some buildings they include the residents' club and in others they do not.",
    ],
    [
        'district' => 'paphos',
        'slug'     => 'paphos',
        'title'    => 'Property for sale in Paphos',
        'status'   => 'published',
        'sort_order' => 2,
        'image'    => 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg',
        'meta_description' => 'Villas and sea-view homes for sale in Paphos, from Coral Bay and Peyia to Aphrodite Hills and Polis. Area-by-area guidance from realestatemarket.cy.',
        'intro'    => 'Villa-led, more discretionary than Limassol, and slower to move in both directions — which cuts both ways depending on when you are buying.',
        'body'     => "Where Limassol is apartments and relocation, Paphos is villas and choice. Almost nobody has to live in Paphos; they decide to. That makes the market more sentiment-driven, quicker to soften and slower to recover, and it means the same budget buys a great deal more house.\n\n## The western villages\n\nPeyia, Tala and Tsada sit above the coast with the views that sell the district, and with winters that are noticeably cooler and quieter than the brochures suggest. Clients who intend to live here year-round should visit in February before committing. Those who intend to let should understand that the season is real but finite.\n\n## Coral Bay and the coastal strip\n\nThe centre of the district's short-let market, with a great deal of competing stock. Ask for a documented booking history before you pay a premium for the view.\n\n## Aphrodite Hills and the resorts\n\nResort ownership is a different asset from a standalone villa: the membership, the managed rental programme and the service obligations come with it. Read what you are committing to annually, not just what you are paying once.\n\n## What to watch\n\nTitle is the recurring issue in this district more than any other, because so much of the stock was built and sold by developers during the boom years. Ask whether a separate title deed exists for that specific unit, in the seller's name, today — and get a Land Registry search before you get emotionally attached.",
    ],
    [
        'district' => 'larnaca',
        'slug'     => 'larnaca',
        'title'    => 'Property for sale in Larnaca',
        'status'   => 'draft',
        'sort_order' => 3,
        'image'    => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
        'meta_description' => 'Apartments and houses for sale in Larnaca, from the Mackenzie strip to Oroklini and Pervolia. Market guidance from realestatemarket.cy.',
        'intro'    => 'Historically the value district, and the one that has moved most as the airport corridor has developed.',
        'body'     => "Larnaca has spent years being the sensible option and is now, belatedly, being noticed. The airport is ten minutes from the seafront, which matters more than buyers expect when they are flying in monthly rather than annually.\n\n## The Mackenzie strip\n\nThe most walkable seafront in Cyprus and the part of the district that has changed fastest. Apartments here trade on proximity to the promenade; a street back is materially cheaper and, for a permanent resident, often more pleasant.\n\n## Inland and the villages\n\nOroklini, Pyla and Pervolia hold most of the family housing, with plots that would be unaffordable in Limassol. Kiti and the coast south of the salt lake remain genuinely quiet.\n\n## What to watch\n\nThe port and marina redevelopment has been announced, revised and delayed more than once. Buying on the assumption that it completes on the current timetable is a speculation, not a plan — price the property on what is there today.",
    ],
    [
        'district' => 'famagusta',
        'slug'     => 'famagusta',
        'title'    => 'Property for sale in Famagusta and Protaras',
        'status'   => 'draft',
        'sort_order' => 4,
        'image'    => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
        'meta_description' => 'Villas and holiday homes for sale in Protaras, Ayia Napa and the Famagusta district. Seasonal market guidance from realestatemarket.cy.',
        'intro'    => 'The most seasonal market on the island: strong summer letting, genuinely quiet winters, and prices that reflect both.',
        'body'     => "The eastern district is a holiday economy, and honest advice here starts by saying so. Between May and October it is among the busiest places in the Mediterranean; in January a good deal of it is closed.\n\n## Protaras and Pernera\n\nFamily-oriented, calmer than Ayia Napa, and the part of the district with the most consistent letting demand across a longer season.\n\n## Ayia Napa\n\nA genuine two-market town. The marina development has brought a different kind of buyer to a resort with a very particular reputation, and the two coexist less awkwardly than outsiders expect.\n\n## What to watch\n\nYield figures quoted for this district are almost always annualised from peak-season weeks. Ask for twelve months of actual booking data, not a projection. A villa that is full in August and empty from November is a perfectly good asset — provided you bought it knowing that.",
    ],
    [
        'district' => 'nicosia',
        'slug'     => 'nicosia',
        'title'    => 'Property for sale in Nicosia',
        'status'   => 'draft',
        'sort_order' => 5,
        'image'    => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'meta_description' => 'Townhouses and apartments for sale in Nicosia, from the walled old town to Engomi and Strovolos. Guidance from realestatemarket.cy.',
        'intro'    => 'The capital, inland, and the one district where the buyer is usually Cypriot and the property is usually a home rather than an investment.',
        'body'     => "Nicosia is the exception to everything else on this site. There is no sea, the summer is hotter than the coast, and the market is driven by people who live and work here rather than by foreign buyers. That makes it the most stable district and the least seasonal.\n\n## The old town\n\nInside the Venetian walls, restoration has turned a neglected quarter into the most interesting housing stock on the island. Listed status usually applies to the street elevation and the courtyard walls, which shapes what you can change.\n\n## The suburbs\n\nEngomi, Aglantzia and Strovolos hold the family housing and the schools, and trade on a logic much closer to a mainland European city than to a resort market.\n\n## What to watch\n\nResale is slower here than on the coast simply because the buyer pool is domestic. That is not a problem if you are buying to live in; it is worth knowing if you are not.",
    ],
];

$saved = 0;
foreach ($locations as $location) {
    $exists = db()->prepare('SELECT id, intro, body, status FROM locations WHERE district = ?');
    $exists->execute([$location['district']]);
    $row = $exists->fetch();
    $exists->closeCursor();

    // An empty draft is the one the admin panel makes for each district, and
    // nobody has written in it yet. Anything else is left alone.
    if ($row && ($row['status'] !== 'draft' || trim($row['intro'] . $row['body']) !== '')) {
        continue;
    }

    location_save($location, $row ? (int) $row['id'] : null);
    $saved++;
}

echo "Seeded {$saved} district pages.\n";
echo "Published: " . implode(', ', array_column(array_filter($locations, static fn ($l) => $l['status'] === 'published'), 'title')) . "\n";
echo "Draft (too little stock to index yet): " . implode(', ', array_column(array_filter($locations, static fn ($l) => $l['status'] === 'draft'), 'district')) . "\n";
