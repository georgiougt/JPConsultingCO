<?php
/**
 * Full-height hero. The search bar is this direction's own partials/search.php.
 * @var array $search
 * @var array $counts   live register tallies
 */
$heroWide   = asset('assets/images/limassol-seafront.webp');
$heroMedium = asset('assets/images/limassol-seafront-1800.webp');
$heroTall   = asset('assets/images/limassol-seafront-tall.webp');
$heroSet    = $heroMedium . ' 1800w, ' . $heroWide . ' 2800w';
// The panorama is as tall as the screen, so its width follows the height.
$heroSizes  = 'max(112vw, 197vh)';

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
<link rel="preload" as="image" href="<?= e($heroWide) ?>" imagesrcset="<?= e($heroSet) ?>" imagesizes="<?= e($heroSizes) ?>" media="(min-width: 1024px)" fetchpriority="high">
<link rel="preload" as="image" href="<?= e($heroTall) ?>" media="(max-width: 1023px)" fetchpriority="high">
<section class="hero on-dark relative flex min-h-[100svh] overflow-hidden bg-stone-900">

    <!-- The Limassol seafront. On wide screens it glides once along the shore
         and comes to rest; see .hero-plate in tailwind.src.css. -->
    <div class="hero-plate absolute inset-x-0 top-0 h-[860px] overflow-hidden lg:h-full">
        <picture>
            <source media="(max-width: 1023px)" srcset="<?= e($heroTall) ?>">
            <img src="<?= e($heroWide) ?>" srcset="<?= e($heroSet) ?>" sizes="<?= e($heroSizes) ?>"
                 alt="<?= e(t('hero.alt')) ?>"
                 class="h-full w-full object-cover"
                 fetchpriority="high">
        </picture>
    </div>
    <!-- Scrims: behind the words at the top, behind the search and figures at
         the foot. The city in between is left clear. -->
    <div class="absolute inset-x-0 top-0 h-[860px] bg-[linear-gradient(to_bottom,rgb(28_25_23/.62),rgb(28_25_23/.78)_32%,rgb(28_25_23/.74)_39%,rgb(28_25_23/0)_50%,rgb(28_25_23/0)_60%,rgb(28_25_23))] lg:hidden"></div>
    <div class="absolute inset-0 hidden bg-[linear-gradient(to_right,rgb(28_25_23/.58),rgb(28_25_23/.4)_38%,rgb(28_25_23/0)_62%)] lg:block"></div>
    <div class="absolute inset-0 hidden bg-[linear-gradient(to_bottom,rgb(28_25_23/.45),rgb(28_25_23/0)_30%,rgb(28_25_23/0)_60%,rgb(28_25_23/.78))] lg:block"></div>

    <!-- Copy: words in the sky, search on the water. -->
    <div class="relative mx-auto flex w-full max-w-7xl flex-col justify-between px-5 pb-12 pt-28 sm:px-8 lg:px-12 lg:pb-14 lg:pt-32">
        <div class="hero-words">
        <p class="mb-5 text-[0.7rem] font-medium uppercase tracking-widest text-sand-300 sm:text-xs">
            <?= e(t('hero.eyebrow')) ?>
        </p>

        <h1 class="max-w-4xl font-display text-4xl font-medium leading-[1.08] text-white sm:text-5xl lg:text-7xl">
            <?= e(t('hero.h1_line1')) ?><br class="hidden sm:block">
            <span class="italic text-sand-200"><?= e(t('hero.h1_em')) ?></span> <?= e(t('hero.h1_line2')) ?>
        </h1>

        <p class="mt-6 max-w-xl text-base leading-relaxed text-white lg:max-w-[26rem] sm:text-lg">
            <?= e(t('hero.lede')) ?>
        </p>
        </div>

        <div class="mt-40 lg:mt-24">
        <!-- Property search -->
        <?php render(__DIR__ . '/search.php', ['search' => $search, 'values' => [], 'variant' => 'hero']); ?>

        <!-- Live register -->
        <?php if ($figures): ?>
            <dl class="mt-10 flex items-stretch gap-y-6 border-t border-white/20 pt-7 sm:mt-10">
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
    </div>
</section>
