<?php
/**
 * AURA GLASS CYPRUS — DESIGN 4: The Immersive Glassmorphic PropTech Portal
 *
 * Composition root: loads shared helpers, mock databases, executes dynamic PHP
 * search filtering, and renders modular glassmorphic partials.
 *
 * Local execution:
 *   php -S localhost:8080 -t .
 *   or: php -S localhost:8004 -t auraglass-cyprus
 */

declare(strict_types=1);

require_once __DIR__ . '/../shared/helpers.php';

// Load Data Sources
$allProperties = require __DIR__ . '/data/properties.php';
$districts     = require __DIR__ . '/data/districts.php';
$searchConfig  = require __DIR__ . '/data/search.php';

// Dynamic PHP Search Filter Processing
$intent    = isset($_GET['intent']) ? strtolower(trim((string) $_GET['intent'])) : 'all';
$type      = isset($_GET['type']) ? strtolower(trim((string) $_GET['type'])) : 'all';
$district  = isset($_GET['district']) ? strtolower(trim((string) $_GET['district'])) : 'all';
$beds      = isset($_GET['beds']) ? trim((string) $_GET['beds']) : 'any';
$maxPrice  = isset($_GET['max_price']) ? (int) $_GET['max_price'] : 0;

$filteredProperties = array_filter($allProperties, function (array $item) use ($intent, $type, $district, $beds, $maxPrice): bool {
    // 1. Filter by Intent (Buy / Rent)
    if ($intent !== 'all' && $intent !== '' && ($item['intent'] ?? '') !== $intent) {
        return false;
    }

    // 2. Filter by Property Type (Apartment / House)
    if ($type !== 'all' && $type !== '' && ($item['type'] ?? '') !== $type) {
        return false;
    }

    // 3. Filter by District
    if ($district !== 'all' && $district !== '' && ($item['district'] ?? '') !== $district) {
        return false;
    }

    // 4. Filter by Minimum Bedrooms
    if ($beds !== 'any' && $beds !== '' && is_numeric($beds)) {
        if (($item['beds'] ?? 0) < (int) $beds) {
            return false;
        }
    }

    // 5. Filter by Max Budget
    if ($maxPrice > 0 && ($item['price'] ?? 0) > $maxPrice) {
        return false;
    }

    return true;
});

// Re-index array keys for clean template looping
$filteredProperties = array_values($filteredProperties);

// Metadata
$pageTitle = 'JP Consulting Co — Cyprus Luxury Residences & PropTech Portal';
$pageDescription = 'Award-winning glassmorphic real estate seeker by JP Consulting Co Ltd. Verified title deeds, algorithmic yields, and direct pricing across Limassol, Paphos, Larnaca, and Nicosia.';
$navLinks  = [
    ['label' => 'Properties',  'href' => '#properties'],
    ['label' => 'Districts',   'href' => '#districts'],
    ['label' => 'Investment',  'href' => '#investment'],
    ['label' => 'PropTech',    'href' => '#investment'],
    ['label' => 'About',       'href' => '#about'],
];

// Render Modular Partials
render(__DIR__ . '/partials/head.php', [
    'pageTitle'       => $pageTitle,
    'pageDescription' => $pageDescription,
]);

render(__DIR__ . '/partials/navbar.php', [
    'navLinks' => $navLinks,
]);
?>

<main id="mainContent">
    <?php render(__DIR__ . '/partials/hero.php', [
        'searchConfig' => $searchConfig,
    ]); ?>

    <?php render(__DIR__ . '/partials/property-grid.php', [
        'properties' => $filteredProperties,
    ]); ?>

    <?php render(__DIR__ . '/partials/district-spotlight.php', [
        'districts' => $districts,
    ]); ?>

    <?php render(__DIR__ . '/partials/proptech-features.php'); ?>
</main>

<?php render(__DIR__ . '/partials/footer.php', [
    'navLinks' => $navLinks,
]); ?>
