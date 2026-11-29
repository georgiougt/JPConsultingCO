<?php
/**
 * JP CONSULTING CO — Layout Direction 2: "Neighbourhood Guide"
 * Area-first discovery: choose the place, then the property.
 *
 * Run locally:  php -S localhost:8002 -t neighbourhood-guide
 */

declare(strict_types=1);

require __DIR__ . '/../shared/helpers.php';

$data          = require __DIR__ . '/data/areas.php';
$search        = require __DIR__ . '/data/search.php';
$areas     = $data['areas'];
$filters   = $data['filters'];
$spotlight = $data['spotlight'];
$homes     = $data['homes'];

$pageTitle = 'JP Consulting Co — Where to live in Cyprus, area by area';
$navLinks  = [
    ['label' => 'Areas',        'href' => '#areas'],
    ['label' => 'A closer look','href' => '#spotlight'],
    ['label' => 'Homes',        'href' => '#homes'],
    ['label' => 'Buying guide', 'href' => '#guide'],
];

render(__DIR__ . '/partials/head.php',   ['pageTitle' => $pageTitle]);
render(__DIR__ . '/partials/header.php', ['navLinks'  => $navLinks]);
?>

<main>
    <?php render(__DIR__ . '/partials/hero.php',      ['areas' => $areas, 'search' => $search]); ?>
    <?php render(__DIR__ . '/partials/areas.php',     ['areas'     => $areas, 'filters' => $filters]); ?>
    <?php render(__DIR__ . '/partials/spotlight.php', ['spotlight' => $spotlight]); ?>
    <?php render(__DIR__ . '/partials/homes.php',     ['homes'     => $homes]); ?>
</main>

<?php render(__DIR__ . '/partials/footer.php', ['navLinks' => $navLinks]); ?>
