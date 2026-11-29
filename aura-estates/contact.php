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

$errors = [];
$sent   = false;
$notice = '';
$input  = ['name' => '', 'email' => '', 'phone' => '', 'subject' => 'Buying', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $guard = enquiry_guard('contact');

    if ($guard === 'silent') {
        // A bot. Show the same page it would see on success and store nothing.
        $sent = true;
    } elseif ($guard !== '') {
        $notice = $guard;
    }

    $input = [
        'name'    => trim((string) ($_POST['name'] ?? '')),
        'email'   => trim((string) ($_POST['email'] ?? '')),
        'phone'   => trim((string) ($_POST['phone'] ?? '')),
        'subject' => isset($subjects[$_POST['subject'] ?? '']) ? (string) $_POST['subject'] : 'Other',
        'message' => trim((string) ($_POST['message'] ?? '')),
    ];
    if (!$sent && $notice === '') {
        $errors = validate_enquiry($input);

        if (!$errors) {
            enquiry_create($input + ['source' => 'contact']);
            notify_enquiry($input + ['source' => 'contact']);

            $sent  = true;
            $input = ['name' => '', 'email' => '', 'phone' => '', 'subject' => 'Buying', 'message' => ''];
        }
    }
}

// Timestamp this render so an instant submission can be spotted.
form_opened('contact');

$offices = [
    [
        'city'  => 'Limassol',
        'note'  => t('office.head'),
        'lines' => site('address'),
        'phone' => site('phone'),
        'hours' => t('office.hours_lim'),
    ],
    [
        'city'  => 'Larnaca',
        'note'  => t('office.eastern'),
        'lines' => ['Athinon Avenue 42', 'Finikoudes', '6023 Larnaca'],
        'phone' => '+357 24 000 000',
        'hours' => t('office.hours_lar'),
    ],
    [
        'city'  => 'London',
        'note'  => t('office.appointment'),
        'lines' => ['14 Hanover Square', 'Mayfair', 'London W1S 1HP'],
        'phone' => '+44 20 0000 0000',
        'hours' => t('office.hours_lon'),
    ],
];

page(
    [
        'title'       => t('contact.head') . ' — ' . site('name'),
        'description' => t('contact.description', ['phone' => site('phone')]),
        'schema'      => [
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('nav.contact'), 'path' => '/contact'],
            ]),
            ['@type' => 'ContactPage', 'url' => absolute_url('/contact'),
             'about' => ['@id' => absolute_url('/') . '#organization']],
        ],
        'header'      => 'solid',
        'image'       => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg',
    ],
    static function () use ($subjects, $errors, $sent, $notice, $input, $offices): void {
        $label = 'text-[0.65rem] font-semibold uppercase tracking-widest text-stone-500';
        $field = 'mt-2 w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 outline-none transition-colors focus:border-brand-600';

        render(__DIR__ . '/partials/page-hero.php', [
            'eyebrow' => t('contact.eyebrow'),
            'title'   => t('contact.h1'),
            'lede'    => t('contact.lede'),
            'image'   => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg',
        ]);
        ?>

        <section class="bg-stone-50 py-16 sm:py-20">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1.3fr_1fr] lg:gap-16 lg:px-12">

                <!-- Enquiry form -->
                <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-stone-200 sm:p-10">
                    <?php if ($sent): ?>
                        <div class="py-10 text-center">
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

                        <?php if ($notice !== ''): ?>
                            <p class="mt-6 rounded-lg bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900" role="alert">
                                <?= e($notice) ?>
                            </p>
                        <?php elseif ($errors): ?>
                            <p class="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                                <?= e(t('contact.errors')) ?>
                            </p>
                        <?php endif; ?>

                        <form method="post" class="mt-8" novalidate>
                            <?= csrf_field() ?>
                            <?= honeypot_field() ?>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="block">
                                    <span class="<?= $label ?>"><?= e(t('contact.name')) ?></span>
                                    <input type="text" name="name" required value="<?= e($input['name']) ?>"
                                           class="<?= $field ?> <?= isset($errors['name']) ? 'border-red-400' : '' ?>">
                                    <?php if (isset($errors['name'])): ?>
                                        <span class="mt-1.5 block text-xs text-red-700"><?= e($errors['name']) ?></span>
                                    <?php endif; ?>
                                </label>

                                <label class="block">
                                    <span class="<?= $label ?>"><?= e(t('contact.email')) ?></span>
                                    <input type="email" name="email" required value="<?= e($input['email']) ?>"
                                           class="<?= $field ?> <?= isset($errors['email']) ? 'border-red-400' : '' ?>">
                                    <?php if (isset($errors['email'])): ?>
                                        <span class="mt-1.5 block text-xs text-red-700"><?= e($errors['email']) ?></span>
                                    <?php endif; ?>
                                </label>

                                <label class="block">
                                    <span class="<?= $label ?>"><?= e(t('contact.phone')) ?> <span class="font-normal normal-case tracking-normal text-stone-400"><?= e(t('contact.optional')) ?></span></span>
                                    <input type="tel" name="phone" value="<?= e($input['phone']) ?>" class="<?= $field ?>">
                                </label>

                                <label class="block">
                                    <span class="<?= $label ?>"><?= e(t('contact.subject')) ?></span>
                                    <select name="subject" class="field <?= $field ?> cursor-pointer">
                                        <?php foreach ($subjects as $value => $text): ?>
                                            <option value="<?= e($value) ?>" <?= $input['subject'] === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            </div>

                            <label class="mt-5 block">
                                <span class="<?= $label ?>"><?= e(t('contact.message')) ?></span>
                                <textarea name="message" rows="6" required
                                          placeholder="<?= e(t('contact.message_placeholder')) ?>"
                                          class="<?= $field ?> placeholder:text-stone-400 <?= isset($errors['message']) ? 'border-red-400' : '' ?>"><?= e($input['message']) ?></textarea>
                                <?php if (isset($errors['message'])): ?>
                                    <span class="mt-1.5 block text-xs text-red-700"><?= e($errors['message']) ?></span>
                                <?php endif; ?>
                            </label>

                            <button type="submit"
                                    class="mt-7 w-full rounded-full bg-brand-600 px-7 py-4 text-sm font-semibold text-white transition-colors hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 sm:w-auto sm:px-10">
                                <?= e(t('contact.submit')) ?>
                            </button>

                            <p class="mt-5 text-xs leading-relaxed text-stone-500">
                                <?= e(t('contact.privacy')) ?>
                            </p>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Direct contact -->
                <aside>
                    <div class="rounded-2xl bg-stone-900 p-8 text-stone-300">
                        <h2 class="font-display text-2xl font-medium text-white"><?= e(t('contact.speak_now')) ?></h2>
                        <dl class="mt-6 space-y-5 text-sm">
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-stone-500"><?= e(t('contact.telephone')) ?></dt>
                                <dd class="mt-1">
                                    <a href="tel:<?= e(site('phone_href')) ?>" class="font-display text-2xl text-white transition-colors hover:text-sand-300">
                                        <?= e(site('phone')) ?>
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-stone-500"><?= e(t('contact.email')) ?></dt>
                                <dd class="mt-1">
                                    <a href="mailto:<?= e(site('email')) ?>" class="text-base text-white transition-colors hover:text-sand-300">
                                        <?= e(site('email')) ?>
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-stone-500"><?= e(t('contact.registration')) ?></dt>
                                <dd class="mt-1 text-base text-white"><?= e(t('contact.reg_no', ['reg' => site('reg')])) ?></dd>
                            </div>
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
                                <p class="mt-3 text-sm">
                                    <a href="tel:<?= e(str_replace(' ', '', $office['phone'])) ?>"
                                       class="font-medium text-brand-700 hover:underline"><?= e($office['phone']) ?></a>
                                </p>
                                <p class="mt-2 text-xs text-stone-500"><?= e($office['hours']) ?></p>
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

                <div class="mt-8 overflow-hidden rounded-2xl ring-1 ring-stone-200">
                    <!-- Placeholder: swap for the client's Google Maps embed before launch. -->
                    <iframe
                        title="Map showing the Limassol office"
                        class="h-[380px] w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=33.0250%2C34.6880%2C33.0650%2C34.7080&layer=mapnik&marker=34.6980%2C33.0450"></iframe>
                </div>
            </div>
        </section>
        <?php
    }
);
