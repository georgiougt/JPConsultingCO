<?php
/**
 * Lifestyle filter + the area grid it controls.
 * @var array<int, array> $areas
 * @var array<int, array{slug: string, label: string}> $filters
 */
?>
<section id="areas" class="reveal border-t border-paper-200 bg-white px-5 py-16 sm:px-8 lg:py-24">
    <div class="mx-auto max-w-6xl">

        <div class="max-w-2xl">
            <h2 class="font-display text-3xl font-medium leading-tight text-ink-900 sm:text-4xl">
                Explore by area
            </h2>
            <p class="mt-4 text-base leading-relaxed text-ink-700">
                Eight places we know well enough to be honest about. Filter by how you want to live,
                not by how many bedrooms you need.
            </p>
        </div>

        <!-- Lifestyle filter -->
        <div class="mt-8 flex flex-wrap items-center gap-2" role="group" aria-label="Filter areas by lifestyle">
            <?php foreach ($filters as $index => $filter): ?>
                <button type="button"
                        data-filter="<?= e($filter['slug']) ?>"
                        aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                        class="rounded-full border px-4 py-2 text-sm font-medium transition-colors duration-200 <?= $index === 0
                            ? 'border-ink-900 bg-ink-900 text-white'
                            : 'border-paper-200 text-ink-700 hover:border-ink-900' ?>">
                    <?= e($filter['label']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <p class="mt-5 text-sm text-ink-500">
            Showing <span id="area-count" class="font-semibold text-ink-900"><?= count($areas) ?></span>
            of <?= count($areas) ?> areas
        </p>

        <!-- Grid -->
        <div id="area-grid" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($areas as $area): ?>
                <?php render(__DIR__ . '/area-card.php', ['area' => $area]); ?>
            <?php endforeach; ?>
        </div>

        <p id="area-empty" hidden class="mt-10 rounded-2xl border border-dashed border-paper-200 py-12 text-center text-sm text-ink-500">
            No area matches all of those at once. Try removing one — or
            <a href="#talk" class="font-semibold text-sea-700 underline underline-offset-4">ask us</a>, there is usually a compromise worth hearing.
        </p>
    </div>
</section>
