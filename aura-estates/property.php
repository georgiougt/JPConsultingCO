<?php
/** /property/<slug> — one listing in full, with an enquiry form. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

// See contact.php: the session must be open before any output is sent.
session_start_once();

$slug     = is_string($_GET['ref'] ?? null) ? trim($_GET['ref']) : '';
$property = $slug !== '' ? property_find_by_slug($slug) : null;
$posted   = $_SERVER['REQUEST_METHOD'] === 'POST';

if (!$property || $property['status'] === 'draft') {
    if ($posted) {
        // Withdrawn or renamed while the form was open: the enquiry still
        // counts, so the contact page takes it over.
        $about = $property ? $property['ref'] . ' — ' . $property['title'] : $slug;
        require __DIR__ . '/contact.php';
        exit;
    }

    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// One address per listing. The old /property?ref=… form and a lookup by
// reference (/property/rem-1042) both redirect to the slug URL.
if (!$posted && current_path() !== '/property/' . $property['slug']) {
    header('Location: ' . property_url($property), true, 301);
    exit;
}

['input' => $input, 'errors' => $errors, 'notice' => $notice, 'sent' => $sent]
    = enquiry_process('property', $property);

$similar      = property_similar($property, 3);
$statusLabels = property_status_labels();
$vocab        = property_vocabulary();

$isRent = $property['intent'] === 'rent';
$area   = static fn (int $size): string => $size > 0 ? number_format($size) . ' ' . t('unit.sqm') : '';

// Whatever is blank or nought is left out: land has no bedrooms to report.
$facts = array_filter([
    t('property.reference')  => $property['ref'],
    t('property.type')       => $property['type_label'],
    t('search.zoning')       => $vocab['zonings'][$property['zoning']] ?? '',
    t('property.bedrooms')   => $property['beds'] > 0 ? (string) $property['beds'] : '',
    t('property.bathrooms')  => $property['baths'] > 0 ? (string) $property['baths'] : '',
    t('property.covered')    => $area($property['covered']),
    t('property.plot')       => $area($property['plot']),
    t('property.year_built') => $property['year_built'] ? (string) $property['year_built'] : '',
    t('property.condition')  => $property['condition'] !== 'any' ? $vocab['conditions'][$property['condition']] ?? '' : '',
    // "Published" is the office's word. A visitor needs to know when it is not.
    t('property.status')     => $property['status'] !== 'published' ? $statusLabels[$property['status']] ?? '' : '',
]);

/** The two or three figures shown beside the price. */
$headline = array_filter([
    t_plural('card.bed', $property['beds'])   => $property['beds'],
    t_plural('card.bath', $property['baths']) => $property['baths'],
    t('unit.sqm')                             => $property['covered'] ?: $property['plot'],
]);

page(
    [
        // The bed count and the type in the title: what a searcher scans a
        // result list for. Land has no bedrooms, so it says so instead of
        // advertising a nought-bedroom plot.
        // Built from a per-language pattern, not concatenation: the word order
        // and the case of the bedroom count both differ between the three.
        'title'       => page_title(t(
            (int) $property['beds'] > 0
                ? 'property.title_pattern'
                : 'property.title_pattern_noBeds',
            [
                'name'     => $property['title'],
                'location' => $property['location'],
                'beds'     => (int) $property['beds'],
                'bedword'  => t_plural('plural.bed', (int) $property['beds']),
                'type'     => mb_strtolower($property['type_label']),
                'intent'   => $isRent
                    ? t('property.title_rent')
                    : t('property.title_sale'),
            ]
        )),
        'description' => $property['blurb'],
        'header'      => 'solid',
        'canonical'   => '/property/' . $property['slug'],
        'image'       => $property['image'],
        'robots'      => $sent ? 'noindex, follow' : '',
        'schema'      => [
            property_schema($property),
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                [
                    'name' => $isRent ? t('rent.h1') : t('sale.h1'),
                    'path' => $isRent ? '/for-rent' : '/for-sale',
                ],
                ['name' => $property['title'], 'path' => '/property/' . $property['slug']],
            ]),
        ],
    ],
    static function () use ($property, $facts, $headline, $isRent, $statusLabels, $similar, $errors, $sent, $notice, $input): void {
        $label    = 'text-[0.65rem] font-semibold uppercase tracking-widest text-stone-600';
        $whatsapp = (string) site('whatsapp');
        ?>

        <!-- Photographs -->
        <section class="bg-stone-900">
            <div class="mx-auto max-w-7xl px-5 pt-5 sm:px-8 sm:pt-8 lg:px-12">
                <?php render(__DIR__ . '/partials/gallery.php', ['property' => $property]); ?>
            </div>

            <!-- Breadcrumb -->
            <nav class="mx-auto mt-3 max-w-7xl px-5 pb-5 text-xs text-stone-400 sm:mt-4 sm:pb-6 sm:px-8 lg:px-12" aria-label="<?= e(t('property.breadcrumb')) ?>">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="<?= e(url('/')) ?>" class="inline-block py-2 transition-colors hover:text-sand-300"><?= e(t('property.home')) ?></a></li>
                    <li aria-hidden="true">/</li>
                    <li>
                        <a href="<?= e(url($isRent ? '/for-rent' : '/for-sale')) ?>"
                           class="inline-block py-2 transition-colors hover:text-sand-300">
                            <?= e($isRent ? t('property.for_rent') : t('property.for_sale')) ?>
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li class="text-stone-300" aria-current="page"<?= fallback_lang($property, 'title') ?>><?= e($property['title']) ?></li>
                </ol>
            </nav>
        </section>

        <section class="bg-stone-50 py-10 sm:py-16 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)] lg:gap-16 lg:px-12">

                <!-- Narrative -->
                <div>
                    <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-brand-700">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <?= e($property['location']) ?>
                    </p>

                    <h1 class="mt-3 font-display text-4xl font-medium leading-tight text-stone-900 sm:text-5xl"<?= fallback_lang($property, 'title') ?>>
                        <?= e($property['title']) ?>
                    </h1>

                    <!-- On a small screen the price panel is far below, so the
                         figures that decide the matter come first. -->
                    <div class="mt-6 border-y border-stone-200 py-5 lg:hidden">
                        <p class="<?= $label ?>"><?= e($isRent ? t('card.rent') : t('card.price')) ?></p>
                        <p class="mt-1 font-display text-3xl font-semibold text-stone-900"><?= e(property_price_label($property)) ?></p>
                        <?php if ($headline): ?>
                            <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm text-stone-600">
                                <?php foreach ($headline as $unit => $figure): ?>
                                    <li><span class="font-semibold text-stone-900"><?= number_format($figure) ?></span> <?= e($unit) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <?php if ($property['badges'] || $property['status'] !== 'published'): ?>
                        <ul class="mt-5 flex flex-wrap gap-2">
                            <?php if ($property['status'] !== 'published'): ?>
                                <li class="rounded-full bg-stone-900 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-white">
                                    <?= e($statusLabels[$property['status']] ?? $property['status']) ?>
                                </li>
                            <?php endif; ?>
                            <?php foreach ($property['badges'] as $badge): ?>
                                <li class="rounded-full border border-stone-300 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-stone-700">
                                    <?= e(badge_label($badge)) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <p class="mt-8 font-display text-xl leading-relaxed text-stone-800 sm:text-2xl sm:leading-relaxed"<?= fallback_lang($property, 'blurb') ?>>
                        <?= e($property['blurb']) ?>
                    </p>

                    <div class="mt-6 border-t border-stone-200 pt-6">
                        <?php render(__DIR__ . '/partials/untranslated.php', ['record' => $property]); ?>
                        <?php foreach (preg_split("/\n\s*\n/", trim((string) $property['description'])) ?: [] as $para): ?>
                            <?php if (trim($para) !== ''): ?>
                                <p class="mt-5 max-w-prose text-base leading-relaxed text-stone-700 first-of-type:mt-0"<?= fallback_lang($property, 'description') ?>><?= nl2br(e(trim($para))) ?></p>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Specification -->
                    <h2 class="mt-12 font-display text-2xl font-medium text-stone-900"><?= e(t('property.specification')) ?></h2>
                    <dl class="mt-5 grid grid-cols-2 gap-x-8 gap-y-5 border-t border-stone-200 pt-6 sm:grid-cols-3">
                        <?php foreach ($facts as $term => $value): ?>
                            <div>
                                <dt class="<?= $label ?>"><?= e($term) ?></dt>
                                <dd class="mt-1.5 text-sm font-medium text-stone-900"><?= e($value) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                    <?php if ($property['video'] !== '') {
                        render(__DIR__ . '/partials/property-video.php', ['property' => $property]);
                    } ?>
                    <?php if ($map = property_map($property)) {
                        render(__DIR__ . '/partials/property-map.php', ['property' => $property, 'map' => $map]);
                    } ?>

                    <p class="mt-10 rounded-xl bg-sand-50 px-5 py-4 text-xs leading-relaxed text-stone-600 ring-1 ring-sand-200">
                        <?= e(t('property.disclaimer')) ?>
                    </p>
                </div>

                <!-- Price and enquiry -->
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div id="enquire" class="scroll-mt-20 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 sm:p-8 lg:p-7">
                        <div class="hidden border-b border-stone-200 pb-6 lg:block">
                            <p class="<?= $label ?>"><?= e($isRent ? t('card.rent') : t('card.price')) ?></p>
                            <p class="mt-1.5 font-display text-3xl font-semibold text-stone-900 xl:text-4xl">
                                <?= e(property_price_label($property)) ?>
                            </p>
                            <?php if ($headline): ?>
                                <ul class="mt-5 flex gap-7 text-xs text-stone-600">
                                    <?php foreach ($headline as $unit => $figure): ?>
                                        <li><span class="block font-display text-xl text-stone-900"><?= number_format($figure) ?></span><?= e($unit) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <?php if ($sent): ?>
                            <div class="rounded-xl bg-sand-50 p-5 ring-1 ring-sand-200 lg:mt-6" role="status" tabindex="-1" data-form-answer>
                                <h2 class="font-display text-xl text-stone-900"><?= e(t('property.sent_title')) ?></h2>
                                <p class="mt-2 text-sm leading-relaxed text-stone-700">
                                    <?= e(t('property.sent_lede', ['ref' => $property['ref']])) ?>
                                </p>
                            </div>
                        <?php else: ?>
                            <h2 class="font-display text-xl text-stone-900 lg:mt-6"><?= e(t('property.enquire_about', ['ref' => $property['ref']])) ?></h2>
                            <?php render(__DIR__ . '/partials/enquiry-form.php', [
                                'action'  => property_url($property) . '#enquire',
                                'input'   => $input,
                                'errors'  => $errors,
                                'notice'  => $notice,
                                'compact' => true,
                            ]); ?>
                        <?php endif; ?>

                        <p class="mt-5 border-t border-stone-200 pt-5 text-sm text-stone-600">
                            <?= e(t('property.or_call')) ?>
                            <a href="tel:<?= e(site('phone_href')) ?>" class="whitespace-nowrap font-semibold text-brand-700 hover:underline"><?= e(site('phone')) ?></a>
                        </p>
                    </div>
                </aside>
            </div>
        </section>

        <?php if ($similar): ?>
            <section class="reveal border-t border-stone-200 bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                    <h2 class="font-display text-3xl font-medium text-stone-900"><?= e(t('property.similar')) ?></h2>
                    <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($similar as $other): ?>
                            <?php render(__DIR__ . '/partials/property-card.php', ['property' => $other]); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Call, message or enquire without scrolling back for it. -->
        <div class="action-bar flex gap-2.5 lg:hidden" data-action-bar>
            <a href="tel:<?= e(site('phone_href')) ?>"
               class="flex flex-1 items-center justify-center gap-2 rounded-full border border-stone-400 bg-white px-3 py-3 text-sm font-semibold text-stone-900">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293a12.04 12.04 0 0 1-7.143-7.143l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102A1.125 1.125 0 0 0 5.872 2.25H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
                <?= e(t('property.call')) ?>
            </a>
            <?php if ($whatsapp !== ''): ?>
                <a href="https://wa.me/<?= e($whatsapp) ?>?text=<?= e(rawurlencode($property['ref'] . ' — ' . $property['title'])) ?>"
                   rel="noopener"
                   class="flex flex-1 items-center justify-center rounded-full border border-stone-400 bg-white px-3 py-3 text-sm font-semibold text-stone-900">WhatsApp</a>
            <?php endif; ?>
            <a href="#enquire"
               class="flex flex-1 items-center justify-center rounded-full bg-brand-600 px-3 py-3 text-sm font-semibold text-white"><?= e(t('nav.enquire')) ?></a>
        </div>
        <?php
    }
);
