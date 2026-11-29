<?php
/** /property/<slug> — one listing in full, with an enquiry form. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

// See contact.php: the session must be open before any output is sent.
session_start_once();

$slug     = trim((string) ($_GET['ref'] ?? ''));
$property = $slug !== '' ? property_find_by_slug($slug) : null;

if (!$property || $property['status'] === 'draft') {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// One address per listing. The old /property?ref=… form and a lookup by
// reference (/property/jp-1042) both redirect to the slug URL.
if ($_SERVER['REQUEST_METHOD'] === 'GET' && current_path() !== '/property/' . $property['slug']) {
    header('Location: ' . property_url($property), true, 301);
    exit;
}

// Enquiry submitted from the panel on this page.
$errors = [];
$sent   = false;
$notice = '';
$input  = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $guard = enquiry_guard('property');

    if ($guard === 'silent') {
        $sent = true;
    } elseif ($guard !== '') {
        $notice = $guard;
    }

    $input = [
        'name'    => trim((string) ($_POST['name'] ?? '')),
        'email'   => trim((string) ($_POST['email'] ?? '')),
        'phone'   => trim((string) ($_POST['phone'] ?? '')),
        'message' => trim((string) ($_POST['message'] ?? '')),
    ];
    if (!$sent && $notice === '') {
        $errors = validate_enquiry($input);

        if (!$errors) {
            $enquiry = $input + [
                'subject'     => $property['ref'] . ' — ' . $property['title'],
                'property_id' => (int) $property['id'],
                'source'      => 'property',
            ];

            enquiry_create($enquiry);
            notify_enquiry($enquiry, $property);

            $sent  = true;
            $input = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
        }
    }
}

form_opened('property');

$similar      = property_similar($property, 3);
$statusLabels = property_status_labels();
$vocab        = property_vocabulary();

$facts = array_filter([
    'Reference'      => $property['ref'],
    'Type'           => $property['type_label'],
    'Bedrooms'       => (string) $property['beds'],
    'Bathrooms'      => (string) $property['baths'],
    'Covered area'   => number_format($property['covered']) . ' m²',
    'Plot area'      => $property['plot'] > 0 ? number_format($property['plot']) . ' m²' : null,
    'Year built'     => $property['year_built'] ? (string) $property['year_built'] : null,
    'Condition'      => $vocab['conditions'][$property['condition']] ?? null,
    'Status'         => $statusLabels[$property['status']] ?? null,
]);

page(
    [
        // The bed count and the type in the title: what a searcher scans a
        // result list for. Land has no bedrooms, so it says so instead of
        // advertising a nought-bedroom plot.
        // Built from a per-language pattern, not concatenation: the word order
        // and the case of the bedroom count both differ between the three.
        'title'       => t(
            (int) $property['beds'] > 0
                ? 'property.title_pattern'
                : 'property.title_pattern_noBeds',
            [
                'name'     => $property['title'],
                'location' => $property['location'],
                'beds'     => (int) $property['beds'],
                'bedword'  => t_plural('plural.bed', (int) $property['beds']),
                'type'     => mb_strtolower($vocab['types'][$property['type']] ?? ''),
                'intent'   => $property['intent'] === 'rent'
                    ? t('property.title_rent')
                    : t('property.title_sale'),
            ]
        ),
        'description' => $property['blurb'],
        'header'      => 'solid',
        'canonical'   => '/property/' . $property['slug'],
        'image'       => $property['image'],
        'schema'      => [
            property_schema($property),
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                [
                    'name' => $property['intent'] === 'rent' ? t('rent.h1') : t('sale.h1'),
                    'path' => $property['intent'] === 'rent' ? '/for-rent' : '/for-sale',
                ],
                ['name' => $property['title'], 'path' => '/property/' . $property['slug']],
            ]),
        ],
    ],
    static function () use ($property, $facts, $similar, $errors, $sent, $notice, $input): void {
        $label = 'text-[0.65rem] font-semibold uppercase tracking-widest text-stone-500';
        $field = 'mt-2 w-full rounded-lg border border-stone-300 px-4 py-3 text-sm text-stone-900 outline-none transition-colors focus:border-brand-600';
        ?>

        <!-- Photograph -->
        <section class="bg-stone-900">
            <div class="mx-auto max-w-7xl px-5 pt-8 sm:px-8 lg:px-12">
                <div class="aspect-[16/9] overflow-hidden rounded-2xl sm:aspect-[21/9]">
                    <img src="<?= e(image_url($property['image'], 1800, 900)) ?>"
                         alt="<?= e($property['title'] . ', ' . $property['location']) ?>"
                         width="1800" height="900" fetchpriority="high" decoding="async"
                         class="h-full w-full object-cover">
                </div>
            </div>

            <!-- Breadcrumb -->
            <nav class="mx-auto mt-6 max-w-7xl px-5 pb-8 text-xs text-stone-400 sm:px-8 lg:px-12" aria-label="<?= e(t('property.breadcrumb')) ?>">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="<?= e(url('/')) ?>" class="transition-colors hover:text-sand-300"><?= e(t('property.home')) ?></a></li>
                    <li aria-hidden="true">/</li>
                    <li>
                        <a href="<?= e(url($property['intent'] === 'rent' ? '/for-rent' : '/for-sale')) ?>"
                           class="transition-colors hover:text-sand-300">
                            <?= e($property['intent'] === 'rent' ? t('property.for_rent') : t('property.for_sale')) ?>
                        </a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li class="text-stone-300"><?= e($property['title']) ?></li>
                </ol>
            </nav>
        </section>

        <section class="bg-stone-50 py-14 sm:py-20">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1.6fr_1fr] lg:gap-16 lg:px-12">

                <!-- Narrative -->
                <div>
                    <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-brand-700">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <?= e($property['location']) ?>
                    </p>

                    <h1 class="mt-3 font-display text-4xl font-medium leading-tight text-stone-900 sm:text-5xl">
                        <?= e($property['title']) ?>
                    </h1>

                    <?php if ($property['badges']): ?>
                        <ul class="mt-5 flex flex-wrap gap-2">
                            <?php foreach ($property['badges'] as $badge): ?>
                                <li class="rounded-full border border-stone-300 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-stone-700">
                                    <?= e(badge_label($badge)) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <p class="mt-8 font-display text-xl leading-relaxed text-stone-800 sm:text-2xl">
                        <?= e($property['blurb']) ?>
                    </p>

                    <div class="mt-6 border-t border-stone-200 pt-6">
                        <?php render(__DIR__ . '/partials/untranslated.php', ['record' => $property]); ?>
                        <?php foreach (preg_split("/\n\s*\n/", trim((string) $property['description'])) ?: [] as $para): ?>
                            <?php if (trim($para) !== ''): ?>
                                <p class="mt-5 text-base leading-relaxed text-stone-700"><?= nl2br(e(trim($para))) ?></p>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Specification -->
                    <h2 class="mt-12 font-display text-2xl font-medium text-stone-900">Specification</h2>
                    <dl class="mt-5 grid grid-cols-2 gap-x-8 gap-y-5 border-t border-stone-200 pt-6 sm:grid-cols-3">
                        <?php foreach ($facts as $term => $value): ?>
                            <div>
                                <dt class="<?= $label ?>"><?= e($term) ?></dt>
                                <dd class="mt-1.5 text-sm font-medium text-stone-900"><?= e($value) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                    <p class="mt-10 rounded-xl bg-sand-50 px-5 py-4 text-xs leading-relaxed text-stone-600 ring-1 ring-sand-200">
                        Particulars are prepared in good faith and are a general guide only. Measurements are
                        approximate and nothing here forms part of an offer or contract. Title, planning and
                        encumbrance searches are carried out by the buyer's own advocate before exchange.
                    </p>
                </div>

                <!-- Price and enquiry -->
                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-stone-200">
                        <p class="<?= $label ?>"><?= $property['intent'] === 'rent' ? 'Monthly rent' : 'Guide price' ?></p>
                        <p class="mt-1.5 font-display text-4xl font-semibold text-stone-900">
                            <?= e(property_price_label($property)) ?>
                        </p>

                        <ul class="mt-6 grid grid-cols-3 gap-3 border-y border-stone-100 py-5 text-center text-xs text-stone-600">
                            <li><span class="block font-display text-xl text-stone-900"><?= (int) $property['beds'] ?></span>Beds</li>
                            <li><span class="block font-display text-xl text-stone-900"><?= (int) $property['baths'] ?></span>Baths</li>
                            <li><span class="block font-display text-xl text-stone-900"><?= (int) $property['covered'] ?></span>m&sup2;</li>
                        </ul>

                        <?php if ($sent): ?>
                            <div class="mt-6 rounded-xl bg-sand-50 p-5 ring-1 ring-sand-200">
                                <p class="font-display text-lg text-stone-900">Enquiry received</p>
                                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                                    Thank you — we have your enquiry about <?= e($property['ref']) ?> and will reply
                                    within one working day.
                                </p>
                            </div>
                        <?php else: ?>
                            <form method="post" class="mt-6" novalidate>
                                <?= csrf_field() ?>
                                <?= honeypot_field() ?>
                                <h2 class="font-display text-lg text-stone-900">Enquire about <?= e($property['ref']) ?></h2>

                                <?php if ($notice !== ''): ?>
                                    <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs font-medium text-amber-900" role="alert">
                                        <?= e($notice) ?>
                                    </p>
                                <?php elseif ($errors): ?>
                                    <p class="mt-3 rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-800" role="alert">
                                        Please check the fields marked below.
                                    </p>
                                <?php endif; ?>

                                <label class="mt-4 block">
                                    <span class="<?= $label ?>">Name</span>
                                    <input type="text" name="name" required value="<?= e($input['name']) ?>"
                                           class="<?= $field ?> <?= isset($errors['name']) ? 'border-red-400' : '' ?>">
                                    <?php if (isset($errors['name'])): ?>
                                        <span class="mt-1 block text-xs text-red-700"><?= e($errors['name']) ?></span>
                                    <?php endif; ?>
                                </label>

                                <label class="mt-4 block">
                                    <span class="<?= $label ?>">Email</span>
                                    <input type="email" name="email" required value="<?= e($input['email']) ?>"
                                           class="<?= $field ?> <?= isset($errors['email']) ? 'border-red-400' : '' ?>">
                                    <?php if (isset($errors['email'])): ?>
                                        <span class="mt-1 block text-xs text-red-700"><?= e($errors['email']) ?></span>
                                    <?php endif; ?>
                                </label>

                                <label class="mt-4 block">
                                    <span class="<?= $label ?>">Phone <span class="font-normal normal-case tracking-normal text-stone-400">(optional)</span></span>
                                    <input type="tel" name="phone" value="<?= e($input['phone']) ?>" class="<?= $field ?>">
                                </label>

                                <label class="mt-4 block">
                                    <span class="<?= $label ?>">Message</span>
                                    <textarea name="message" rows="4" required
                                              class="<?= $field ?> <?= isset($errors['message']) ? 'border-red-400' : '' ?>"><?= e($input['message']) ?></textarea>
                                    <?php if (isset($errors['message'])): ?>
                                        <span class="mt-1 block text-xs text-red-700"><?= e($errors['message']) ?></span>
                                    <?php endif; ?>
                                </label>

                                <button type="submit"
                                        class="mt-5 w-full rounded-full bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
                                    Send enquiry
                                </button>
                            </form>
                        <?php endif; ?>

                        <p class="mt-5 border-t border-stone-100 pt-5 text-center text-sm text-stone-600">
                            Or call <a href="tel:<?= e(site('phone_href')) ?>" class="font-semibold text-brand-700 hover:underline"><?= e(site('phone')) ?></a>
                        </p>
                    </div>
                </aside>
            </div>
        </section>

        <?php if ($similar): ?>
            <section class="reveal border-t border-stone-200 bg-white py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                    <h2 class="font-display text-3xl font-medium text-stone-900">You may also consider</h2>
                    <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($similar as $other): ?>
                            <?php render(__DIR__ . '/partials/property-card.php', ['property' => $other]); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        <?php
    }
);
