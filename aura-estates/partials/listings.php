<?php
/**
 * Results grid for the For Sale / For Rent pages.
 * @var array  $result   from properties_search()
 * @var array  $filters  normalised filters, for the "active filter" chips
 * @var string $intent   'sale' | 'rent'
 */
$vocab = property_vocabulary();

/** Human labels for whatever the visitor narrowed by. */
$chips = [];
/** One chip per choice of a filter that takes several; each removes only itself. */
$many = static function (string $key, callable $label) use (&$chips, $filters): void {
    foreach ((array) ($filters[$key] ?? []) as $value) {
        $chips[] = [
            $key    => array_values(array_diff($filters[$key], [$value])) ?: null,
            'label' => $label($value),
        ];
    }
};
foreach ($filters['district'] as $district) {
    // Its areas go with it.
    $chips[] = [
        'district' => array_values(array_diff($filters['district'], [$district])) ?: null,
        'area'     => array_values(array_diff($filters['area'], array_keys($vocab['districts'][$district]['areas']))) ?: null,
        'label'    => $vocab['districts'][$district]['label'],
    ];
}
$many('area', static fn (string $area): string => property_area_label('', $area));
if (!empty($filters['type'])) {
    $chips[] = ['type' => null, 'subtype' => null, 'label' => $vocab['types'][$filters['type']] ?? $filters['type']];
}
$many('subtype', static fn (string $kind): string => t('subtype.' . $kind));
$many('zoning', static fn (string $zone): string => t('zoning.' . $zone));
if ($filters['bedrooms'] === 'studio') {
    $chips[] = ['bedrooms' => null, 'label' => t('search.studio')];
} elseif (!empty($filters['bedrooms'])) {
    $chips[] = ['bedrooms' => null, 'label' => t_plural('chip.beds', (int) $filters['bedrooms'])];
}
if (!empty($filters['price_min'])) {
    $chips[] = ['price_min' => null, 'label' => t('chip.from', ['price' => euro_short((int) $filters['price_min'])])];
}
if (!empty($filters['price_max'])) {
    $chips[] = ['price_max' => null, 'label' => t('chip.up_to', ['price' => euro_short((int) $filters['price_max'])])];
}
if (!empty($filters['reference'])) {
    $chips[] = ['reference' => null, 'label' => t('chip.ref', ['ref' => $filters['reference']])];
}
$many('condition', static fn (string $condition): string => t('condition.' . $condition));
foreach (['year' => t('search.year'), 'covered' => t('search.covered'), 'plot' => t('search.plot')] as $key => $label) {
    [$from, $to] = [$filters[$key . '_min'], $filters[$key . '_max']];
    if ($from || $to) {
        $figure  = static fn (int $n): string => $key === 'year' ? (string) $n : number_format($n) . ' ' . t('unit.sqm');
        $chips[] = [
            $key . '_min' => null,
            $key . '_max' => null,
            'label'       => $label . ': ' . trim(($from ? $figure($from) : '') . ' – ' . ($to ? $figure($to) : '')),
        ];
    }
}

$sorts = [
    'newest'     => t('sort.newest'),
    'price-desc' => t('sort.price_desc'),
    'price-asc'  => t('sort.price_asc'),
    'beds-desc'  => t('sort.beds_desc'),
];
?>
<section class="bg-stone-50 py-10 sm:py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">

        <!-- Result count, active filters and sort -->
        <div class="flex flex-col gap-5 border-b border-stone-200 pb-6 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="font-display text-2xl font-medium text-stone-900">
                    <?= e(t($intent === 'rent' ? 'listings.count_rent' : 'listings.count_sale', [
                        'count' => (int) $result['total'],
                        'noun'  => t_plural('plural.property', (int) $result['total']),
                    ])) ?>
                </h2>
                <?php if ($chips): ?>
                    <ul class="mt-3 flex flex-wrap items-center gap-2">
                        <?php foreach ($chips as $chip): ?>
                            <?php $label = $chip['label']; unset($chip['label']); ?>
                            <li>
                                <a href="<?= e(query_url($chip + ['page' => null])) ?>"
                                   class="inline-flex items-center gap-1.5 rounded-full border border-stone-300 bg-white px-3.5 py-2 text-xs font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                                    <?= e($label) ?>
                                    <span class="sr-only"><?= e(t('listings.remove_filter')) ?></span>
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            <a href="<?= e(url(current_path())) ?>" class="px-2 py-2 text-xs font-semibold uppercase tracking-wider text-stone-600 underline-offset-4 hover:text-brand-700 hover:underline">
                                <?= e(t('listings.clear_all')) ?>
                            </a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>

            <form method="get" class="flex min-w-0 items-center gap-3">
                <?php foreach ($_GET as $key => $value): ?>
                    <?php if ($key !== 'sort' && $key !== 'page'): ?>
                        <?php foreach (array_filter((array) $value, 'is_string') as $one): ?>
                            <input type="hidden" name="<?= e($key) . (is_array($value) ? '[]' : '') ?>" value="<?= e($one) ?>">
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
                <label for="sort" class="whitespace-nowrap text-xs font-semibold uppercase tracking-wider text-stone-500"><?= e(t('listings.sort_by')) ?></label>
                <select name="sort" id="sort" data-autosubmit
                        class="field min-w-0 cursor-pointer truncate rounded-lg border border-stone-400 bg-white px-3 py-2.5 text-base font-medium text-stone-900 outline-none focus:border-brand-600 focus:ring-1 focus:ring-brand-600 sm:text-sm">
                    <?php foreach ($sorts as $value => $text): ?>
                        <option value="<?= e($value) ?>" <?= ($filters['sort'] ?? 'newest') === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="rounded-lg bg-stone-900 px-4 py-2.5 text-sm text-white"><?= e(t('listings.apply')) ?></button></noscript>
            </form>
        </div>

        <?php if (!$result['items']): ?>
            <!-- Empty state: never a dead end, always a way back out. -->
            <div class="mt-16 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-20 text-center">
                <h2 class="font-display text-2xl font-medium text-stone-900"><?= e(t('listings.empty_title')) ?></h2>
                <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-stone-600">
                    <?= e(t('listings.empty_lede')) ?>
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="<?= e(url(current_path())) ?>"
                       class="rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700">
                        <?= e(t('listings.clear_filters')) ?>
                    </a>
                    <a href="<?= e(url('/contact')) ?>"
                       class="rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                        <?= e(t('location.missing_cta')) ?>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($result['items'] as $property): ?>
                    <?php render(__DIR__ . '/property-card.php', ['property' => $property]); ?>
                <?php endforeach; ?>
            </div>

            <?php if ($result['pages'] > 1): ?>
                <nav class="mt-14 flex items-center justify-center gap-2" aria-label="<?= e(t('listings.pagination')) ?>">
                    <?php if ($result['page'] > 1): ?>
                        <a href="<?= e(query_url(['page' => $result['page'] - 1])) ?>"
                           class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                            <?= e(t('listings.previous')) ?>
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <a href="<?= e(query_url(['page' => $i])) ?>"
                           aria-current="<?= $i === $result['page'] ? 'page' : 'false' ?>"
                           class="min-w-[2.5rem] rounded-full px-3 py-2 text-center text-sm font-medium transition-colors <?= $i === $result['page'] ? 'bg-stone-900 text-white' : 'border border-stone-300 text-stone-700 hover:border-brand-600 hover:text-brand-700' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($result['page'] < $result['pages']): ?>
                        <a href="<?= e(query_url(['page' => $result['page'] + 1])) ?>"
                           class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                            <?= e(t('listings.next')) ?>
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
