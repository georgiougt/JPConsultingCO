<?php
/** Shown for any URL that does not resolve. */

declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

http_response_code(404);

page(
    [
        'title'  => t('error.404_title') . ' — ' . site('name'),
        'header' => 'solid',
        // It answers 404, but a stray index of this page would compete with
        // real ones for the brand term. Say it explicitly.
        'robots' => 'noindex, follow',
    ],
    static function (): void {
        ?>
        <section class="bg-stone-50 px-5 py-28 text-center sm:py-36">
            <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700">404</p>
            <h1 class="mt-4 font-display text-4xl font-medium text-stone-900 sm:text-5xl">
                <?= e(t('error.404_h1')) ?>
            </h1>
            <p class="mx-auto mt-5 max-w-md text-base leading-relaxed text-stone-600">
                <?= e(t('error.404_lede')) ?>
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-3">
                <a href="<?= e(url('/for-sale')) ?>"
                   class="rounded-full bg-brand-600 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                    Browse properties for sale
                </a>
                <a href="<?= e(url('/contact')) ?>"
                   class="rounded-full border border-stone-300 px-7 py-3.5 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700">
                    Talk to us
                </a>
            </div>
        </section>
        <?php
    }
);
