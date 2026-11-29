<?php
/**
 * Full-height hero. The search bar is this direction's own partials/search.php.
 * @var array $search
 * @var array $counts   live register tallies
 */
$heroImage = 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg';
?>
<?php /* The hero plate is the LCP element — start fetching it during head parsing. */ ?>
<link rel="preload" as="image" href="<?= e(pexels($heroImage, 2000, 1400)) ?>" fetchpriority="high">
<section class="relative flex min-h-[100svh] items-center overflow-hidden">

    <!-- Background plate -->
    <img src="<?= e(pexels($heroImage, 2000, 1400)) ?>"
         alt="<?= e(t('hero.alt')) ?>"
         class="absolute inset-0 h-full w-full object-cover"
         fetchpriority="high">
    <div class="absolute inset-0 bg-gradient-to-b from-stone-900/70 via-stone-900/40 to-stone-900/80"></div>

    <!-- Copy -->
    <div class="relative mx-auto w-full max-w-7xl px-5 pb-16 pt-32 sm:px-8 lg:px-12 lg:pb-24 lg:pt-40">
        <p class="mb-5 text-[0.7rem] font-medium uppercase tracking-widest text-sand-300 sm:text-xs">
            <?= e(t('hero.eyebrow')) ?>
        </p>

        <h1 class="max-w-4xl font-display text-4xl font-medium leading-[1.08] text-white sm:text-5xl lg:text-7xl">
            <?= e(t('hero.h1_line1')) ?><br class="hidden sm:block">
            <span class="italic text-sand-200"><?= e(t('hero.h1_em')) ?></span> <?= e(t('hero.h1_line2')) ?>
        </h1>

        <p class="mt-6 max-w-xl text-base leading-relaxed text-stone-200 sm:text-lg">
            <?= e(t('hero.lede')) ?>
        </p>

        <!-- Property search -->
        <?php render(__DIR__ . '/search.php', ['search' => $search, 'values' => [], 'variant' => 'hero']); ?>

        <!-- Trust strip -->
        <dl class="mt-10 flex flex-wrap items-center gap-x-10 gap-y-4 text-white/90 sm:mt-14">
            <div>
                <dt class="text-[0.65rem] uppercase tracking-wider text-white/60"><?= e(t('hero.value')) ?></dt>
                <dd class="font-display text-2xl">€1.4B</dd>
            </div>
            <div>
                <dt class="text-[0.65rem] uppercase tracking-wider text-white/60"><?= e(t('hero.listed')) ?></dt>
                <dd class="font-display text-2xl"><?= (int) (($counts['sale'] ?? 0) + ($counts['rent'] ?? 0)) ?></dd>
            </div>
            <div>
                <dt class="text-[0.65rem] uppercase tracking-wider text-white/60"><?= e(t('hero.years')) ?></dt>
                <dd class="font-display text-2xl">18</dd>
            </div>
        </dl>
    </div>
</section>
