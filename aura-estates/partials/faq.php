<?php
/**
 * Buying-in-Cyprus questions, answered on the page.
 *
 * This exists for two reasons. The obvious one is that visitors ask these
 * before they ask about a house. The other is that the FAQ markup in the head
 * is only legitimate if the same answers are visible here — marking up content
 * the visitor cannot see is a manual-action offence, not a shortcut.
 *
 * <details> rather than JavaScript: the answers are in the HTML either way, and
 * a crawler sees them open.
 *
 * @var array<int, array{q: string, a: string}> $faqs
 */
if (!$faqs) {
    return;
}
?>
<section id="questions" class="reveal border-t border-stone-200 bg-stone-50 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-[1fr_1.6fr] lg:gap-16">

            <div class="lg:sticky lg:top-28 lg:self-start">
                <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('faq.eyebrow')) ?></p>
                <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl">
                    <?= e(t('faq.title')) ?>
                </h2>
                <p class="mt-5 text-base leading-relaxed text-stone-600">
                    <?= e(t('faq.lede')) ?>
                </p>
                <a href="<?= e(url('/contact')) ?>"
                   class="group mt-7 inline-flex items-center gap-2 rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition-all duration-300 hover:border-brand-600 hover:bg-brand-600 hover:text-white">
                    <?= e(t('faq.cta')) ?>
                    <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="divide-y divide-stone-200 border-y border-stone-200">
                <?php foreach ($faqs as $index => $faq): ?>
                    <details class="group py-5" <?= $index === 0 ? 'open' : '' ?>>
                        <summary class="flex cursor-pointer list-none items-start justify-between gap-6 text-left">
                            <h3 class="font-display text-lg font-medium leading-snug text-stone-900 transition-colors group-hover:text-brand-700 sm:text-xl">
                                <?= e($faq['q']) ?>
                            </h3>
                            <span class="mt-1 shrink-0 text-stone-400 transition-transform duration-300 group-open:rotate-45" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </span>
                        </summary>
                        <p class="mt-3 max-w-2xl pr-10 text-[0.95rem] leading-relaxed text-stone-600">
                            <?= e($faq['a']) ?>
                        </p>
                    </details>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>
