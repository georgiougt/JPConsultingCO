<?php
/**
 * JP CONSULTING CO — Layout Direction 3: "Investor Hub"
 * Expat & investor fast-track hub (relocation, residency, yield).
 *
 * Run locally:  php -S localhost:8003 -t elysian-cyprus
 */

declare(strict_types=1);

require __DIR__ . '/../shared/helpers.php';

$content       = require __DIR__ . '/data/content.php';
$search        = require __DIR__ . '/data/search.php';
$wizard        = $content['wizard'];
$benefits      = $content['benefits'];
$stats         = $content['stats'];
$opportunities = $content['opportunities'];

$pageTitle = 'JP Consulting Co — Property, Residency & Yield for International Buyers';
$navLinks  = [
    ['label' => 'Why Cyprus',    'href' => '#why-cyprus'],
    ['label' => 'Opportunities', 'href' => '#opportunities'],
    ['label' => 'Residency',     'href' => '#wizard'],
    ['label' => 'About us',      'href' => '#about'],
];

render(__DIR__ . '/partials/head.php',   ['pageTitle' => $pageTitle]);
render(__DIR__ . '/partials/header.php', ['navLinks'  => $navLinks]);
?>

<main>
    <?php render(__DIR__ . '/partials/hero.php',          ['stats' => $stats, 'search' => $search]); ?>
    <?php render(__DIR__ . '/partials/wizard.php',        ['wizard'        => $wizard]); ?>
    <?php render(__DIR__ . '/partials/why-cyprus.php',    ['benefits'      => $benefits]); ?>
    <?php render(__DIR__ . '/partials/opportunities.php', ['opportunities' => $opportunities]); ?>
</main>

<?php render(__DIR__ . '/partials/footer.php', ['navLinks' => $navLinks]); ?>
