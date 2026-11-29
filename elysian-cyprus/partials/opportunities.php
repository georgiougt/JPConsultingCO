<?php
/**
 * Live opportunities as a bento: a wide lead tile, a tall one beside it, three
 * equal tiles, then a full-width closer. Wide tiles lay the image beside the
 * copy; narrow ones stack it above.
 *
 * @var array<int, array> $opportunities
 */

/** span => whether the tile lays out horizontally. */
$layout = [
    ['span' => 'lg:col-span-4', 'wide' => true],
    ['span' => 'lg:col-span-2', 'wide' => false],
    ['span' => 'lg:col-span-2', 'wide' => false],
    ['span' => 'lg:col-span-2', 'wide' => false],
    ['span' => 'lg:col-span-2', 'wide' => false],
    ['span' => 'lg:col-span-6', 'wide' => true],
];
?>
<section id="opportunities" class="mx-auto max-w-7xl px-4 py-6 sm:px-6">

    <div class="mb-3 flex flex-col gap-4 px-1 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-wider text-forest-600">Live opportunities</p>
            <h2 class="mt-3 font-display text-3xl font-semibold leading-tight text-ink-900 sm:text-4xl">
                Investment stock released this month
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-700">
                Net yields are modelled after management fees, municipal tax and a 4-week vacancy allowance.
            </p>
        </div>

        <a href="/opportunities"
           class="group inline-flex shrink-0 items-center gap-2 rounded-full bg-ivory-100 px-6 py-3 text-sm font-semibold text-ink-900 transition-colors duration-200 hover:bg-forest-500 hover:text-white">
            See the full register
            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>

    <div class="grid gap-3 lg:grid-cols-6">
        <?php foreach ($opportunities as $index => $opportunity): ?>
            <?php $tile = $layout[$index % count($layout)]; ?>

            <article class="tile tile-hover group flex bg-white ring-1 ring-inset ring-ivory-200 <?= e($tile['span']) ?> <?= $tile['wide'] ? 'flex-col sm:flex-row' : 'flex-col' ?>">

                <!-- Image -->
                <div class="relative overflow-hidden <?= $tile['wide'] ? 'sm:w-2/5 sm:shrink-0' : '' ?>">
                    <img src="<?= e(pexels($opportunity['image'], 760, 560)) ?>"
                         alt="<?= e($opportunity['title'] . ', ' . $opportunity['city']) ?>"
                         loading="lazy"
                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105 <?= $tile['wide'] ? 'aspect-[16/10] sm:aspect-auto sm:min-h-[13rem]' : 'aspect-[16/10]' ?>">

                    <span class="absolute left-4 top-4 rounded-full bg-tang-500 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-ink-900">
                        <?= e($opportunity['tag']) ?>
                    </span>
                </div>

                <!-- Body -->
                <div class="flex flex-1 flex-col p-6">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-wider text-ink-500">
                        <?= e($opportunity['city']) ?> &middot; <?= e($opportunity['status']) ?>
                    </p>

                    <h3 class="mt-2 font-display text-lg font-semibold leading-snug text-ink-900 transition-colors duration-200 group-hover:text-forest-600">
                        <a href="/opportunity/<?= e(strtolower($opportunity['id'])) ?>" class="after:absolute after:inset-0">
                            <?= e($opportunity['title']) ?>
                        </a>
                    </h3>

                    <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs font-medium text-ink-700">
                        <li><span class="font-semibold text-ink-900"><?= (int) $opportunity['beds'] ?></span> beds</li>
                        <li><span class="font-semibold text-ink-900"><?= (int) $opportunity['area'] ?></span> m&sup2;</li>
                        <li><span class="font-semibold text-ink-900"><?= e(euro(intdiv($opportunity['price'], $opportunity['area']))) ?></span>/m&sup2;</li>
                    </ul>

                    <div class="mt-auto flex items-end justify-between gap-4 pt-5">
                        <div>
                            <p class="text-[0.65rem] uppercase tracking-wider text-ink-500">Asking</p>
                            <p class="font-display text-xl font-semibold text-ink-900"><?= e(euro($opportunity['price'])) ?></p>
                        </div>
                        <div class="rounded-2xl bg-forest-100 px-4 py-2 text-right">
                            <p class="text-[0.65rem] uppercase tracking-wider text-forest-700">Net yield</p>
                            <p class="font-display text-lg font-semibold text-forest-700"><?= e(number_format($opportunity['yield'], 1)) ?>%</p>
                        </div>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
