<?php
/**
 * Featured collection — 3-column grid on desktop, single column on mobile.
 * @var array<int, array> $featured
 * @var array $counts
 */
?>
<section id="collection" class="reveal bg-stone-50 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">

        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('featured.eyebrow')) ?></p>
                <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl lg:text-5xl">
                    <?= e(t('featured.title')) ?>
                </h2>
                <p class="mt-4 text-base leading-relaxed text-stone-600">
                    <?= e(t('featured.lede')) ?>
                </p>
            </div>

            <a href="<?= e(url('/for-sale')) ?>"
               class="group inline-flex items-center gap-2 self-start rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition-all duration-300 hover:border-brand-600 hover:bg-brand-600 hover:text-white md:self-auto">
                <?= e(t('featured.view_all', ['count' => (int) ($counts['sale'] ?? 0)])) ?>
                <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <!-- PHP-looped grid -->
        <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:mt-16 lg:grid-cols-3">
            <?php foreach ($featured as $property): ?>
                <?php render(__DIR__ . '/property-card.php', ['property' => $property]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
