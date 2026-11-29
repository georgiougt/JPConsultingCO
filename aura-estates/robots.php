<?php
/**
 * /robots.txt — generated so the Sitemap line carries the right absolute host
 * whichever domain the site ends up on.
 *
 * Disallow values are PATHS, not absolute URLs. A crawler matches the value
 * literally against the path it is about to request, so "Disallow: https://…"
 * matches nothing and silently leaves the directory open.
 */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

// Served at the host root in production; under a sub-path in the dev layout.
$prefix = base_url();
?>
User-agent: *
Allow: /

# Staff area and machinery — nothing here belongs in an index.
Disallow: <?= $prefix ?>/admin/
Disallow: <?= $prefix ?>/src/
Disallow: <?= $prefix ?>/storage/
Disallow: <?= $prefix ?>/bin/
Disallow: <?= $prefix ?>/uploads/.htaccess

# The search endpoint is a redirect, not a page — in each language.
<?php foreach (array_keys(locales()) as $locale): ?>
Disallow: <?= $prefix . localise_path('/search', $locale) ?>

<?php endforeach; ?>

# Filtered, sorted and paginated views are NOT blocked here, deliberately.
# They carry <meta name="robots" content="noindex, follow">, and a crawler that
# is refused the URL never reads that tag — it would drop them from the index
# by guesswork and, worse, never follow through to the listings that appear
# only on page two and beyond. Blocking the path and tagging the page are
# alternatives, not a pair; the tag is the one that keeps the links alive.

# Listing photographs should be indexed — they are half the reason a property
# page gets clicked out of an image search.
User-agent: Googlebot-Image
Allow: <?= $prefix ?>/uploads/

Sitemap: <?= absolute_url('/sitemap.xml') ?>
