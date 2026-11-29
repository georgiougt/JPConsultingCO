<?php
/**
 * Direction 1 — the search bar.
 *
 * Styled as a single cream pill with hairline dividers and a small caps label
 * over each control: the register of a private agency rather than a portal.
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
        $items[(string) $amount] = $monthly ? euro($amount) . '/mo' : euro_short($amount);
    }

    return $items;
};

$measure_items = static function (array $values): array {
    $items = [];

    foreach ($values as $value) {
        $items[(string) $value] = number_format($value) . ' m²';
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
$areaPlaceholder = $districtKey !== '' && isset($search['districts'][$districtKey])
    ? t('search.all_of', ['place' => $search['districts'][$districtKey]['label']])
    : t('search.any_area');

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
    ($values['condition'] ?? 'any') !== 'any' ? ($values['condition'] ?? null) : null,
]);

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
];

$field   = 'flex min-w-0 flex-col px-4 py-2.5';
$divider = ' xl:border-l xl:border-stone-200';
$label   = 'text-[0.6rem] font-semibold uppercase tracking-wider text-stone-500';
$control = 'field mt-0.5 w-full cursor-pointer truncate bg-transparent text-sm font-medium text-stone-900 outline-none';
$sub     = 'w-full cursor-pointer rounded-lg border border-stone-200 px-3 py-2.5 text-sm text-stone-900 outline-none focus:border-brand-600';
?>
<form action="<?= e(url('/search')) ?>" method="get" id="hero-search" data-search class="<?= $onLight ? '' : 'mt-10 sm:mt-12' ?>">

    <script type="application/json" data-search-payload>
        <?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>
    </script>

    <div class="rounded-2xl border <?= $onLight ? 'border-stone-200 bg-white shadow-sm' : 'border-white/30 bg-white/95 shadow-2xl shadow-stone-900/25 backdrop-blur-sm' ?> p-2 lg:rounded-full">
        <div class="grid divide-y divide-stone-100 sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 xl:grid-cols-[repeat(7,minmax(0,1fr))_1.15fr_auto] xl:divide-y-0">

            <label class="<?= $field ?>">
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
                    <option value=""><?= e(t('search.any_district')) ?></option>
                    <?php foreach ($search['districts'] as $value => $district): ?>
                        <option value="<?= e($value) ?>" <?= $districtKey === $value ? 'selected' : '' ?>><?= e($district['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.area')) ?></span>
                <select name="area" data-search-area class="<?= $control ?>">
                    <?= $option_tags($areaChoices, $areaPlaceholder, $values['area'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.type')) ?></span>
                <select name="type" class="<?= $control ?>">
                    <?= $option_tags($search['types'], t('search.any_type'), $values['type'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.bedrooms')) ?></span>
                <select name="bedrooms" class="<?= $control ?>">
                    <?= $option_tags($search['bedrooms'], t('search.any_beds'), $values['bedrooms'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.price_from')) ?></span>
                <select name="price_min" data-range="price" data-bound="min" class="<?= $control ?>">
                    <?= $option_tags($priceLadder, t('search.no_min'), $values['price_min'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.price_to')) ?></span>
                <select name="price_max" data-range="price" data-bound="max" class="<?= $control ?>">
                    <?= $option_tags($priceLadder, t('search.no_max'), $values['price_max'] ?? null) ?>
                </select>
            </label>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.reference')) ?></span>
                <input type="search" name="reference" placeholder="JP-1042" autocomplete="off"
                       value="<?= e((string) ($values['reference'] ?? '')) ?>"
                       class="mt-0.5 w-full min-w-0 bg-transparent text-sm font-medium text-stone-900 outline-none placeholder:font-normal placeholder:text-stone-400">
            </label>

            <div class="p-1.5">
                <button type="submit"
                        class="flex h-full w-full items-center justify-center gap-2 rounded-xl bg-stone-900 px-7 py-4 text-sm font-semibold text-white transition-colors duration-300 hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 lg:rounded-full xl:px-5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                    <span class="xl:sr-only"><?= e(t('search.submit')) ?></span>
                </button>
            </div>
        </div>
    </div>

    <div class="mt-4 flex justify-center">
        <button type="button" data-search-toggle aria-expanded="<?= $advancedOpen ? 'true' : 'false' ?>" aria-controls="hero-search-advanced"
                class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider transition-colors duration-200 <?= $onLight ? 'text-stone-600 hover:text-brand-700' : 'text-white hover:text-sand-200' ?>">
            <?= e(t('search.advanced')) ?>
            <svg class="h-4 w-4 transition-transform duration-200" data-search-chevron
                 style="<?= $advancedOpen ? 'transform: rotate(180deg)' : '' ?>"
                 fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
    </div>

    <div id="hero-search-advanced" <?= $advancedOpen ? '' : 'hidden' ?>
         class="mt-3 rounded-2xl border <?= $onLight ? 'border-stone-200 bg-white' : 'border-white/30 bg-white/95 backdrop-blur-sm' ?> p-5 shadow-xl">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.year')) ?></legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="year_min" data-range="year" data-bound="min" aria-label="<?= e(t('search.year_from')) ?>" class="field <?= $sub ?>">
                        <?= $option_tags($years, 'Min', $values['year_min'] ?? null) ?>
                    </select>
                    <select name="year_max" data-range="year" data-bound="max" aria-label="<?= e(t('search.year_to')) ?>" class="field <?= $sub ?>">
                        <?= $option_tags($years, 'Max', $values['year_max'] ?? null) ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.covered')) ?></legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="covered_min" data-range="covered" data-bound="min" aria-label="<?= e(t('search.covered_from')) ?>" class="field <?= $sub ?>">
                        <?= $option_tags($measure_items($search['covered']), 'Min', $values['covered_min'] ?? null) ?>
                    </select>
                    <select name="covered_max" data-range="covered" data-bound="max" aria-label="<?= e(t('search.covered_to')) ?>" class="field <?= $sub ?>">
                        <?= $option_tags($measure_items($search['covered']), 'Max', $values['covered_max'] ?? null) ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.plot')) ?></legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="plot_min" data-range="plot" data-bound="min" aria-label="<?= e(t('search.plot_from')) ?>" class="field <?= $sub ?>">
                        <?= $option_tags($measure_items($search['plot']), 'Min', $values['plot_min'] ?? null) ?>
                    </select>
                    <select name="plot_max" data-range="plot" data-bound="max" aria-label="<?= e(t('search.plot_to')) ?>" class="field <?= $sub ?>">
                        <?= $option_tags($measure_items($search['plot']), 'Max', $values['plot_max'] ?? null) ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.condition')) ?></legend>
                <select name="condition" aria-label="<?= e(t('search.condition')) ?>" class="field <?= $sub ?>">
                    <?php foreach ($search['conditions'] as $value => $text): ?>
                        <option value="<?= e($value) ?>" <?= ($values['condition'] ?? 'any') === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </fieldset>
        </div>
    </div>
</form>
