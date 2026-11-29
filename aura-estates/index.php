<?php
/**
 * JP CONSULTING CO — Layout Direction 1: "Coastal Luxury"
 * Home page: hero + quick search, featured listings, residency strip, journal.
 *
 * Run locally:  php -S localhost:8080 -t . router.php   (from the repository root)
 */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$search    = property_vocabulary();  // translated labels, not the raw file
$lifestyle = (require __DIR__ . '/data/properties.php')['lifestyle'];
$featured  = properties_featured(6);
$journal   = posts_published(3);
$counts    = property_counts();

// The home page is the one that has to rank for the head term, so the title
// leads with what people search for and carries the brand at the end, where a
// truncated result still reads correctly.
page(
    [
        'title'       => t('home.title') . ' — ' . site('name'),
        'description' => t('home.description'),
        'header'      => 'transparent',
        'canonical'   => '/',
        'schema'      => [
            property_itemlist_schema($featured, t('featured.title')),
            faq_schema(home_faqs()),
        ],
    ],
    static function () use ($search, $featured, $lifestyle, $journal, $counts): void {
        render(__DIR__ . '/partials/hero.php',      ['search'    => $search, 'counts' => $counts]);
        render(__DIR__ . '/partials/featured.php',  ['featured'  => $featured, 'counts' => $counts]);
        render(__DIR__ . '/partials/lifestyle.php', ['lifestyle' => $lifestyle]);
        render(__DIR__ . '/partials/faq.php',       ['faqs'      => home_faqs()]);
        render(__DIR__ . '/partials/journal.php',   ['journal'   => $journal]);
    }
);
