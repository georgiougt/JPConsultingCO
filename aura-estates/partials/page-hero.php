<?php
/**
 * Compact hero for interior pages — a band of photography behind a title.
 * @var string $eyebrow
 * @var string $title
 * @var string $lede
 * @var string $image
 */
?>
<section class="relative isolate overflow-hidden bg-stone-900">
    <img src="<?= e(image_url($image ?? '', 1800, 700)) ?>" alt=""
         class="absolute inset-0 h-full w-full object-cover opacity-60">
    <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-900/50 to-stone-900/30"></div>

    <div class="relative mx-auto max-w-7xl px-5 py-20 sm:px-8 sm:py-24 lg:px-12 lg:py-28">
        <?php if (!empty($eyebrow)): ?>
            <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-sand-300"><?= e($eyebrow) ?></p>
        <?php endif; ?>
        <h1 class="mt-4 max-w-3xl font-display text-4xl font-medium leading-tight text-white sm:text-5xl lg:text-6xl">
            <?= e($title) ?>
        </h1>
        <?php if (!empty($lede)): ?>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-stone-200 sm:text-lg"><?= e($lede) ?></p>
        <?php endif; ?>
    </div>
</section>
