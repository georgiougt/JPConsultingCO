<?php
/** /property-for-sale/<district> — a district landing page. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$slug     = trim((string) ($_GET['district'] ?? ''));
$location = $slug !== '' ? location_find_by_slug($slug) : null;

if (!$location) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && current_path() !== '/property-for-sale/' . $location['slug']) {
    header('Location: ' . location_url($location), true, 301);
    exit;
}

$district = (string) $location['district'];
$stats    = location_stats($district);
$areas    = location_area_counts($district);
$vocab    = property_vocabulary();
$label    = $vocab['districts'][$district]['label'] ?? ucfirst($district);

// The listings themselves — the page is a landing page, not a second register,
// so it shows the best of the stock and sends the visitor to the full list.
$listings = properties_search([
    'intent'   => 'sale',
    'district' => $district,
    'sort'     => 'price-desc',
    'page'     => 1,
], 6);

$reading = posts_published(3);

page(
    [
        'title'       => page_title($location['title'] . ' | ' . t('location.title_suffix')),
        'description' => $location['meta_description'] !== ''
            ? $location['meta_description']
            : $location['intro'],
        'header'      => 'solid',
        'canonical'   => '/property-for-sale/' . $location['slug'],
        'image'       => $location['image'],
        'schema'      => [
            collection_page_schema(
                $location['title'],
                $location['meta_description'] !== '' ? $location['meta_description'] : $location['intro'],
                '/property-for-sale/' . $location['slug']
            ),
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('sale.h1'), 'path' => '/for-sale'],
                ['name' => $label, 'path' => '/property-for-sale/' . $location['slug']],
            ]),
            property_itemlist_schema($listings['items'], t('location.listings_title', ['place' => $label])),
        ],
    ],
    static function () use ($location, $label, $district, $stats, $areas, $listings, $reading): void {
        render(__DIR__ . '/partials/page-hero.php', [
            'eyebrow' => t('location.eyebrow'),
            'title'   => $location['title'],
            'lede'    => $location['intro'],
            'image'   => $location['image'],
            'record'  => $location,
        ]);
        ?>

        <!-- Figures read from the register, so they cannot drift out of date. -->
        <section class="border-b border-stone-200 bg-white py-10">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                <dl class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                    <div>
                        <dt class="text-[0.65rem] uppercase tracking-wider text-stone-500"><?= e(t('location.for_sale_now')) ?></dt>
                        <dd class="mt-1.5 font-display text-3xl font-semibold text-stone-900"><?= (int) $stats['total'] ?></dd>
                    </div>
                    <div>
                        <dt class="text-[0.65rem] uppercase tracking-wider text-stone-500"><?= e(t('location.price_range')) ?></dt>
                        <dd class="mt-1.5 font-display text-3xl font-semibold text-stone-900">
                            <?php if ($stats['low'] <= 0): ?>—<?php else: ?><?= e(euro_short($stats['low']) . ($stats['high'] > $stats['low'] ? '–' . euro_short($stats['high']) : '')) ?><?php endif; ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[0.65rem] uppercase tracking-wider text-stone-500"><?= e(t('location.per_m2')) ?></dt>
                        <dd class="mt-1.5 font-display text-3xl font-semibold text-stone-900">
                            <?= $stats['per_m2'] > 0 ? e(euro($stats['per_m2'])) : '—' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[0.65rem] uppercase tracking-wider text-stone-500"><?= e(t('location.to_rent')) ?></dt>
                        <dd class="mt-1.5 font-display text-3xl font-semibold text-stone-900"><?= (int) $stats['to_rent'] ?></dd>
                    </div>
                </dl>
                <p class="mt-5 text-xs text-stone-500">
                    <?= e(t('location.stats_note')) ?>
                </p>
            </div>
        </section>

        <!-- The editorial half: the reason this page deserves to exist. -->
        <section class="reveal bg-stone-50 py-16 sm:py-20">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1.5fr_1fr] lg:gap-16 lg:px-12">
                <div>
                    <?php render(__DIR__ . '/partials/untranslated.php', ['record' => $location]); ?>
                    <div<?= fallback_lang($location, 'body') ?>><?= post_body_html((string) $location['body']) ?></div>
                </div>

                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <?php if ($areas): ?>
                        <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-stone-200">
                            <h2 class="font-display text-xl font-medium text-stone-900"><?= e(t('location.stock_title')) ?></h2>
                            <p class="mt-2 text-sm leading-relaxed text-stone-600">
                                <?= e(t('location.stock_lede', ['place' => $label])) ?>
                            </p>
                            <ul class="mt-5 space-y-1">
                                <?php foreach ($areas as $area): ?>
                                    <li>
                                        <a href="<?= e(url('/for-sale')) ?>?district=<?= e($district) ?>&amp;area=<?= e($area['area']) ?>"
                                           class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm text-stone-700 transition-colors hover:bg-sand-50 hover:text-brand-700">
                                            <span><?= e($area['label']) ?></span>
                                            <span class="text-xs font-semibold text-stone-500"><?= (int) $area['total'] ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="mt-6 rounded-2xl bg-stone-900 p-7 text-stone-300">
                        <h2 class="font-display text-xl font-medium text-white"><?= e(t('location.missing_title')) ?></h2>
                        <p class="mt-3 text-sm leading-relaxed text-stone-300">
                            <?= e(t('location.missing_lede', ['place' => $label])) ?>
                        </p>
                        <a href="<?= e(url('/contact')) ?>"
                           class="mt-5 inline-flex rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                            <?= e(t('location.missing_cta')) ?>
                        </a>
                    </div>
                </aside>
            </div>
        </section>

        <!-- The register itself, filtered to this district. -->
        <?php if ($listings['items']): ?>
            <section class="reveal border-t border-stone-200 bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                        <div>
                            <h2 class="font-display text-3xl font-medium text-stone-900">
                                <?= e(t('location.listings_title', ['place' => $label])) ?>
                            </h2>
                            <p class="mt-2 text-sm text-stone-600">
                                <?= e(t('location.listings_lede', [
                                    'count' => $stats['total'] . ' '
                                        . t_plural('plural.property', (int) $stats['total']),
                                ])) ?>
                            </p>
                        </div>
                        <a href="<?= e(url('/for-sale')) ?>?district=<?= e($district) ?>"
                           class="group inline-flex items-center gap-2 self-start rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition-all duration-300 hover:border-brand-600 hover:bg-brand-600 hover:text-white md:self-auto">
                            <?= e(t('location.search_all', ['place' => $label])) ?>
                            <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($listings['items'] as $property): ?>
                            <?php render(__DIR__ . '/partials/property-card.php', ['property' => $property]); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Internal linking: the journal is where the long-form argument lives. -->
        <?php if ($reading): ?>
            <section class="reveal bg-stone-50 py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                    <h2 class="font-display text-2xl font-medium text-stone-900"><?= e(t('location.further')) ?></h2>
                    <ul class="mt-8 grid gap-7 sm:grid-cols-3">
                        <?php foreach ($reading as $post): ?>
                            <li class="group relative">
                                <p class="text-[0.65rem] font-semibold uppercase tracking-wider text-brand-700"><?= e(category_label($post['category'])) ?></p>
                                <h3 class="mt-2 font-display text-lg font-medium leading-snug text-stone-900 transition-colors group-hover:text-brand-700"<?= fallback_lang($post, 'title') ?>>
                                    <a href="<?= e(post_url($post)) ?>" class="after:absolute after:inset-0"><?= e($post['title']) ?></a>
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-stone-600"<?= fallback_lang($post, 'excerpt') ?>><?= e($post['excerpt']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>
        <?php endif; ?>
        <?php
    }
);
