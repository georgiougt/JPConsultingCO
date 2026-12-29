<?php
/**
 * Seed the database with the placeholder register.
 *
 * Run: php bin/seed.php [--fresh]
 * --fresh first deletes every property and article, with their photographs and
 * translations. All content here is illustrative and is
 * meant to be replaced through the admin panel.
 */

declare(strict_types=1);

// Command line only: over the web this would overwrite the client's work. Some
// hosts run cron through php-cgi, so ask about the request, not just the SAPI.
if (isset($_SERVER['REQUEST_METHOD'])) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../src/bootstrap.php';

$fresh = in_array('--fresh', $argv, true);

if ($fresh) {
    // Through the repositories, so that nothing is left to attach itself to the
    // new records: ids start again from 1.
    foreach (db()->query('SELECT id FROM properties')->fetchAll(PDO::FETCH_COLUMN) as $id) {
        property_delete((int) $id);
    }
    foreach (db()->query('SELECT id FROM posts')->fetchAll(PDO::FETCH_COLUMN) as $id) {
        post_delete((int) $id);
    }
    db()->exec("DELETE FROM sqlite_sequence WHERE name IN ('properties', 'posts')");
    echo "Cleared properties and posts.\n";
}

$properties = [
    [
        'ref' => 'REM-1042', 'title' => 'Villa Thalassa', 'intent' => 'sale',
        'district' => 'limassol', 'area' => 'germasogeia', 'type' => 'house', 'subtype' => 'villa',
        'price' => 4850000, 'beds' => 5, 'baths' => 6, 'covered' => 620, 'plot' => 1450,
        'year_built' => 2024, 'condition' => 'new', 'featured' => 1,
        'video' => 'assets/demo/villa-thalassa.mp4',
        'badges' => ['Sea View', 'New Build'],
        'image' => 'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg',
        'blurb' => 'Infinity-edge pool and 40m of private shoreline, minutes from Limassol Marina.',
        'description' => "Villa Thalassa occupies one of the last undeveloped frontline plots on the Amathus coast road, a stretch where the older villas were built in the 1980s and rarely change hands.\n\nThe house is arranged over three levels. The lower floor opens directly onto the shoreline terrace and holds the spa, gym and staff quarters. The main floor is a single 18-metre living space with a retractable glass wall to the pool deck, and the upper floor carries all five bedroom suites, each with its own sea-facing terrace.\n\nThe plot includes 40 metres of private shoreline with a permitted timber deck, and the property is sold with full title deeds.",
    ],
    [
        'ref' => 'REM-0987', 'title' => 'Casa Aphrodite', 'intent' => 'sale',
        'district' => 'paphos', 'area' => 'peyia', 'type' => 'house', 'subtype' => 'villa',
        'price' => 3290000, 'beds' => 4, 'baths' => 5, 'covered' => 480, 'plot' => 2100,
        'year_built' => 2022, 'condition' => 'resale', 'featured' => 1,
        'badges' => ['Beachfront', 'Exclusive'],
        'image' => 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg',
        'blurb' => 'Cantilevered living pavilion facing the Akamas peninsula sunset line.',
        'description' => "Set above the Peyia sea caves, Casa Aphrodite is a study in restraint: three stone volumes stepped into the slope, connected by a glazed spine that frames the Akamas headland from every room.\n\nThe living pavilion cantilevers four metres over the lower terrace, so the view from the main seating area is uninterrupted sea. Sunset falls directly along the axis of the pool between late March and September.\n\nThe property is offered furnished, to the specification of the original architect.",
    ],
    [
        'ref' => 'REM-1121', 'title' => 'The Olive Residence', 'intent' => 'sale',
        'district' => 'limassol', 'area' => 'pissouri', 'type' => 'house', 'subtype' => 'estate',
        'price' => 2740000, 'beds' => 4, 'baths' => 4, 'covered' => 410, 'plot' => 1800,
        'year_built' => 2018, 'condition' => 'renovated', 'featured' => 1,
        'badges' => ['Sea View', 'Turnkey'],
        'image' => 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg',
        'blurb' => 'Terraced stone-and-glass estate set in a mature grove of century-old olives.',
        'description' => "The Olive Residence sits on a terraced hillside above Pissouri Bay, within a grove of 60 olive trees, the oldest of which are over a century old and remain in production.\n\nThe house was rebuilt in 2018 behind its original dry-stone retaining walls. Living space is on one level, opening to a covered loggia that runs the full length of the south elevation, with the bay visible between the trees.\n\nA separate two-room guest cottage sits at the lower boundary of the plot.",
    ],
    [
        'ref' => 'REM-1160', 'title' => 'Marina Penthouse 21', 'intent' => 'sale',
        'district' => 'limassol', 'area' => 'marina', 'type' => 'apartment', 'subtype' => 'penthouse',
        'price' => 5600000, 'beds' => 3, 'baths' => 4, 'covered' => 355, 'plot' => 0,
        'year_built' => 2026, 'condition' => 'new', 'featured' => 1,
        'badges' => ['New Build', 'Berth Included'],
        'image' => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'blurb' => 'Full-floor penthouse with a private 18m berth and 270° harbour outlook.',
        'description' => "A full-floor penthouse on the last residential building of the marina's western arm, with lift access opening directly into the apartment.\n\nThe living space wraps the corner of the building, giving a 270-degree outlook across the harbour, the old town and the open sea. The wrap-around terrace runs to 120 square metres.\n\nAn 18-metre berth in the marina is included in the sale and transfers with the title.",
    ],
    [
        'ref' => 'REM-1014', 'title' => 'Villa Kyrenia Sands', 'intent' => 'sale',
        'district' => 'paphos', 'area' => 'coral-bay', 'type' => 'house', 'subtype' => 'villa',
        'price' => 1980000, 'beds' => 4, 'baths' => 3, 'covered' => 320, 'plot' => 960,
        'year_built' => 2020, 'condition' => 'resale', 'featured' => 0,
        'badges' => ['Sea View', 'Courtyard'],
        'image' => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
        'blurb' => 'Shaded courtyard villa a short walk from the Blue Flag beaches of Coral Bay.',
        'description' => "A courtyard villa four streets back from Coral Bay beach, arranged around a shaded central atrium that keeps the living space cool through August without air conditioning.\n\nThe house has a documented short-let history and is one of the few properties in this file sold with its forward bookings in place.",
    ],
    [
        'ref' => 'REM-1188', 'title' => 'Cape Greco House', 'intent' => 'sale',
        'district' => 'famagusta', 'area' => 'protaras', 'type' => 'house', 'subtype' => 'villa',
        'price' => 2150000, 'beds' => 5, 'baths' => 4, 'covered' => 445, 'plot' => 1250,
        'year_built' => 2025, 'condition' => 'new', 'featured' => 0,
        'badges' => ['New Build', 'Smart Home'],
        'image' => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
        'blurb' => 'Low-slung modernist villa framing the national-park headland and open sea.',
        'description' => "The last plot before the Cape Greco national park boundary, which means the eastern outlook cannot be built out.\n\nThe house is deliberately low — a single storey stretched along the contour, with a roof terrace as the only upper element. Full home automation is installed and commissioned.",
    ],
    [
        'ref' => 'REM-1203', 'title' => 'Aphrodite Hills Fairway Villa', 'intent' => 'sale',
        'district' => 'paphos', 'area' => 'aphrodite', 'type' => 'house', 'subtype' => 'villa',
        'price' => 1650000, 'beds' => 4, 'baths' => 4, 'covered' => 295, 'plot' => 880,
        'year_built' => 2015, 'condition' => 'resale', 'featured' => 0,
        'badges' => ['Golf', 'Resort Services'],
        'image' => 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg',
        'blurb' => 'On the seventh fairway inside the resort, with full access to the spa and clubhouse.',
        'description' => "Positioned on the seventh fairway with the tee box screened by mature planting, this villa comes with full resort membership: spa, clubhouse, tennis academy and the resort's managed rental programme.",
    ],
    [
        'ref' => 'REM-1210', 'title' => 'Old Town Townhouse', 'intent' => 'sale',
        'district' => 'nicosia', 'area' => 'old-town', 'type' => 'house',
        'price' => 720000, 'beds' => 3, 'baths' => 2, 'covered' => 210, 'plot' => 180,
        'year_built' => 1935, 'condition' => 'renovated', 'featured' => 0,
        'badges' => ['Listed Building', 'Courtyard'],
        'image' => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'blurb' => 'A listed 1930s townhouse inside the walls, restored around its original courtyard.',
        'description' => "Inside the Venetian walls, on a pedestrian lane a few minutes from Ledra Street. The restoration kept the original sandstone arches, timber ceilings and the courtyard's citrus trees, and added underfloor heating and a new services core.\n\nListed status applies to the street elevation and the courtyard walls.",
    ],
    [
        'ref' => 'REM-1215', 'title' => 'Mackenzie Beach Apartment', 'intent' => 'sale',
        'district' => 'larnaca', 'area' => 'mackenzie', 'type' => 'apartment',
        'price' => 545000, 'beds' => 2, 'baths' => 2, 'covered' => 118, 'plot' => 0,
        'year_built' => 2023, 'condition' => 'new', 'featured' => 0,
        'badges' => ['Sea View', 'Walk to Beach'],
        'image' => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
        'blurb' => 'Third-floor corner apartment one street back from the Mackenzie promenade.',
        'description' => "A corner apartment with a dual-aspect living room, one street back from the Mackenzie strip and a ten-minute drive from Larnaca airport.\n\nThe building has a rooftop pool and is managed by a resident committee.",
    ],
    [
        'ref' => 'REM-2001', 'title' => 'Marina Apartment, Long Let', 'intent' => 'rent',
        'district' => 'limassol', 'area' => 'marina', 'type' => 'apartment',
        'price' => 6500, 'beds' => 2, 'baths' => 2, 'covered' => 145, 'plot' => 0,
        'year_built' => 2021, 'condition' => 'resale', 'featured' => 1,
        'badges' => ['Furnished', 'Minimum 12 Months'],
        'image' => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'blurb' => 'Furnished two-bedroom on the marina promenade, available on a twelve-month lease.',
        'description' => "A furnished apartment on the promenade level of the marina, available on a minimum twelve-month lease. Service charges and the berth-holders' club membership are included in the monthly figure; utilities are not.",
    ],
    [
        'ref' => 'REM-2008', 'title' => 'Germasogeia Family Villa', 'intent' => 'rent',
        'district' => 'limassol', 'area' => 'potamos', 'type' => 'house', 'subtype' => 'villa',
        'price' => 4200, 'beds' => 4, 'baths' => 3, 'covered' => 260, 'plot' => 600,
        'year_built' => 2017, 'condition' => 'resale', 'featured' => 1,
        'badges' => ['Private Pool', 'Unfurnished'],
        'image' => 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg',
        'blurb' => 'Unfurnished four-bedroom with a private pool, in the school catchment.',
        'description' => "A family villa in Potamos Germasogeias, within walking distance of two international schools. Offered unfurnished on a two-year lease with a break at twelve months.\n\nGarden maintenance and pool servicing are included.",
    ],
    [
        'ref' => 'REM-2014', 'title' => 'Kato Paphos Seafront Flat', 'intent' => 'rent',
        'district' => 'paphos', 'area' => 'kato-paphos', 'type' => 'apartment',
        'price' => 1850, 'beds' => 2, 'baths' => 1, 'covered' => 96, 'plot' => 0,
        'year_built' => 2012, 'condition' => 'renovated', 'featured' => 0,
        'badges' => ['Furnished', 'Sea View'],
        'image' => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
        'blurb' => 'Renovated seafront two-bedroom on the Kato Paphos coastal path.',
        'description' => "Directly on the coastal path, renovated in 2024 and let furnished. Suitable for a long winter let or a twelve-month residential tenancy.",
    ],
    [
        'ref' => 'REM-2019', 'title' => 'Protaras Summer House', 'intent' => 'rent',
        'district' => 'famagusta', 'area' => 'pernera', 'type' => 'house',
        'price' => 3400, 'beds' => 3, 'baths' => 2, 'covered' => 165, 'plot' => 420,
        'year_built' => 2019, 'condition' => 'resale', 'featured' => 0,
        'badges' => ['Private Pool', 'Seasonal'],
        'image' => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
        'blurb' => 'Three-bedroom house with a pool, let by the season rather than the year.',
        'description' => "Let by the season — typically May to October — at the monthly figure shown. Winter lets are negotiated separately and are usually materially lower.",
    ],
];

// Somewhere in the middle of each area, so that the samples have a map.
$places = [
    'germasogeia' => [34.7180, 33.0890], 'peyia'     => [34.8840, 32.3830], 'pissouri'    => [34.6690, 32.7010],
    'marina'      => [34.6690, 33.0400], 'coral-bay' => [34.8560, 32.3660], 'protaras'    => [35.0125, 34.0580],
    'aphrodite'   => [34.6790, 32.6320], 'old-town'  => [35.1725, 33.3640], 'mackenzie'   => [34.8930, 33.6380],
    'potamos'     => [34.7010, 33.0870], 'pernera'   => [35.0290, 34.0410], 'kato-paphos' => [34.7560, 32.4130],
];

$inserted = 0;
foreach ($properties as $property) {
    $exists = db()->prepare('SELECT id FROM properties WHERE ref = ?');
    $exists->execute([$property['ref']]);
    if ($exists->fetchColumn()) {
        continue;
    }

    $property['slug']   = property_unique_slug($property['title']);
    $property['status'] = 'published';
    [$property['lat'], $property['lng']] = $places[$property['area']];
    $property['map_mode'] = 'area';
    property_save($property);
    $inserted++;
}

$posts = [
    [
        'title'    => 'What the 2026 Cyprus property market actually looks like',
        'category' => 'Market update',
        'image'    => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'excerpt'  => 'Transaction volumes, where the demand is coming from, and the two districts that behaved differently from the rest.',
        'body'     => "Every quarter we are asked the same question by clients who are watching from abroad: is now a reasonable time to buy in Cyprus? The honest answer is that the market has not moved as one for three years, and averages across the island hide more than they reveal.\n\n## Volumes against prices\n\nSales volumes and prices have not moved together. Volume is the more honest signal in a market this size, because a handful of large marina transactions can lift an average price without telling you anything about liquidity.\n\n## Limassol and Paphos diverged\n\nThe two busiest coastal districts behaved differently. Limassol is dominated by new-build apartments and the buyer is often relocating for work. Paphos is more villa-led and more discretionary, so it is slower to move in both directions.\n\n> The useful question is not whether the island is up or down, but whether the specific street you are buying on has stock coming.\n\n## What we tell clients\n\nBuy the location and the title, not the forecast. A property with clean deeds in a street that cannot be built out is easier to sell again in a soft patch than one bought on a projected yield.",
    ],
    [
        'title'    => 'Permanent residency by investment: how the process really runs',
        'category' => 'Residency',
        'image'    => 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg',
        'excerpt'  => 'The €300,000 threshold is the headline. The sequence, the documents and the timing are what determine whether an application is straightforward.',
        'body'     => "The fast-track permanent residency route is well documented and widely summarised, usually badly. What follows is the sequence as we see it run in practice, not a legal opinion — take one from a licensed Cyprus advocate before committing funds.\n\n## The threshold is a floor, not a target\n\nThe qualifying investment threshold is set in law and applies to the purchase price excluding VAT. Buying at exactly the threshold leaves no margin if any part of the purchase is later reclassified, which is why we generally advise clients to sit comfortably above it.\n\n## Sequence matters more than speed\n\nThe order in which funds move, deeds are lodged and the application is filed determines how long the file sits with the Civil Registry. Applications that arrive complete are decided far faster than applications that arrive early.\n\n## What slows a file down\n\nIn our experience it is almost always one of three things: funds that cannot be traced to a documented source, a property whose title is not yet separated, or a dependant whose status changes between filing and decision.\n\nWe coordinate with the client's own lawyer rather than acting as one. Current thresholds, fees and processing times should be confirmed directly, as they are revised periodically.",
    ],
    [
        'title'    => 'Buying off-plan in Limassol without inheriting someone else’s risk',
        'category' => 'Guides',
        'image'    => 'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg',
        'excerpt'  => 'Off-plan can be the only way into a building worth owning. These are the contract terms we will not let a client sign without.',
        'body'     => "Limassol's best new addresses sell out before completion, so off-plan is often the only route in. It is also where buyers take on risk they did not price.\n\n## Look at the developer's last three buildings\n\nNot the brochure — the buildings. Visit them, and if possible speak to a resident committee. Delivery record is the single most predictive piece of information available to you.\n\n## The terms that matter\n\nA staged payment schedule tied to certified construction milestones rather than dates. A specified completion date with a defined remedy if it slips. A retention held until snagging is signed off. Bank guarantees on deposits where the structure allows.\n\n## Deposit protection\n\nDeposits paid against a contract lodged with the Land Registry sit in a different risk position from deposits that are not. Lodging the contract is not optional in our practice.\n\n> If a developer resists lodging the contract, that is the answer to every other question you were going to ask.\n\nWe review contracts alongside the buyer's lawyer and will tell a client plainly when we think a building is not worth the terms attached to it.",
    ],
    [
        'title'    => 'Limassol Marina, five years on',
        'category' => 'Locations',
        'image'    => 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg',
        'excerpt'  => 'The berths, the service charges, and what to look at when you compare one unit with another.',
        'body'     => "The marina has settled into something more like a neighbourhood than a development, which changes how we advise on it.\n\n## Berths trade separately in practice\n\nA berth attached to a title is a materially different asset from a berth licensed annually. Both exist in the marina and buyers routinely conflate them.\n\n## Service charges\n\nService charges here are high by Cyprus standards and low by comparable Mediterranean marina standards. What matters is what they cover — in several buildings they include the residents' club, in others they do not.\n\n## Resale\n\nA frontline unit with an unobstructed harbour outlook and an interior unit are different purchases, even in the same building. Compare like with like, and ask what could be built in front.",
    ],
    [
        'title'    => 'Title deeds: the question to ask before anything else',
        'category' => 'Guides',
        'image'    => 'https://images.pexels.com/photos/1029599/pexels-photo-1029599.jpeg',
        'excerpt'  => 'Cyprus has a long history of properties sold before their deeds were separated. Here is how to establish where a property stands.',
        'body'     => "The single most useful question a buyer can ask about a Cyprus property is whether a separate title deed exists for that specific unit, in the seller's name, today.\n\n## Why it is not a formality\n\nA property can be legally sold, occupied and mortgaged while its title remains part of a parent deed. That is not necessarily a problem, but it changes what you are buying and how quickly you can resell.\n\n## Establishing the position\n\nA search at the Department of Lands and Surveys establishes the position. Ask your advocate to run one before you sign or pay anything, and ask to see the result.\n\n## Encumbrances\n\nThe same search reveals mortgages and memos registered against the property. A developer-level mortgage over a parent title is the case that most often surprises buyers late in a transaction.",
    ],
    [
        'title'    => 'What €1 million buys across the four coastal districts',
        'category' => 'Market update',
        'image'    => 'https://images.pexels.com/photos/2062426/pexels-photo-2062426.jpeg',
        'excerpt'  => 'The same budget, priced against Limassol, Paphos, Larnaca and Famagusta — and why the gap is wider than buyers expect.',
        'body'     => "A fixed budget is the clearest way to show how differently the coastal districts price. The comparison below is a general guide, not a valuation of any one property.\n\n## Limassol\n\nThe most expensive district by a wide margin. At this budget the realistic target is an apartment rather than a villa, and frontline is out of reach.\n\n## Paphos\n\nThe same budget buys a detached villa with a pool and a plot, usually a short drive rather than a walk from the sea.\n\n## Larnaca\n\nHistorically the value district, and the one that has moved most in the last two years as the airport corridor developed.\n\n## Famagusta\n\nSeasonal in character. Strong summer letting, quieter in winter, and priced accordingly.\n\n> Buyers who fix on a district before a budget usually end up compromising on the house. Buyers who do it the other way round rarely do.",
    ],
];

$postCount = 0;
$daysAgo   = 6;
foreach ($posts as $post) {
    $post['slug'] = post_unique_slug($post['title']);

    $exists = db()->prepare('SELECT id FROM posts WHERE title = ?');
    $exists->execute([$post['title']]);
    if ($exists->fetchColumn()) {
        continue;
    }

    $post['author']       = 'realestatemarket.cy';
    $post['status']       = 'published';
    $post['published_at'] = date('Y-m-d H:i:s', strtotime("-{$daysAgo} weeks"));
    $daysAgo += 3;

    post_save($post);
    $postCount++;
}

$first = auth_password_is_first(); // makes the first admin password if there is none

echo "Seeded {$inserted} properties and {$postCount} posts.\n";
echo $first
    ? 'Admin: /admin/ — the first password is in ' . realpath(auth_first_password_file()) . "\n"
        . "(PHP's dev server on this machine also accepts \"" . AUTH_DEFAULT_PASSWORD . "\" until it is changed.)\n"
    : "Admin: /admin/ — the password was changed in the panel and is kept.\n";
