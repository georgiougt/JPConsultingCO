<?php
/**
 * Home page journal strip — the three most recent articles.
 * @var array<int, array> $journal
 */
if (!$journal) {
    return;
}
?>
<section id="journal" class="reveal border-t border-stone-200 bg-white py-20 sm:py-24 lg:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">

        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('journal.eyebrow')) ?></p>
                <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl">
                    <?= e(t('journal.title')) ?>
                </h2>
            </div>

            <a href="<?= e(url('/blog')) ?>"
               class="group inline-flex items-center gap-2 self-start rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition-all duration-300 hover:border-brand-600 hover:bg-brand-600 hover:text-white md:self-auto">
                <?= e(t('journal.cta')) ?>
                <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="mt-12 grid gap-7 sm:grid-cols-3">
            <?php foreach ($journal as $post): ?>
                <article class="group relative">
                    <div class="aspect-[16/10] overflow-hidden rounded-xl bg-sand-100">
                        <img src="<?= e(image_url($post['image'], 700, 440)) ?>" alt="" width="700" height="440" loading="lazy" decoding="async"
                             class="h-full w-full object-cover transition-transform duration-600 group-hover:scale-110">
                    </div>
                    <p class="mt-4 text-[0.65rem] font-semibold uppercase tracking-wider text-brand-700">
                        <?= e(category_label($post['category'])) ?> &middot; <?= e(format_date($post['published_at'])) ?>
                    </p>
                    <h3 class="mt-2 font-display text-xl font-medium leading-snug text-stone-900 transition-colors group-hover:text-brand-700">
                        <a href="<?= e(post_url($post)) ?>"<?= fallback_lang($post, 'title') ?> class="after:absolute after:inset-0">
                            <?= e($post['title']) ?>
                        </a>
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-stone-600"<?= fallback_lang($post, 'excerpt') ?>><?= e($post['excerpt']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
