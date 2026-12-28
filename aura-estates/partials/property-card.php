<?php
/**
 * Single listing card — hover zoom, badge stack, euro pricing.
 * @var array $property  a hydrated row from the properties table
 */
$statusLabels = property_status_labels();
$isLive       = $property['status'] === 'published';
?>
<article class="group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/70 transition-all duration-400 hover:-translate-y-1 hover:shadow-2xl hover:shadow-stone-900/10">

    <div class="relative aspect-[4/3] overflow-hidden bg-sand-100">
        <img src="<?= e(image_url($property['image'], 900, 675)) ?>"
             alt="<?= e($property['title'] . ', ' . $property['location']) ?>"
             width="900" height="675" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition-transform duration-600 ease-out group-hover:scale-105">

        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-stone-900/60 to-transparent opacity-0 transition-opacity duration-400 group-hover:opacity-100"></div>

        <!-- Badges -->
        <ul class="absolute left-4 top-4 z-10 flex max-w-[calc(100%-2rem)] flex-wrap gap-2 pr-24">
            <?php if (!$isLive): ?>
                <li class="whitespace-nowrap rounded-full bg-stone-900 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-white shadow-sm">
                    <?= e($statusLabels[$property['status']] ?? $property['status']) ?>
                </li>
            <?php endif; ?>
            <?php foreach ($property['badges'] as $badge): ?>
                <li class="whitespace-nowrap rounded-full bg-white/95 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-stone-800 shadow-sm backdrop-blur-sm">
                    <?= e(badge_label($badge)) ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (!in_array($property['status'], ['sold', 'let'], true)): ?>
            <span class="absolute right-4 top-4 z-20 whitespace-nowrap rounded-full bg-white/90 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-stone-700 shadow-sm backdrop-blur-sm">
                <?= e($property['intent'] === 'rent' ? t('card.to_let') : t('card.for_sale')) ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-brand-700">
            <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            <?= e($property['location']) ?>
        </p>

        <h3 class="mt-2 font-display text-2xl font-medium text-stone-900 transition-colors duration-300 group-hover:text-brand-700"<?= fallback_lang($property, 'title') ?>>
            <a href="<?= e(property_url($property)) ?>" class="after:absolute after:inset-0">
                <?= e($property['title']) ?>
            </a>
        </h3>

        <p class="mt-2.5 text-sm leading-relaxed text-stone-600"<?= fallback_lang($property, 'blurb') ?>><?= e($property['blurb']) ?></p>

        <!-- Key facts -->
        <ul class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-stone-100 pt-5 text-xs font-medium text-stone-600">
            <?php if ($property['beds'] > 0): ?>
                <li><span class="font-semibold text-stone-900"><?= $property['beds'] ?></span> <?= e(t_plural('card.bed', $property['beds'])) ?></li>
            <?php endif; ?>
            <?php if ($property['baths'] > 0): ?>
                <li><span class="font-semibold text-stone-900"><?= $property['baths'] ?></span> <?= e(t_plural('card.bath', $property['baths'])) ?></li>
            <?php endif; ?>
            <?php if ($property['covered'] > 0): ?>
                <li><span class="font-semibold text-stone-900"><?= number_format($property['covered']) ?></span> <?= e(t('card.internal')) ?></li>
            <?php endif; ?>
            <?php if ($property['plot'] > 0): ?>
                <li><span class="font-semibold text-stone-900"><?= number_format($property['plot']) ?></span> <?= e(t('card.plot')) ?></li>
            <?php endif; ?>
        </ul>

        <div class="mt-auto flex items-end justify-between gap-3 pt-6">
            <div>
                <p class="text-[0.65rem] uppercase tracking-wider text-stone-500">
                    <?= e($property['intent'] === 'rent' ? t('card.rent') : t('card.price')) ?>
                </p>
                <p class="font-display text-2xl font-semibold text-stone-900"><?= e(property_price_label($property)) ?></p>
            </div>
            <span class="shrink-0 whitespace-nowrap text-xs font-medium uppercase tracking-wider text-stone-500"><?= e($property['ref']) ?></span>
        </div>
    </div>
</article>
