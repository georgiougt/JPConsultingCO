<?php
/**
 * "Why Cyprus" as a bento: four benefit tiles of unequal width, plus a photo
 * tile, laid on a six-column grid.
 *
 * @var array<int, array{title: string, copy: string, stat: string, icon: string}> $benefits
 */

$icons = [
    'stars'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.5a.56.56 0 0 1 1.04 0l2.12 4.88 5.3.52c.5.05.7.68.32 1.02l-4 3.5 1.17 5.2c.11.5-.42.88-.85.62L12 16.5l-4.58 2.74c-.43.26-.96-.13-.85-.62l1.17-5.2-4-3.5c-.38-.34-.18-.97.32-1.02l5.3-.52 2.12-4.88Z" />',
    'chart'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3v16.5A1.5 1.5 0 0 0 4.5 21H21M7.5 15.75l3.75-4.5 3 3 4.5-6" />',
    'shield'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v6c0 4.5 3.2 8.3 7.5 9.5 4.3-1.2 7.5-5 7.5-9.5V6L12 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9.25 12.25 1.9 1.9 3.6-3.9" />',
    'passport' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12a1.5 1.5 0 0 1 1.5 1.5v15A1.5 1.5 0 0 1 18 21H6a1.5 1.5 0 0 1-1.5-1.5v-15A1.5 1.5 0 0 1 6 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5ZM9 16.5h6" />',
];

/** Span and fill per tile, in dataset order — the bento rhythm. */
$layout = [
    ['span' => 'lg:col-span-3', 'fill' => 'bg-tang-500 text-ink-900',   'chip' => 'bg-ink-900/10 text-ink-900',   'mark' => 'text-ink-900'],
    ['span' => 'lg:col-span-3', 'fill' => 'bg-ivory-100 text-ink-900',  'chip' => 'bg-white text-forest-600',     'mark' => 'text-forest-600'],
    ['span' => 'lg:col-span-2', 'fill' => 'bg-forest-500 text-white',   'chip' => 'bg-white/15 text-white',       'mark' => 'text-white'],
    ['span' => 'lg:col-span-2', 'fill' => 'bg-white text-ink-900 ring-1 ring-inset ring-ivory-200', 'chip' => 'bg-ivory-100 text-forest-600', 'mark' => 'text-forest-600'],
];
?>
<section id="why-cyprus" class="mx-auto max-w-7xl px-4 py-6 sm:px-6">

    <div class="mb-3 flex flex-col gap-4 px-1 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-wider text-forest-600">Why Cyprus</p>
            <h2 class="mt-3 font-display text-3xl font-semibold leading-tight text-ink-900 sm:text-4xl">
                The shortest route to an EU base — on paper and in practice
            </h2>
        </div>
        <p class="max-w-sm text-sm leading-relaxed text-ink-700">
            Four reasons international buyers keep choosing the island over comparable
            Mediterranean markets.
        </p>
    </div>

    <div class="grid gap-3 lg:grid-cols-6">

        <?php foreach ($benefits as $index => $benefit): ?>
            <?php $tile = $layout[$index % count($layout)]; ?>
            <article class="tile tile-hover flex flex-col p-7 <?= e($tile['fill']) ?> <?= e($tile['span']) ?>">

                <span class="flex h-11 w-11 items-center justify-center rounded-2xl <?= e($tile['chip']) ?>">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <?= $icons[$benefit['icon']] ?? $icons['stars'] ?>
                    </svg>
                </span>

                <p class="mt-6 font-display text-3xl font-semibold leading-none <?= e($tile['mark']) ?>">
                    <?= e($benefit['stat']) ?>
                </p>
                <h3 class="mt-3 font-display text-lg font-semibold">
                    <?= e($benefit['title']) ?>
                </h3>
                <p class="mt-2 text-sm leading-relaxed opacity-80">
                    <?= e($benefit['copy']) ?>
                </p>
            </article>
        <?php endforeach; ?>

        <!-- Photo tile closes the second row -->
        <div class="tile tile-hover group min-h-[14rem] lg:col-span-2">
            <img src="<?= e(pexels('https://images.pexels.com/photos/8332871/pexels-photo-8332871.jpeg', 800, 700)) ?>"
                 alt="Limassol Marina from the air"
                 loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
            <span class="absolute bottom-4 left-4 rounded-full bg-white/95 px-4 py-1.5 text-xs font-semibold text-ink-900 backdrop-blur">
                Limassol Marina
            </span>
        </div>
    </div>

    <p class="mt-4 max-w-3xl px-1 text-xs leading-relaxed text-ink-500">
        Figures are indicative and reflect the framework in force at the time of publication.
        Tax treatment depends on individual circumstances; we introduce every client to independent
        legal and tax counsel before any commitment is made.
    </p>
</section>
