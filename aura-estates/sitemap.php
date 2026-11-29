<?php
/**
 * /sitemap.xml — generated from the database so it never goes stale.
 *
 * Every page is listed once per language, and each entry carries the full set
 * of xhtml:link alternates. That is the redundant-looking part and it is
 * required: an alternate set is only honoured when every member of the set
 * points back at every other, so each of the three entries repeats all three.
 *
 * Served through a rewrite (see router.php and .htaccess) because the file
 * itself has to answer to the .xml address search engines expect.
 */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

/**
 * One <url> per locale for a single English canonical path, cross-linked.
 */
$entry = static function (string $path, ?string $modified = null, string $frequency = 'weekly', string $priority = '0.6'): string {
    $alternates = '';
    foreach (locale_alternates($path) as $alternate) {
        $alternates .= '        <xhtml:link rel="alternate" hreflang="' . e($alternate['hreflang'])
            . '" href="' . e($alternate['href']) . '"/>' . "\n";
    }

    $xml = '';
    foreach (array_keys(locales()) as $locale) {
        $xml .= "    <url>\n";
        $xml .= '        <loc>' . e(site_origin() . base_url() . localise_path($path, $locale)) . "</loc>\n";
        if ($modified !== null && strtotime($modified)) {
            $xml .= '        <lastmod>' . date('Y-m-d', strtotime($modified)) . "</lastmod>\n";
        }
        $xml .= '        <changefreq>' . $frequency . "</changefreq>\n";
        $xml .= '        <priority>' . $priority . "</priority>\n";
        $xml .= $alternates;
        $xml .= "    </url>\n";
    }

    return $xml;
};

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
echo '        xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

// Static pages.
echo $entry('/', null, 'daily', '1.0');
echo $entry('/for-sale', null, 'daily', '0.9');
echo $entry('/for-rent', null, 'daily', '0.9');
echo $entry('/about', null, 'monthly', '0.5');
echo $entry('/blog', null, 'weekly', '0.6');
echo $entry('/contact', null, 'monthly', '0.5');

// District landing pages — the strongest commercial pages on the site.
foreach (locations_published() as $location) {
    echo $entry('/property-for-sale/' . $location['slug'], $location['updated_at'], 'weekly', '0.9');
}

// Every published property.
$properties = db()->query(
    "SELECT slug, updated_at FROM properties WHERE status <> 'draft' ORDER BY updated_at DESC"
)->fetchAll();
foreach ($properties as $property) {
    echo $entry('/property/' . $property['slug'], $property['updated_at'], 'weekly', '0.8');
}

// Every published article.
$posts = db()->query(
    "SELECT slug, updated_at FROM posts WHERE status = 'published' ORDER BY published_at DESC"
)->fetchAll();
foreach ($posts as $post) {
    echo $entry('/blog/' . $post['slug'], $post['updated_at'], 'monthly', '0.6');
}

echo '</urlset>' . "\n";
