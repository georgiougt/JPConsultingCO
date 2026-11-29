<?php
/**
 * Long-form treatment of one area — the section that proves the concept.
 * @var array $spotlight
 */
?>
<section id="spotlight" class="reveal bg-paper-100 px-5 py-16 sm:px-8 lg:py-24">
    <div class="mx-auto max-w-6xl">

        <div class="grid gap-10 lg:grid-cols-[1fr_1.05fr] lg:items-center lg:gap-16">

            <div class="overflow-hidden rounded-3xl">
                <img src="<?= e(pexels($spotlight['image'], 1000, 1150)) ?>"
                     alt="<?= e($spotlight['name']) ?>"
                     loading="lazy"
                     class="aspect-[4/5] w-full object-cover transition-transform duration-600 hover:scale-105">
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sea-700">
                    A closer look &middot; <?= e($spotlight['city']) ?>
                </p>

                <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-ink-900 sm:text-4xl">
                    <?= e($spotlight['name']) ?>
                </h2>

                <p class="mt-4 font-display text-xl font-normal italic leading-snug text-sea-700">
                    <?= e($spotlight['lede']) ?>
                </p>

                <?php foreach ($spotlight['copy'] as $paragraph): ?>
                    <p class="mt-4 text-base leading-relaxed text-ink-700">
                        <?= e(preg_replace('/\s+/', ' ', trim($paragraph))) ?>
                    </p>
                <?php endforeach; ?>

                <!-- Honest two-column verdict -->
                <div class="mt-8 grid gap-5 sm:grid-cols-2">
                    <div class="rounded-2xl border border-paper-200 bg-white p-5">
                        <p class="flex items-center gap-2 text-sm font-semibold text-ink-900">
                            <svg class="h-4 w-4 text-sea-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Right if you want
                        </p>
                        <ul class="mt-3 space-y-2 text-sm leading-relaxed text-ink-700">
                            <?php foreach ($spotlight['good_for'] as $point): ?>
                                <li><?= e($point) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-paper-200 bg-white p-5">
                        <p class="flex items-center gap-2 text-sm font-semibold text-ink-900">
                            <svg class="h-4 w-4 text-clay-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                            Look elsewhere for
                        </p>
                        <ul class="mt-3 space-y-2 text-sm leading-relaxed text-ink-700">
                            <?php foreach ($spotlight['less_for'] as $point): ?>
                                <li><?= e($point) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stat band -->
        <dl class="mt-12 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-paper-200 bg-paper-200 lg:grid-cols-4">
            <?php foreach ($spotlight['stats'] as $stat): ?>
                <div class="flex flex-col bg-white p-5 sm:p-6">
                    <dt class="text-[0.65rem] uppercase tracking-wider text-ink-500"><?= e($stat['label']) ?></dt>
                    <dd class="mt-1.5 font-display text-2xl font-semibold text-ink-900"><?= e($stat['value']) ?></dd>
                    <dd class="mt-1 text-xs text-ink-500"><?= e($stat['note']) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
