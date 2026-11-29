<?php
/**
 * Cyprus lifestyle & permanent residency.
 * @var array<int, array{stat: string, title: string, copy: string}> $lifestyle
 */
?>
<section id="residency" class="reveal bg-sand-50 py-20 sm:py-28 lg:py-32">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
        <div class="grid items-center gap-14 lg:grid-cols-2 lg:gap-20">

            <!-- Imagery -->
            <div class="relative">
                <div class="overflow-hidden rounded-3xl">
                    <img src="<?= e(pexels('https://images.pexels.com/photos/6190823/pexels-photo-6190823.jpeg', 1100, 1300)) ?>"
                         alt="<?= e(t('lifestyle.alt')) ?>"
                         loading="lazy"
                         class="aspect-[4/5] w-full object-cover transition-transform duration-600 hover:scale-105">
                </div>

                <!-- Floating credential card -->
                <div class="absolute -bottom-8 right-4 hidden w-64 rounded-2xl bg-white p-6 shadow-xl shadow-stone-900/10 ring-1 ring-stone-200/70 sm:block lg:-right-10">
                    <p class="font-display text-3xl font-semibold text-stone-900">12.5%</p>
                    <p class="mt-1 text-sm leading-snug text-stone-600">
                        <?= e(t('lifestyle.tax')) ?>
                    </p>
                </div>
            </div>

            <!-- Copy + perks -->
            <div>
                <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('lifestyle.eyebrow')) ?></p>
                <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl lg:text-[2.75rem]">
                    <?= e(t('lifestyle.title')) ?>
                </h2>
                <p class="mt-5 text-base leading-relaxed text-stone-600">
                    <?= e(t('lifestyle.lede')) ?>
                </p>

                <dl class="mt-10 grid gap-x-8 gap-y-8 sm:grid-cols-2">
                    <?php foreach ($lifestyle as $perk): ?>
                        <div class="border-l-2 border-sand-200 pl-5 transition-colors duration-300 hover:border-brand-600">
                            <dt>
                                <span class="block font-display text-2xl font-semibold text-stone-900"><?= e($perk['stat']) ?></span>
                                <span class="mt-1 block text-sm font-semibold text-stone-800"><?= e($perk['title']) ?></span>
                            </dt>
                            <dd class="mt-2 text-sm leading-relaxed text-stone-600"><?= e($perk['copy']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <div id="consultation" class="mt-12 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="<?= e(url('/contact')) ?>"
                       class="inline-flex items-center justify-center rounded-full bg-stone-900 px-8 py-4 text-sm font-semibold text-white transition-colors duration-300 hover:bg-brand-700">
                        <?= e(t('lifestyle.book')) ?>
                    </a>
                    <?php
                    $guide = posts_published(1, 'Residency')[0] ?? null;
                    ?>
                    <a href="<?= e($guide ? post_url($guide) : url('/blog')) ?>"
                       class="inline-flex items-center justify-center gap-2 rounded-full px-6 py-4 text-sm font-semibold text-stone-800 transition-colors duration-300 hover:text-brand-700">
                        <?= e(t('lifestyle.guide')) ?>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
