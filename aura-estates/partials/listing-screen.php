<?php
/**
 * The shared body of /for-sale and /for-rent.
 * Both pages are the same screen with the intent pinned, so the difference
 * between them lives here rather than in two near-identical files.
 *
 * @var string $intent  'sale' | 'rent'
 */

declare(strict_types=1);

$search  = property_vocabulary();  // translated labels, not the raw file
$filters = property_filters_from_request($_GET);

// The page owns the intent — a stale intent in the query string cannot flip it.
$filters['intent'] = $intent;

$result = properties_search($filters, 9);

$copy = $intent === 'rent'
    ? [
        'title'   => t('rent.h1'),
        'eyebrow' => t('rent.eyebrow'),
        'lede'    => t('rent.lede'),
        'image'   => 'https://images.pexels.com/photos/2119713/pexels-photo-2119713.jpeg',
        'head'    => t('rent.head'),
        'meta'    => t('rent.meta'),
      ]
    : [
        'title'   => t('sale.h1'),
        'eyebrow' => t('sale.eyebrow'),
        'lede'    => t('sale.lede'),
        'image'   => 'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg',
        'head'    => t('sale.head'),
        'meta'    => t('sale.meta'),
      ];

// A filtered view is a slice of this page, not a page of its own: it would
// compete with the register for the same term and win nothing. The canonical
// already points here; noindex,follow stops the slice being indexed while
// still letting the crawler through to the listings it links.
$isFiltered = $filters['page'] > 1
    || ($filters['sort'] ?? 'newest') !== 'newest'
    || (bool) array_filter(
        $filters,
        static fn ($value, string $key): bool => !in_array($key, ['intent', 'sort', 'page'], true)
            && $value !== null
            && $value !== '',
        ARRAY_FILTER_USE_BOTH
    );

page(
    [
        'title'       => $copy['head'] . ' — ' . site('name'),
        'description' => $copy['meta'],
        'header'      => 'solid',
        'canonical'   => $intent === 'rent' ? '/for-rent' : '/for-sale',
        'image'       => $copy['image'],
        'robots'      => $isFiltered ? 'noindex, follow' : '',
        'schema'      => [
            collection_page_schema(
                $copy['title'],
                $copy['meta'],
                $intent === 'rent' ? '/for-rent' : '/for-sale'
            ),
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => $copy['title'], 'path' => $intent === 'rent' ? '/for-rent' : '/for-sale'],
            ]),
            property_itemlist_schema($result['items'], $copy['title']),
        ],
    ],
    static function () use ($copy, $search, $filters, $result, $intent): void {
        render(__DIR__ . '/page-hero.php', [
            'eyebrow' => $copy['eyebrow'],
            'title'   => $copy['title'],
            'lede'    => $copy['lede'],
            'image'   => $copy['image'],
        ]);
        ?>
        <section class="border-b border-stone-200 bg-white py-8">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                <?php render(__DIR__ . '/search.php', [
                    'search'  => $search,
                    'values'  => $filters,
                    'variant' => 'panel',
                ]); ?>
            </div>
        </section>
        <?php
        // Guides to the districts we publish — the landing pages rather than a
        // filter, because these are the pages that carry the editorial content.
        $guides = $intent === 'sale' ? locations_published() : [];
        if ($guides):
            ?>
            <section class="border-b border-stone-200 bg-white pb-8">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-5 sm:px-8 lg:px-12">
                    <span class="text-xs font-semibold uppercase tracking-wider text-stone-500"><?= e(t('register.guides')) ?></span>
                    <?php foreach ($guides as $guide): ?>
                        <a href="<?= e(location_url($guide)) ?>"
                           class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                            <?= e($guide['title']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif;

        render(__DIR__ . '/listings.php', [
            'result'  => $result,
            'filters' => $filters,
            'intent'  => $intent,
        ]);
    }
);
