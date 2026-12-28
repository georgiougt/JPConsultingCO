<?php
/**
 * Shown when a record's editorial copy has not been translated yet.
 *
 * The alternative — showing English silently inside a Russian page — reads as
 * a broken site. Saying so reads as a site that has not got to this one yet,
 * and gives the visitor somewhere to go.
 *
 * @var array $record  a row carrying _untranslated
 */
$missing = $record['_untranslated'] ?? [];
if (!$missing) {
    return;
}
?>
<p class="mb-6 flex items-start gap-2.5 rounded-xl bg-sand-50 px-4 py-3 text-sm leading-relaxed text-stone-700 ring-1 ring-sand-200">
    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    </svg>
    <span lang="<?= e(current_locale()) ?>"><?= e(t('i18n.english_notice')) ?></span>
</p>
