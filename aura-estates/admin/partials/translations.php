<?php
/**
 * Translation panel, shared by the property, post and district forms.
 *
 * One tab per non-English language, each holding the same fields as the
 * English form above it. A blank field means "not translated" and the public
 * page falls back to the English with a visible note — so leaving this panel
 * alone is a valid state, not a half-finished one.
 *
 * The English original sits beside each box, because whoever types the Russian
 * is usually not the person who wrote the English.
 *
 * @var string $entity   'property' | 'post' | 'location'
 * @var array  $english  the record as written in English (the form array)
 * @var array  $values   current panel values, from translations_for_form()
 */
$meta    = translatable_field_meta()[$entity] ?? [];
$others  = array_filter(locales(), static fn (string $c): bool => $c !== default_locale(), ARRAY_FILTER_USE_KEY);
$first   = array_key_first($others);
?>
<section class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 sm:p-8" data-translations>
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="font-display text-lg font-medium text-stone-900">Translations</h2>
            <p class="mt-1.5 text-sm text-stone-600">
                Leave a field blank and the English above is shown instead, with a note on the page.
            </p>
        </div>

        <div class="flex gap-1 rounded-full bg-stone-100 p-1" role="tablist">
            <?php foreach ($others as $code => $locale): ?>
                <button type="button"
                        role="tab"
                        data-lang-tab="<?= e($code) ?>"
                        aria-selected="<?= $code === $first ? 'true' : 'false' ?>"
                        class="rounded-full px-4 py-1.5 text-sm font-medium transition-colors <?= $code === $first ? 'bg-white text-stone-900 shadow-sm' : 'text-stone-600 hover:text-stone-900' ?>">
                    <?= e($locale['native']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <?php foreach ($others as $code => $locale): ?>
        <div data-lang-panel="<?= e($code) ?>" class="<?= $code === $first ? '' : 'hidden' ?> mt-6 space-y-6">
            <?php foreach ($meta as $field => $spec): ?>
                <?php $source = trim((string) ($english[$field] ?? '')); ?>
                <label class="block">
                    <span class="adm-label"><?= e($spec['label']) ?></span>

                    <?php if ($spec['rows'] <= 1): ?>
                        <input type="text"
                               name="translations[<?= e($code) ?>][<?= e($field) ?>]"
                               value="<?= e((string) ($values[$code][$field] ?? '')) ?>"
                               lang="<?= e($code) ?>"
                               dir="ltr"
                               class="adm-input">
                    <?php else: ?>
                        <textarea name="translations[<?= e($code) ?>][<?= e($field) ?>]"
                                  rows="<?= (int) $spec['rows'] ?>"
                                  lang="<?= e($code) ?>"
                                  dir="ltr"
                                  class="adm-input"><?= e((string) ($values[$code][$field] ?? '')) ?></textarea>
                    <?php endif; ?>

                    <span class="mt-1.5 block text-xs text-stone-500"><?= e($spec['hint']) ?></span>

                    <?php if ($source !== ''): ?>
                        <details class="mt-2">
                            <summary class="cursor-pointer text-xs font-medium text-stone-500 hover:text-stone-800">
                                English original
                            </summary>
                            <p class="mt-1.5 whitespace-pre-line rounded-lg bg-stone-50 p-3 text-xs leading-relaxed text-stone-600">
                                <?= e($source) ?>
                            </p>
                        </details>
                    <?php else: ?>
                        <span class="mt-1.5 block text-xs text-stone-400">No English text to translate.</span>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>

<script>
/* Tabs only. Every field is inside the form and posts whether or not its
   panel is showing, so a failed save never loses typing in a hidden tab. */
(function () {
    var root = document.querySelector('[data-translations]');
    if (!root) { return; }

    root.querySelectorAll('[data-lang-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var code = tab.getAttribute('data-lang-tab');

            root.querySelectorAll('[data-lang-tab]').forEach(function (other) {
                var on = other === tab;
                other.setAttribute('aria-selected', String(on));
                other.classList.toggle('bg-white', on);
                other.classList.toggle('text-stone-900', on);
                other.classList.toggle('shadow-sm', on);
                other.classList.toggle('text-stone-600', !on);
            });

            root.querySelectorAll('[data-lang-panel]').forEach(function (panel) {
                panel.classList.toggle('hidden', panel.getAttribute('data-lang-panel') !== code);
            });
        });
    });
})();
</script>
