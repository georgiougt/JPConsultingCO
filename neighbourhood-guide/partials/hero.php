<?php
/**
 * Editorial hero. No full-bleed background image — the photography sits in a
 * band underneath, so the type carries the page.
 * @var array<int, array> $areas
 * @var array $search
 */
$strip = array_slice($areas, 0, 4);
?>
<section id="top" class="px-5 pb-12 pt-14 sm:px-8 lg:pb-16 lg:pt-20">
    <div class="mx-auto max-w-6xl">

        <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-sea-700">
            <span class="h-px w-8 bg-sea-600"></span>
            The Cyprus area guide
        </p>

        <div class="mt-6 grid gap-10 lg:grid-cols-[1.35fr_1fr] lg:items-end lg:gap-16">
            <h1 class="font-display text-4xl font-medium leading-[1.05] tracking-tight text-ink-900 sm:text-5xl lg:text-[4.2rem]">
                Choose the street<br class="hidden sm:block">
                before you choose<br class="hidden sm:block">
                <span class="text-sea-700">the house.</span>
            </h1>

            <div class="lg:pb-3">
                <p class="max-w-md text-base leading-relaxed text-ink-700">
                    Most people arrive with a budget and a portal full of photographs, and no idea
                    whether they want a marina flat or a hill village. So we wrote up every area we
                    work in — what it is actually like, what it costs, and who tends to be happy there.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="#areas"
                       class="inline-flex items-center gap-2 rounded-full bg-sea-700 px-6 py-3.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-sea-600">
                        Explore the areas
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="#talk"
                       class="inline-flex items-center rounded-full border border-paper-200 px-6 py-3.5 text-sm font-semibold text-ink-900 transition-colors duration-200 hover:border-ink-900">
                        Ask us where to look
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Property search: for the visitor who already knows what they want. -->
<section aria-label="Search properties" class="px-5 pb-12 sm:px-8">
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-wrap items-baseline justify-between gap-2 pb-3">
            <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-ink-500">
                Or search the whole register
            </h2>
            <p class="text-xs text-ink-500">1,240 homes across the five districts</p>
        </div>

        <?php render(__DIR__ . '/search.php', ['search' => $search]); ?>
    </div>
</section>

<!-- Photo band: a horizontal run of areas, scrollable on small screens. -->
<div class="mx-auto max-w-[100rem] overflow-hidden px-5 pb-16 sm:px-8 lg:pb-24">
    <ul class="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        <?php foreach ($strip as $index => $area): ?>
            <li class="group relative w-[78%] shrink-0 snap-start overflow-hidden rounded-2xl sm:w-[46%] lg:w-1/4">
                <a href="#areas" class="block">
                    <img src="<?= e(pexels($area['image'], 700, 900)) ?>"
                         alt="<?= e($area['name'] . ', ' . $area['city']) ?>"
                         loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
                         class="aspect-[3/4] w-full object-cover transition-transform duration-600 group-hover:scale-105">

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-900/80 to-transparent p-5 pt-14">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-white/70">
                            <?= e($area['city']) ?>
                        </p>
                        <p class="mt-1 font-display text-xl font-medium text-white">
                            <?= e($area['name']) ?>
                        </p>
                    </div>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
