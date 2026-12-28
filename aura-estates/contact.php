<?php
/** /contact — enquiry form, offices and direct contact options. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

// The CSRF token needs its session cookie, and cookies are headers: start the
// session before the first byte of the page is written, not when the form is
// rendered halfway down it.
session_start_once();

// Keys stay English: they are stored on the enquiry and read by staff, who
// work in one language whatever the visitor filled the form in.
$subjects = [
    'Buying'     => t('contact.subj_buying'),
    'Selling'    => t('contact.subj_selling'),
    'Renting'    => t('contact.subj_renting'),
    'Letting'    => t('contact.subj_letting'),
    'Residency'  => t('contact.subj_residency'),
    'Other'      => t('contact.subj_other'),
];

// $about is set when property.php hands over an enquiry about a listing that is
// no longer online.
['input' => $input, 'errors' => $errors, 'notice' => $notice, 'sent' => $sent]
    = enquiry_process('contact', null, $subjects, $about ?? '');

$offices = [
    [
        'city'  => city_label('Limassol'),
        'note'  => t('office.head'),
        'lines' => site('address'),
        'phone' => site('phone'),
        'hours' => t('office.hours_lim'),
    ],
    [
        'city'  => city_label('Larnaca'),
        'note'  => t('office.eastern'),
        'lines' => ['Athinon Avenue 42', 'Finikoudes', '6023 Larnaca'],
        'phone' => '+357 24 000 000',
        'hours' => t('office.hours_lar'),
    ],
    [
        'city'  => city_label('London'),
        'note'  => t('office.appointment'),
        'lines' => ['14 Hanover Square', 'Mayfair', 'London W1S 1HP'],
        'phone' => '+44 20 0000 0000',
        'hours' => t('office.hours_lon'),
    ],
];

page(
    [
        'title'       => page_title(t('contact.head')),
        'description' => t('contact.description', ['phone' => site('phone')]),
        'canonical'   => '/contact',
        'robots'      => $sent ? 'noindex, follow' : '',
        'schema'      => [
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('nav.contact'), 'path' => '/contact'],
            ]),
            ['@type' => 'ContactPage', 'url' => absolute_url('/contact'),
             'about' => ['@id' => organization_id()]],
        ],
        'header'      => 'solid',
        'image'       => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg',
    ],
    static function () use ($subjects, $errors, $sent, $notice, $input, $offices): void {
        render(__DIR__ . '/partials/page-hero.php', [
            'eyebrow' => t('contact.eyebrow'),
            'title'   => t('contact.h1'),
            'lede'    => t('contact.lede'),
            'image'   => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg',
        ]);
        ?>

        <section class="bg-stone-50 py-10 sm:py-20">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] lg:items-start lg:gap-16 lg:px-12">

                <!-- Enquiry form -->
                <div id="enquire" class="scroll-mt-20 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 sm:p-10">
                    <?php if ($sent): ?>
                        <div class="py-10 text-center" role="status" tabindex="-1" data-form-answer>
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sand-100">
                                <svg class="h-7 w-7 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </div>
                            <h2 class="mt-6 font-display text-3xl font-medium text-stone-900"><?= e(t('contact.sent_title')) ?></h2>
                            <p class="mx-auto mt-4 max-w-md text-base leading-relaxed text-stone-600">
                                <?= e(t('contact.sent_lede')) ?>
                                <a href="tel:<?= e(site('phone_href')) ?>" class="font-semibold text-brand-700 hover:underline"><?= e(site('phone')) ?></a>
                            </p>
                            <a href="<?= e(url('/for-sale')) ?>"
                               class="mt-8 inline-flex rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700">
                                <?= e(t('contact.sent_cta')) ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <h2 class="font-display text-3xl font-medium text-stone-900"><?= e(t('contact.form_title')) ?></h2>
                        <p class="mt-3 text-sm leading-relaxed text-stone-600">
                            <?= e(t('contact.form_lede')) ?>
                        </p>

                        <?php render(__DIR__ . '/partials/enquiry-form.php', [
                            'action'   => url('/contact') . '#enquire',
                            'input'    => $input,
                            'errors'   => $errors,
                            'notice'   => $notice,
                            'subjects' => $subjects,
                        ]); ?>
                    <?php endif; ?>
                </div>

                <!-- Direct contact -->
                <aside>
                    <div class="rounded-2xl bg-stone-900 p-8 text-stone-300">
                        <h2 class="font-display text-2xl font-medium text-white"><?= e(t('contact.speak_now')) ?></h2>
                        <dl class="mt-6 space-y-5 text-sm">
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-stone-400"><?= e(t('contact.telephone')) ?></dt>
                                <dd class="mt-1">
                                    <a href="tel:<?= e(site('phone_href')) ?>" class="font-display text-2xl text-white transition-colors hover:text-sand-300">
                                        <?= e(site('phone')) ?>
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-stone-400"><?= e(t('contact.email')) ?></dt>
                                <dd class="mt-1">
                                    <a href="mailto:<?= e(site('email')) ?>" class="text-base text-white transition-colors hover:text-sand-300">
                                        <?= e(site('email')) ?>
                                    </a>
                                </dd>
                            </div>
                            <?php if ((string) site('reg') !== ''): ?>
                                <div>
                                    <dt class="text-xs uppercase tracking-wider text-stone-400"><?= e(t('contact.registration')) ?></dt>
                                    <dd class="mt-1 text-base text-white"><?= e(t('contact.reg_no', ['reg' => site('reg')])) ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>
                    </div>

                    <ul class="mt-6 space-y-4">
                        <?php foreach ($offices as $office): ?>
                            <li class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                                <div class="flex items-baseline justify-between gap-3">
                                    <h3 class="font-display text-xl font-medium text-stone-900"><?= e($office['city']) ?></h3>
                                    <span class="text-[0.65rem] uppercase tracking-wider text-brand-700"><?= e($office['note']) ?></span>
                                </div>
                                <address class="mt-3 text-sm not-italic leading-relaxed text-stone-600">
                                    <?= e(implode(', ', $office['lines'])) ?>
                                </address>
                                <p class="mt-2 text-sm">
                                    <a href="tel:<?= e(str_replace(' ', '', $office['phone'])) ?>"
                                       class="inline-block py-1 font-medium text-brand-700 hover:underline"><?= e($office['phone']) ?></a>
                                </p>
                                <p class="mt-1 text-xs text-stone-600"><?= e($office['hours']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </aside>
            </div>
        </section>

        <!-- Where to find the head office -->
        <section class="reveal border-t border-stone-200 bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                <h2 class="font-display text-3xl font-medium text-stone-900"><?= e(t('contact.find_office')) ?></h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-stone-600">
                    <?= e(t('contact.find_lede')) ?>
                </p>

                <!-- Placeholder position: set the real one before launch. The map
                     belongs to OpenStreetMap, which sees the visitor's address,
                     so it loads only when asked for. -->
                <div class="relative mt-8 flex min-h-[22rem] items-center justify-center overflow-hidden rounded-2xl bg-sand-100 px-6 py-12 text-center ring-1 ring-sand-200"
                     data-map="https://www.openstreetmap.org/export/embed.html?bbox=33.0250%2C34.6880%2C33.0650%2C34.7080&amp;layer=mapnik&amp;marker=34.6980%2C33.0450"
                     data-map-title="<?= e(t('contact.map_title')) ?>">
                    <div class="max-w-md">
                        <svg class="mx-auto h-8 w-8 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <address class="mt-4 font-display text-xl not-italic leading-relaxed text-stone-900"><?= e(implode(', ', site('address'))) ?></address>
                        <button type="button"
                                class="js-only mt-6 inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                            <?= e(t('contact.map_show')) ?>
                        </button>
                        <p class="js-only mt-4 text-xs leading-relaxed text-stone-700"><?= e(t('contact.map_notice')) ?></p>
                    </div>
                </div>
                <p class="mt-4 text-sm">
                    <a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= e(rawurlencode(implode(', ', site('address')) . ', Cyprus')) ?>"
                       rel="noopener" target="_blank"
                       class="inline-flex items-center gap-2 py-2 font-medium text-brand-700 hover:underline">
                        <?= e(t('contact.directions')) ?>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8" />
                        </svg>
                    </a>
                </p>
            </div>
        </section>
        <?php
    }
);
