<?php
/**
 * Document head — shared by every public page.
 *
 * @var string $pageTitle
 * @var string $description
 * @var string $canonical    in-site path this page should be indexed under
 * @var string $ogImage      stored image reference for the share card
 * @var string $ogType       'website' | 'article'
 * @var array  $schema       schema.org nodes for this page, appended to the graph
 * @var string $robots       indexing directive, when it is not the default
 */
$description = $description ?? '';
$ogType      = $ogType ?? 'website';
$schema      = $schema ?? [];
$robots      = $robots ?? '';

// Filtered and paginated views are the same page as far as search engines are
// concerned, so the canonical drops the query string unless a page sets its own.
$canonicalUrl = absolute_url($canonical ?? current_path());
$shareImage   = absolute_image($ogImage ?? default_share_image(), 1200, 630);
$metaText     = $description !== ''
    ? $description
    : t('home.description');

// A missing page has no address worth declaring and no translations.
$isError = http_response_code() === 404;

// The typefaces this language's first screen needs; the rest load on demand.
$fonts = [
    'en' => ['playfair-display-latin-wght-normal', 'inter-latin-wght-normal'],
    'ru' => ['playfair-display-cyrillic-wght-normal', 'inter-cyrillic-wght-normal', 'inter-latin-wght-normal'],
    'el' => ['noto-serif-display-greek-wght-normal', 'inter-greek-wght-normal', 'inter-latin-wght-normal'],
][current_locale()] ?? [];
?>
<!DOCTYPE html>
<html lang="<?= e(locales()[current_locale()]['hreflang']) ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <!-- .js switches on whatever only works with a script. If app.js has not
         run by the time the page is ready, it is taken off again and the page
         shows everything. -->
    <script>
        document.documentElement.classList.add('js');
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.jpReady) { document.documentElement.classList.remove('js'); }
        });
    </script>
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaText) ?>">
<?php if (!$isError): ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <!-- Language versions. The set must be reciprocal and must include a self-
         reference, or it is discarded wholesale rather than partly honoured. -->
<?php foreach (locale_alternates($canonical ?? current_path()) as $alternate): ?>
    <link rel="alternate" hreflang="<?= e($alternate['hreflang']) ?>" href="<?= e($alternate['href']) ?>">
<?php endforeach; ?>
<?php endif; ?>
<?php if ($robots !== ''): ?>
    <meta name="robots" content="<?= e($robots) ?>">
<?php else: ?>
    <!-- max-image-preview:large is what makes a listing photograph, rather than
         a thumbnail, appear beside the result. -->
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<?php endif; ?>

    <!-- Share cards: without these a shared listing renders as a bare grey box. -->
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e(site('name')) ?>">
    <meta property="og:locale" content="<?= e(locales()[current_locale()]['og']) ?>">
<?php foreach (locales() as $code => $locale): ?>
<?php     if ($code !== current_locale()): ?>
    <meta property="og:locale:alternate" content="<?= e($locale['og']) ?>">
<?php     endif; ?>
<?php endforeach; ?>
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaText) ?>">
<?php if (!$isError): ?>
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
<?php endif; ?>
    <meta property="og:image" content="<?= e($shareImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaText) ?>">
    <meta name="twitter:image" content="<?= e($shareImage) ?>">

    <link rel="icon" href="<?= e(asset('assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="icon" href="<?= e(asset('assets/favicon-32.png')) ?>" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= e(asset('assets/apple-touch-icon.png')) ?>">
    <meta name="theme-color" content="#1c1917">

    <!-- No ?v= on these: the address must match the one in the stylesheet. -->
<?php foreach ($fonts as $font): ?>
    <link rel="preload" href="<?= e(base_url() . '/assets/fonts/' . $font . '.woff2') ?>" as="font" type="font/woff2" crossorigin>
<?php endforeach; ?>

    <!-- Built stylesheet. Tailwind used to arrive as a CDN script that
         generated CSS in the browser on every page load; it is now compiled
         to a static file by `npm run build`. -->
    <link rel="stylesheet" href="<?= e(asset('assets/tailwind.css')) ?>">

    <!-- The agency, the site and whatever this page is: one graph, so the
         nodes can reference each other by @id instead of repeating themselves. -->
<?php
$graph = array_merge([organization_schema(), website_schema()], $schema);
?>
    <script type="application/ld+json"><?= json_encode(
        ['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?></script>
</head>
<body class="bg-stone-50 font-sans text-stone-900 antialiased">
