<?php
/**
 * Direction 1 — the search bar.
 *
 * Styled as a single cream pill with hairline dividers and a small caps label
 * over each control: the register of a private agency rather than a portal.
 * On a phone the register pages fold it away behind a "Filter" button.
 * Behaviour lives in assets/app.js.
 *
 * @var array  $search   from data/search.php
 * @var array  $values   current filter values, so the bar reflects the results below it
 * @var string $variant  'hero' (over photography) | 'panel' (on a light page)
 */

$values  = $values ?? [];
$variant = $variant ?? 'hero';
$onLight = $variant === 'panel';

/** Local option renderer — this direction owns its own markup. */
$option_tags = static function (array $items, string $placeholder, mixed $selected = null): string {
    $selected = $selected === null ? '' : (string) $selected;
    $html     = '<option value=""' . ($selected === '' ? ' selected' : '') . '>' . e($placeholder) . '</option>';

    foreach ($items as $value => $label) {
        $value = (string) $value;
        $html .= '<option value="' . e($value) . '"' . ($value === $selected ? ' selected' : '') . '>'
            . e((string) $label) . '</option>';
    }

    return $html;
};

$price_items = static function (array $amounts, bool $monthly = false): array {
    $items = [];

    foreach ($amounts as $amount) {
        $items[(string) $amount] = $monthly ? euro($amount) . t('card.per_month') : euro_short($amount);
    }

    return $items;
};

$measure_items = static function (array $values): array {
    $items = [];

    foreach ($values as $value) {
        $items[(string) $value] = number_format($value) . ' ' . t('unit.sqm');
    }

    return $items;
};

$years = array_combine(
    array_map('strval', $search['years']),
    array_map('strval', $search['years'])
);

$allAreas = [];
foreach ($search['districts'] as $district) {
    $allAreas += $district['areas'];
}
asort($allAreas);

// With a district chosen the Area control is already narrowed server-side, so
// the page renders correct even before app.js runs.
$districtKey   = (string) ($values['district'] ?? '');
$areaChoices   = $districtKey !== '' && isset($search['districts'][$districtKey])
    ? $search['districts'][$districtKey]['areas']
    : $allAreas;
// Renting is priced monthly; the ladder swaps with the intent.
$isRent      = ($values['intent'] ?? 'sale') === 'rent';
$priceLadder = $isRent
    ? $price_items($search['prices_rent'], true)
    : $price_items($search['prices']);

// Advanced filters start open when one of them is already in use.
$advancedOpen = (bool) array_filter([
    $values['year_min'] ?? null, $values['year_max'] ?? null,
    $values['covered_min'] ?? null, $values['covered_max'] ?? null,
    $values['plot_min'] ?? null, $values['plot_max'] ?? null,
    $values['reference'] ?? null,
    ($values['condition'] ?? 'any') !== 'any' ? ($values['condition'] ?? null) : null,
]);

// How many filters are narrowing the page now, for the button on a phone.
$activeCount = count(array_filter(
    $values,
    static fn ($value, string $key): bool => !in_array($key, ['intent', 'sort', 'page'], true)
        && $value !== null && $value !== '' && $value !== 'any',
    ARRAY_FILTER_USE_BOTH
));

/** Ordered pairs for the JavaScript cascade and the rent ladder swap. */
$pairs = static fn (array $items): array => array_map(
    null,
    array_map('strval', array_keys($items)),
    array_values($items)
);

$payload = [
    'areas'  => array_map(
        static fn (array $district): array => $pairs($district['areas']),
        $search['districts']
    ),
    'prices' => [
        'sale' => $pairs($price_items($search['prices'])),
        'rent' => $pairs($price_items($search['prices_rent'], true)),
    ],
    'any'    => t('search.any'),
];

$field   = 'flex min-w-0 flex-col rounded-xl px-4 py-2.5 transition-shadow focus-within:ring-2 focus-within:ring-brand-600 xl:rounded-full xl:px-5';
$divider = ' xl:before:absolute xl:before:inset-y-2 xl:before:left-0 xl:before:w-px xl:before:bg-stone-200 relative';
$label   = 'truncate text-[0.65rem] font-semibold uppercase tracking-wider text-stone-600';
$control = 'field field-bare mt-0.5 w-full cursor-pointer truncate bg-transparent text-base font-medium text-stone-900 outline-none sm:text-sm';
$sub     = 'w-full min-w-0 rounded-lg border border-stone-400 bg-white px-3 py-2.5 text-base text-stone-900 outline-none focus:border-brand-600 focus:ring-1 focus:ring-brand-600 sm:text-sm';
?>
<form action="<?= e(url('/search')) ?>" method="get" id="hero-search" data-search role="search" class="<?= $onLight ? '' : 'mt-10 sm:mt-12' ?>">

    <script type="application/json" data-search-payload>
        <?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>
    </script>

    <?php if ($onLight): ?>
        <button type="button" data-filter-toggle aria-expanded="false" aria-controls="hero-search-body"
                class="js-only flex w-full items-center justify-center gap-2.5 rounded-full border border-stone-400 bg-white px-6 py-3.5 text-sm font-semibold text-stone-900 transition-colors hover:border-brand-600 hover:text-brand-700 sm:!hidden">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h10m4 0h2M4 17h2m4 0h10M16 4.5v5M8 14.5v5" />
            </svg>
            <?= e(t('search.filter')) ?>
            <?php if ($activeCount > 0): ?>
                <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-600 px-1.5 text-[0.7rem] text-white"><?= $activeCount ?></span>
            <?php endif; ?>
        </button>
    <?php endif; ?>

    <div id="hero-search-body" <?= $onLight ? 'data-filter-body class="mt-4 sm:mt-0"' : '' ?>>
    <div class="rounded-2xl border <?= $onLight ? 'border-stone-200 bg-white shadow-sm' : 'border-white/30 bg-white shadow-2xl shadow-stone-900/25' ?> p-2 xl:rounded-full">
        <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-[1.2fr_1.05fr_1.1fr_1.1fr_.95fr_.98fr_.98fr_auto]">

            <label class="<?= $field ?> col-span-2 sm:col-span-1">
                <span class="<?= $label ?>"><?= e(t('search.looking_to')) ?></span>
                <select name="intent" data-search-intent class="<?= $control ?>">
                    <?php foreach ($search['intents'] as $value => $text): ?>
                        <option value="<?= e($value) ?>" <?= ($values['intent'] ?? 'sale') === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.district')) ?></span>
                <select name="district" data-search-district class="<?= $control ?>">
                    <option value=""><?= e(t('search.any')) ?></option>
                    <?php foreach ($search['districts'] as $value => $district): ?>
                        <option value="<?= e($value) ?>" <?= $districtKey === $value ? 'selected' : '' ?>><?= e($district['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.area')) ?></span>
                <select name="area" data-search-area class="<?= $control ?>">
                    <?= $option_tags($areaChoices, t('search.any'), $values['area'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.type')) ?></span>
                <select name="type" class="<?= $control ?>">
                    <?= $option_tags($search['types'], t('search.any'), $values['type'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.bedrooms')) ?></span>
                <select name="bedrooms" class="<?= $control ?>">
                    <?= $option_tags($search['bedrooms'], t('search.any'), $values['bedrooms'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.price_from')) ?></span>
                <select name="price_min" data-range="price" data-bound="min" class="<?= $control ?>">
                    <?= $option_tags($priceLadder, t('search.any'), $values['price_min'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.price_to')) ?></span>
                <select name="price_max" data-range="price" data-bound="max" class="<?= $control ?>">
                    <?= $option_tags($priceLadder, t('search.any'), $values['price_max'] ?? null) ?>
                </select>
            </label>

            <div class="col-span-2 p-1.5 sm:col-span-1 xl:p-0 xl:pl-2">
                <button type="submit"
                        class="flex h-full w-full items-center justify-center gap-2 rounded-xl bg-stone-900 px-7 py-3.5 text-sm font-semibold text-white transition-colors duration-300 hover:bg-brand-700 xl:w-14 xl:rounded-full xl:px-0">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                    <span class="xl:sr-only"><?= e(t('search.submit')) ?></span>
                </button>
            </div>
        </div>
    </div>

    <div class="mt-2 flex justify-center">
        <button type="button" data-search-toggle aria-expanded="<?= $advancedOpen ? 'true' : 'false' ?>" aria-controls="hero-search-advanced"
                class="js-only inline-flex items-center gap-1.5 px-3 py-2.5 text-xs font-semibold uppercase tracking-wider transition-colors duration-200 <?= $onLight ? 'text-stone-600 hover:text-brand-700' : 'text-white hover:text-sand-200' ?>">
            <?= e(t('search.advanced')) ?>
            <svg class="h-4 w-4 transition-transform duration-200" data-search-chevron
                 style="<?= $advancedOpen ? 'transform: rotate(180deg)' : '' ?>"
                 fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
    </div>

    <div id="hero-search-advanced" data-open="<?= $advancedOpen ? 'true' : 'false' ?>"
         class="mt-2 rounded-2xl border <?= $onLight ? 'border-stone-200' : 'border-white/30 shadow-xl' ?> bg-white p-5">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-[1fr_1.15fr_1.15fr_1fr_.8fr]">

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.year')) ?></legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="year_min" data-range="year" data-bound="min" aria-label="<?= e(t('search.year_from')) ?>" class="field cursor-pointer <?= $sub ?>">
                        <?= $option_tags($years, t('search.min'), $values['year_min'] ?? null) ?>
                    </select>
                    <select name="year_max" data-range="year" data-bound="max" aria-label="<?= e(t('search.year_to')) ?>" class="field cursor-pointer <?= $sub ?>">
                        <?= $option_tags($years, t('search.max'), $values['year_max'] ?? null) ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.covered')) ?></legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="covered_min" data-range="covered" data-bound="min" aria-label="<?= e(t('search.covered_from')) ?>" class="field cursor-pointer <?= $sub ?>">
                        <?= $option_tags($measure_items($search['covered']), t('search.min'), $values['covered_min'] ?? null) ?>
                    </select>
                    <select name="covered_max" data-range="covered" data-bound="max" aria-label="<?= e(t('search.covered_to')) ?>" class="field cursor-pointer <?= $sub ?>">
                        <?= $option_tags($measure_items($search['covered']), t('search.max'), $values['covered_max'] ?? null) ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.plot')) ?></legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="plot_min" data-range="plot" data-bound="min" aria-label="<?= e(t('search.plot_from')) ?>" class="field cursor-pointer <?= $sub ?>">
                        <?= $option_tags($measure_items($search['plot']), t('search.min'), $values['plot_min'] ?? null) ?>
                    </select>
                    <select name="plot_max" data-range="plot" data-bound="max" aria-label="<?= e(t('search.plot_to')) ?>" class="field cursor-pointer <?= $sub ?>">
                        <?= $option_tags($measure_items($search['plot']), t('search.max'), $values['plot_max'] ?? null) ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.condition')) ?></legend>
                <select name="condition" aria-label="<?= e(t('search.condition')) ?>" class="field cursor-pointer <?= $sub ?>">
                    <?php foreach ($search['conditions'] as $value => $text): ?>
                        <option value="<?= e($value) ?>" <?= ($values['condition'] ?? 'any') === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </fieldset>

            <label class="min-w-0">
                <span class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.reference')) ?></span>
                <input type="search" name="reference" placeholder="REM-1042" autocomplete="off"
                       value="<?= e((string) ($values['reference'] ?? '')) ?>"
                       class="<?= $sub ?> placeholder:text-stone-500">
            </label>
        </div>
    </div>
    </div>
</form>
