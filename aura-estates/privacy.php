<?php
/**
 * /privacy — what the site does with personal data, and its one cookie.
 *
 * A LAWYER MUST APPROVE THIS PAGE, IN ALL THREE LANGUAGES, BEFORE LAUNCH.
 * It describes what the code does and nothing more. Still to be supplied by the
 * agency: the real controller details (src/config.php), who hosts the site and
 * the mailbox, and a retention period if it wants to state one.
 *
 * Keep it true. When one of these changes, the text and $updated change too:
 *   - the enquiry fields             src/enquiries.php
 *   - the IP code and its 30 days    src/throttle.php, src/db.php
 *   - the session cookie             src/auth.php, contact.php, property.php
 *   - photographs from Pexels        remove 'privacy.others_photos' once none is left
 *   - map, fonts, anything embedded  contact.php, partials/head.php
 */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$updated = '2026-12-27';

$others = ['privacy.others_photos', 'privacy.others_map', 'privacy.others_fonts'];
if ((string) site('whatsapp') !== '') {
    $others[] = 'privacy.others_whatsapp';
}

page(
    [
        'title'       => page_title(t('privacy.head')),
        'description' => t('privacy.description'),
        'schema'      => [
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('privacy.h1'), 'path' => '/privacy'],
            ]),
        ],
        'header'      => 'solid',
        'canonical'   => '/privacy',
    ],
    static function () use ($updated, $others): void {
        $heading = 'mt-12 font-display text-2xl font-medium text-stone-900 sm:text-3xl';
        $text    = 'mt-4 text-base leading-relaxed text-stone-700';
        $list    = 'mt-4 list-disc space-y-2 pl-5 text-base leading-relaxed text-stone-700';
        $link    = 'font-medium text-brand-700 underline underline-offset-2 hover:text-stone-900';
        $email   = (string) site('email');
        ?>
        <header class="bg-stone-900">
            <div class="mx-auto max-w-3xl px-5 py-16 sm:px-8 sm:py-20">
                <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-sand-300"><?= e(t('privacy.eyebrow')) ?></p>
                <h1 class="mt-5 font-display text-4xl font-medium leading-tight text-white sm:text-5xl"><?= e(t('privacy.h1')) ?></h1>
                <p class="mt-5 text-base leading-relaxed text-stone-300 sm:text-lg"><?= e(t('privacy.lede')) ?></p>
            </div>
        </header>

        <div class="bg-stone-50 pb-20 pt-2 sm:pb-24">
            <div class="mx-auto max-w-3xl px-5 sm:px-8">

                <h2 class="<?= $heading ?>"><?= e(t('privacy.who_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.who')) ?></p>
                <address class="<?= $text ?> not-italic">
                    <strong class="font-semibold text-stone-900"><?= e(site('legal')) ?></strong><br>
                    <?= e(implode(', ', (array) site('address'))) ?><br>
                    <?php if ((string) site('reg') !== ''): ?>
                        <?= e(t('contact.reg_no', ['reg' => site('reg')])) ?><br>
                    <?php endif; ?>
                    <a href="mailto:<?= e($email) ?>" class="<?= $link ?>"><?= e($email) ?></a><br>
                    <a href="tel:<?= e(site('phone_href')) ?>" class="<?= $link ?>"><?= e(site('phone')) ?></a>
                </address>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.collect_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.collect_intro')) ?></p>
                <ul class="<?= $list ?>">
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <li><?= e(t('privacy.collect_' . $i)) ?></li>
                    <?php endfor; ?>
                </ul>
                <p class="<?= $text ?>"><?= e(t('privacy.collect_logs')) ?></p>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.why_title')) ?></h2>
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <p class="<?= $text ?>"><?= e(t('privacy.why_' . $i)) ?></p>
                <?php endfor; ?>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.where_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.where')) ?></p>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.keep_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.keep')) ?></p>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.cookies_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.cookies_1')) ?></p>
                <p class="<?= $text ?>"><?= e(t('privacy.cookies_2')) ?></p>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.others_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.others_intro')) ?></p>
                <ul class="<?= $list ?>">
                    <?php foreach ($others as $key): ?>
                        <li><?= e(t($key)) ?></li>
                    <?php endforeach; ?>
                </ul>

                <h2 class="<?= $heading ?>"><?= e(t('privacy.rights_title')) ?></h2>
                <p class="<?= $text ?>"><?= e(t('privacy.rights_1')) ?></p>
                <p class="<?= $text ?>">
                    <?= e(t('privacy.rights_2')) ?>
                    <a href="mailto:<?= e($email) ?>" class="<?= $link ?>"><?= e($email) ?></a>
                </p>
                <p class="<?= $text ?>">
                    <?= e(t('privacy.rights_3')) ?>
                    <a href="https://www.dataprotection.gov.cy" rel="noopener" class="<?= $link ?>"><?= e(t('privacy.commissioner')) ?></a>
                </p>

                <p class="mt-12 border-t border-stone-200 pt-6 text-sm text-stone-600">
                    <?= e(t('privacy.updated', ['date' => format_date($updated)])) ?>
                </p>
            </div>
        </div>
        <?php
    }
);
