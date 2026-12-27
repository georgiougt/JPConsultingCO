<?php
/**
 * Full-height hero. The search bar is this direction's own partials/search.php.
 * @var array $search
 * @var array $counts   live register tallies
 */
$heroImage = 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg';
$heroWide  = pexels($heroImage, 2000, 1400);
$heroTall  = pexels($heroImage, 900, 1400);

$forSale = (int) ($counts['sale'] ?? 0);
$forRent = (int) ($counts['rent'] ?? 0);

// The live register, each figure a way into it.
$figures = array_filter([
    ['label' => t('hero.listed'), 'count' => $forSale + $forRent, 'href' => null],
    ['label' => t('property.for_sale'), 'count' => $forSale, 'href' => '/for-sale'],
    ['label' => t('property.for_rent'), 'count' => $forRent, 'href' => '/for-rent'],
], static fn (array $figure): bool => $figure['count'] > 0);
?>
<?php /* The hero plate is the LCP element — start fetching it during head parsing. */ ?>
<link rel="preload" as="image" href="<?= e($heroWide) ?>" media="(min-width: 768px)" fetchpriority="high">
<link rel="preload" as="image" href="<?= e($heroTall) ?>" media="(max-width: 767px)" fetchpriority="high">
<section class="on-dark relative flex min-h-[100svh] items-center overflow-hidden bg-stone-900">

    <!-- Background plate -->
    <picture>
        <source media="(max-width: 767px)" srcset="<?= e($heroTall) ?>">
        <img src="<?= e($heroWide) ?>"
             alt="<?= e(t('hero.alt')) ?>"
             class="absolute inset-0 h-full w-full object-cover"
             fetchpriority="high">
    </picture>
    <!-- Two scrims: one for the masthead and foot, one behind the words, so the
         copy holds up whatever photograph goes here. -->
    <div class="absolute inset-0 bg-gradient-to-b from-stone-900/70 via-stone-900/15 to-stone-900/80"></div>
    <div class="absolute inset-0 bg-stone-900/50 md:bg-transparent md:bg-gradient-to-r md:from-stone-900/85 md:via-stone-900/55 md:to-transparent"></div>

    <!-- Copy -->
    <div class="relative mx-auto w-full max-w-7xl px-5 pb-16 pt-32 sm:px-8 lg:px-12 lg:pb-24 lg:pt-40">
        <p class="mb-5 text-[0.7rem] font-medium uppercase tracking-widest text-sand-300 sm:text-xs">
            <?= e(t('hero.eyebrow')) ?>
        </p>

        <h1 class="max-w-4xl font-display text-4xl font-medium leading-[1.08] text-white sm:text-5xl lg:text-7xl">
            <?= e(t('hero.h1_line1')) ?><br class="hidden sm:block">
            <span class="italic text-sand-200"><?= e(t('hero.h1_em')) ?></span> <?= e(t('hero.h1_line2')) ?>
        </h1>

        <p class="mt-6 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
            <?= e(t('hero.lede')) ?>
        </p>

        <!-- Property search -->
        <?php render(__DIR__ . '/search.php', ['search' => $search, 'values' => [], 'variant' => 'hero']); ?>

        <!-- Live register -->
        <?php if ($figures): ?>
            <dl class="mt-10 flex items-stretch gap-y-6 border-t border-white/20 pt-7 sm:mt-14">
                <?php foreach (array_values($figures) as $i => $figure): ?>
                    <div class="relative flex flex-col justify-between <?= $i > 0 ? 'ml-4 border-l border-white/20 pl-4 min-[390px]:ml-6 min-[390px]:pl-6 sm:ml-10 sm:pl-10' : '' ?>">
                        <dt class="text-[0.7rem] uppercase tracking-wider text-white/80"><?= e($figure['label']) ?></dt>
                        <dd class="mt-1 font-display text-3xl text-white">
                            <?php if ($figure['href'] !== null): ?>
                                <a href="<?= e(url($figure['href'])) ?>"
                                   aria-label="<?= e($figure['label'] . ': ' . $figure['count']) ?>"
                                   class="group inline-flex items-center gap-2.5 transition-colors after:absolute after:inset-0 hover:text-sand-200">
                                    <?= $figure['count'] ?>
                                    <svg class="h-4 w-4 text-sand-300 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            <?php else: ?>
                                <?= $figure['count'] ?>
                            <?php endif; ?>
                        </dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </div>
</section>
