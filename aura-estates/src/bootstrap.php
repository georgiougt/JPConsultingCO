<?php
/**
 * Single entry point for every page: helpers, database, repositories, config.
 * Public pages require this file and nothing else.
 */

declare(strict_types=1);

require_once __DIR__ . '/errors.php';
install_error_handling();

// Enquiry times, publication dates and the inbox are all read in Cyprus.
date_default_timezone_set('Asia/Nicosia');

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/url.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/translations.php';
require_once __DIR__ . '/properties.php';
require_once __DIR__ . '/posts.php';
require_once __DIR__ . '/locations.php';
require_once __DIR__ . '/enquiries.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/throttle.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/uploads.php';

if (!function_exists('site')) {
    /** Site-wide brand details; site('phone') reads one key. */
    function site(?string $key = null): mixed
    {
        static $config = null;
        $config ??= require __DIR__ . '/config.php';

        return $key === null ? $config : ($config[$key] ?? null);
    }
}

if (!function_exists('nav_links')) {
    function nav_links(): array
    {
        // href stays the English canonical path in every language; url() does
        // the translating. See src/i18n.php.
        return [
            ['label' => t('nav.for_sale'), 'href' => '/for-sale'],
            ['label' => t('nav.for_rent'), 'href' => '/for-rent'],
            ['label' => t('nav.about'),    'href' => '/about'],
            ['label' => t('nav.blog'),     'href' => '/blog'],
            ['label' => t('nav.contact'),  'href' => '/contact'],
        ];
    }
}

if (!function_exists('page')) {
    /**
     * Render a full public page: head, header, the body callback, footer.
     * $options: title, description, header ('solid'|'transparent'),
     * canonical (in-site path), image (share card), type ('website'|'article'),
     * schema (schema.org nodes), robots (indexing directive).
     */
    function page(array $options, callable $body): void
    {
        render(__DIR__ . '/../partials/head.php', [
            'pageTitle'   => $options['title'] ?? site('name'),
            'description' => $options['description'] ?? '',
            'canonical'   => $options['canonical'] ?? null,
            'ogImage'     => $options['image'] ?? null,
            'ogType'      => $options['type'] ?? 'website',
            'schema'      => $options['schema'] ?? [],
            'robots'      => $options['robots'] ?? '',
        ]);
        render(__DIR__ . '/../partials/header.php', [
            'navLinks' => nav_links(),
            'variant'  => $options['header'] ?? 'solid',
        ]);

        echo '<main id="top">';
        $body();
        echo '</main>';

        render(__DIR__ . '/../partials/footer.php', ['navLinks' => nav_links()]);
    }
}
