<?php
/**
 * Compact hero for interior pages — a band of photography behind a title.
 * @var string $eyebrow
 * @var string $title
 * @var string $lede
 * @var string $image
 * @var array  $record  the row the title and lede come from, when they can be untranslated
 */
?>
<section class="on-dark relative isolate overflow-hidden bg-stone-900">
    <?php /* A phone shows a narrow slice, so it gets a squarer and lighter crop. */ ?>
    <picture>
        <source media="(max-width: 639px)" srcset="<?= e(image_url($image ?? '', 960, 900)) ?>">
        <img src="<?= e(image_url($image ?? '', 1800, 700)) ?>" alt="" fetchpriority="high"
             class="absolute inset-0 h-full w-full object-cover opacity-80">
    </picture>
    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/35 to-stone-900/25"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-stone-900/80 via-stone-900/50 to-stone-900/30 sm:via-stone-900/40 sm:to-transparent"></div>

    <div class="relative mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-24 lg:px-12 lg:py-28">
        <?php if (!empty($eyebrow)): ?>
            <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-sand-300"><?= e($eyebrow) ?></p>
        <?php endif; ?>
        <h1 class="mt-4 max-w-3xl font-display text-4xl font-medium leading-tight text-white sm:text-5xl lg:text-6xl"<?= fallback_lang($record ?? [], 'title') ?>>
            <?= e($title) ?>
        </h1>
        <?php if (!empty($lede)): ?>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg"<?= fallback_lang($record ?? [], 'intro') ?>><?= e($lede) ?></p>
        <?php endif; ?>
    </div>
</section>
