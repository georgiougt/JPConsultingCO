<?php
/**
 * One area. `data-traits` is what the lifestyle filter reads.
 * @var array $area
 */
$icons = [
    'beach'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5c1.5 0 1.5 1 3 1s1.5-1 3-1 1.5 1 3 1 1.5-1 3-1 1.5 1 3 1 1.5-1 3-1M4.5 12.75c3-4.5 12-4.5 15 0" />',
    'airport' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 18.75h16.5M10.5 5.25 6 9.75l-2.25-.75L3 10.5l3.75 2.25 2.25 3.75 1.5-.75-.75-2.25 4.5-4.5 4.5 1.5 1.5-1.5-6-4.5-3.75.75Z" />',
    'school'  => '<path stroke-linecap="round" stroke-linejoin="round" d="m12 3.75 9 4.5-9 4.5-9-4.5 9-4.5ZM6.75 10.5v5.25c0 1.24 2.35 2.25 5.25 2.25s5.25-1.01 5.25-2.25V10.5" />',
];
?>
<article data-area
         data-traits="<?= e(implode(' ', $area['traits'])) ?>"
         class="group flex flex-col overflow-hidden rounded-2xl border border-paper-200 bg-white transition-all duration-300 hover:-translate-y-1 hover:border-paper-200 hover:shadow-xl hover:shadow-ink-900/[0.06]">

    <div class="relative aspect-[4/3] overflow-hidden bg-paper-100">
        <img src="<?= e(pexels($area['image'], 760, 570)) ?>"
             alt="<?= e($area['name'] . ', ' . $area['city']) ?>"
             loading="lazy"
             class="h-full w-full object-cover transition-transform duration-600 group-hover:scale-105">

        <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-ink-700 backdrop-blur">
            <?= e($area['city']) ?>
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h3 class="font-display text-2xl font-medium text-ink-900 transition-colors duration-200 group-hover:text-sea-700">
            <?= e($area['name']) ?>
        </h3>

        <p class="mt-2.5 text-sm leading-relaxed text-ink-700"><?= e($area['blurb']) ?></p>

        <!-- Distances: the detail that actually decides an area -->
        <ul class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-xs text-ink-500">
            <?php foreach ($area['minutes'] as $key => $minutes): ?>
                <li class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-sea-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <?= $icons[$key] ?>
                    </svg>
                    <span class="font-medium text-ink-900"><?= (int) $minutes ?> min</span>
                    <?= e($key === 'school' ? 'to school' : 'to ' . $key) ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-6 flex items-end justify-between border-t border-paper-100 pt-5">
            <div>
                <p class="text-[0.65rem] uppercase tracking-wider text-ink-500">Typical price</p>
                <p class="font-display text-lg font-semibold text-ink-900"><?= e(euro($area['price_m2'])) ?><span class="text-sm font-normal text-ink-500">/m&sup2;</span></p>
            </div>

            <a href="/areas/<?= e($area['slug']) ?>"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-sea-700 transition-colors duration-200 hover:text-sea-600">
                <?= (int) $area['homes'] ?> homes
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</article>
