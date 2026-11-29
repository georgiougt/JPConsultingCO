<?php
/**
 * A short evidence strip — what the areas above actually look like to buy into.
 * @var array<int, array> $homes
 */
?>
<section id="homes" class="reveal border-t border-paper-200 bg-white px-5 py-16 sm:px-8 lg:py-24">
    <div class="mx-auto max-w-6xl">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-xl">
                <h2 class="font-display text-3xl font-medium leading-tight text-ink-900 sm:text-4xl">
                    What that buys you
                </h2>
                <p class="mt-4 text-base leading-relaxed text-ink-700">
                    One home from three of the areas above, so the price per square metre stops being abstract.
                </p>
            </div>

            <a href="/homes"
               class="group inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-sea-700 transition-colors duration-200 hover:text-sea-600">
                See everything we have
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($homes as $home): ?>
                <article class="group relative">
                    <div class="overflow-hidden rounded-2xl bg-paper-100">
                        <img src="<?= e(pexels($home['image'], 760, 570)) ?>"
                             alt="<?= e($home['title']) ?>"
                             loading="lazy"
                             class="aspect-[4/3] w-full object-cover transition-transform duration-600 group-hover:scale-105">
                    </div>

                    <p class="mt-4 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-sea-700">
                        <?= e($home['area']) ?>
                    </p>

                    <h3 class="mt-1.5 font-display text-lg font-medium leading-snug text-ink-900">
                        <a href="/homes/<?= e(strtolower($home['id'])) ?>" class="after:absolute after:inset-0">
                            <?= e($home['title']) ?>
                        </a>
                    </h3>

                    <p class="mt-2 text-sm text-ink-500">
                        <?= (int) $home['beds'] ?> bed &middot; <?= (int) $home['baths'] ?> bath &middot;
                        <?= (int) $home['size'] ?> m&sup2; &middot; <?= e(euro(intdiv($home['price'], $home['size']))) ?>/m&sup2;
                    </p>

                    <p class="mt-3 font-display text-xl font-semibold text-ink-900">
                        <?= e(euro($home['price'])) ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
