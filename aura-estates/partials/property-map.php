<?php
/**
 * Where a listing is: a street map that loads when it is asked for, because
 * the pictures come from OpenStreetMap, which then sees the visitor's address.
 * Without script it is a link to the same place there.
 *
 * @var array $map       from property_map()
 * @var array $property
 */
?>
<h2 class="mt-12 font-display text-2xl font-medium text-stone-900"><?= e(t('property.map')) ?></h2>
<p class="mt-2 text-sm text-stone-600">
    <?= e($property['location']) ?><?= $map['exact'] ? '' : '. ' . e(t('property.map_area')) ?>
</p>
<div class="relative z-0 mt-5 flex min-h-[20rem] items-center justify-center overflow-hidden rounded-2xl bg-sand-100 px-6 py-10 text-center ring-1 ring-sand-200 sm:min-h-[24rem]"
     data-street-map="<?= e((string) json_encode([
         'lat' => $map['lat'], 'lng' => $map['lng'], 'exact' => $map['exact'], 'radius' => $map['radius'],
         'tiles' => MAP_TILES, 'credit' => MAP_CREDIT,
         'script' => asset('assets/vendor/leaflet.js'), 'style' => asset('assets/vendor/leaflet.css'),
     ], JSON_UNESCAPED_SLASHES)) ?>"
     role="region" aria-label="<?= e(t('property.map_title', ['name' => $property['title']])) ?>">
    <div class="max-w-md">
        <svg class="mx-auto h-8 w-8 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
        </svg>
        <a href="https://www.openstreetmap.org/?mlat=<?= e((string) $map['lat']) ?>&amp;mlon=<?= e((string) $map['lng']) ?>#map=<?= $map['exact'] ? 16 : 14 ?>/<?= e((string) $map['lat']) ?>/<?= e((string) $map['lng']) ?>"
           rel="noopener" role="button"
           class="mt-5 inline-flex rounded-full bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
            <?= e(t('contact.map_show')) ?>
        </a>
        <p class="mt-4 text-xs leading-relaxed text-stone-700"><?= e(t('contact.map_notice')) ?></p>
    </div>
</div>
