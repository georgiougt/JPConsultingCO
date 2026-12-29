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

$chosenDistricts = (array) ($values['district'] ?? []);
$chosenAreas     = (array) ($values['area'] ?? []);

/** What a closed picker says: "Any", the names, or how many. */
$summary = static function (array $labels): string {
    return match (true) {
        !$labels            => t('search.any'),
        count($labels) <= 2 => implode(', ', $labels),
        default             => t('search.selected', ['count' => count($labels)]),
    };
};
$districtNames = array_map(static fn (string $key): string => $search['districts'][$key]['label'], $chosenDistricts);
$areaNames     = array_map(static fn (string $key): string => property_area_label('', $key), $chosenAreas);
// Lets a visitor reading Greek or Russian type an area in English letters.
$english = current_locale() === default_locale() ? [] : array_merge(...array_values(require __DIR__ . '/../data/areas.php'));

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
    $values['reference'] ?? null, $values['condition'] ?? null,
    $values['subtype'] ?? null, $values['zoning'] ?? null,
]);

// How many filters are narrowing the page now, for the button on a phone.
$activeCount = count(array_filter(
    $values,
    static fn ($value, string $key): bool => !in_array($key, ['intent', 'sort', 'page'], true)
        && $value !== null && $value !== '' && $value !== [],
    ARRAY_FILTER_USE_BOTH
));

/** Ordered pairs for the JavaScript cascade and the rent ladder swap. */
$pairs = static fn (array $items): array => array_map(
    null,
    array_map('strval', array_keys($items)),
    array_values($items)
);

$payload = [
    'prices' => [
        'sale' => $pairs($price_items($search['prices'])),
        'rent' => $pairs($price_items($search['prices_rent'], true)),
    ],
    'any'      => t('search.any'),
    'selected' => t('search.selected'),
];

$field   = 'flex min-w-0 flex-col rounded-xl px-4 py-2.5 transition-shadow focus-within:ring-2 focus-within:ring-brand-600 xl:rounded-full xl:px-5';
$divider = ' xl:before:absolute xl:before:inset-y-2 xl:before:left-0 xl:before:w-px xl:before:bg-stone-200 relative';
$label   = 'truncate text-[0.65rem] font-semibold uppercase tracking-wider text-stone-600';
$control = 'field field-bare mt-0.5 w-full cursor-pointer truncate bg-transparent text-base font-medium text-stone-900 outline-none sm:text-sm';
$group   = 'mb-2 block text-xs font-semibold text-stone-800';

/** Tick boxes drawn as pills, for the filters that take several answers. */
$pills = static function (string $name, array $items, array $chosen, array $only = []): void {
    ?>
    <div class="flex flex-wrap gap-2">
        <?php foreach ($items as $value => $text): ?>
            <label class="pill"<?= isset($only[$value]) ? ' data-only="' . e($only[$value]) . '"' : '' ?>>
                <input type="checkbox" name="<?= e($name) ?>[]" value="<?= e((string) $value) ?>" <?= in_array((string) $value, $chosen, true) ? 'checked' : '' ?>>
                <span><?= e($text) ?></span>
            </label>
        <?php endforeach; ?>
    </div>
    <?php
};

/** The foot of a picker. */
$pickerFoot = static function (): void {
    ?>
    <div class="js-only flex items-center justify-between gap-3 border-t border-stone-200 px-4 py-3">
        <button type="button" data-picker-clear class="py-1.5 text-sm font-medium text-stone-600 underline-offset-4 hover:text-brand-700 hover:underline"><?= e(t('search.clear')) ?></button>
        <button type="button" data-picker-done class="rounded-full bg-stone-900 px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-700"><?= e(t('search.done')) ?></button>
    </div>
    <?php
};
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

            <!-- District and area: tick as many as you like. Choosing districts
                 shortens the list of areas to theirs. -->
            <details class="picker <?= $field . $divider ?>" data-picker="district">
                <summary>
                    <span class="block <?= $label ?>"><?= e(t('search.district')) ?></span>
                    <span class="block <?= $control ?>" data-picker-value><?= e($summary($districtNames)) ?></span>
                </summary>
                <div class="picker-panel">
                    <div class="picker-options">
                        <?php foreach ($search['districts'] as $value => $district): ?>
                            <label class="picker-option"><input type="checkbox" name="district[]" value="<?= e($value) ?>" <?= in_array($value, $chosenDistricts, true) ? 'checked' : '' ?>><span><?= e($district['label']) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                    <?php $pickerFoot(); ?>
                </div>
            </details>

            <details class="picker <?= $field . $divider ?>" data-picker="area">
                <summary>
                    <span class="block <?= $label ?>"><?= e(t('search.area')) ?></span>
                    <span class="block <?= $control ?>" data-picker-value><?= e($summary($areaNames)) ?></span>
                </summary>
                <div class="picker-panel">
                    <div class="js-only border-b border-stone-200 p-3">
                        <input type="search" data-picker-find autocomplete="off" placeholder="<?= e(t('search.find_area')) ?>" aria-label="<?= e(t('search.find_area')) ?>"
                               class="w-full rounded-lg border border-stone-400 bg-white px-3 py-2.5 text-base text-stone-900 outline-none placeholder:text-stone-500 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 sm:text-sm">
                    </div>
                    <div class="picker-options">
                        <?php foreach ($search['districts'] as $key => $district): ?>
                            <fieldset data-district="<?= e($key) ?>"<?= $chosenDistricts && !in_array($key, $chosenDistricts, true) ? ' hidden' : '' ?>>
                                <legend><?= e($district['label']) ?></legend>
                                <?php foreach ($district['areas'] as $value => $text): ?>
                                    <label class="picker-option"<?= isset($english[$value]) ? ' data-en="' . e($english[$value][0]) . '"' : '' ?>><input type="checkbox" name="area[]" value="<?= e((string) $value) ?>" <?= in_array($value, $chosenAreas, true) ? 'checked' : '' ?>><span><?= e($text) ?></span></label>
                                <?php endforeach; ?>
                            </fieldset>
                        <?php endforeach; ?>
                        <p class="px-4 py-6 text-center text-sm text-stone-600" data-picker-none role="status" hidden><?= e(t('search.no_area')) ?></p>
                    </div>
                    <?php $pickerFoot(); ?>
                </div>
            </details>

            <label class="<?= $field . $divider ?>">
                <span class="<?= $label ?>"><?= e(t('search.type')) ?></span>
                <select name="type" data-search-type class="<?= $control ?>">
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
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-[1fr_1.15fr_1.15fr_.8fr]">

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

            <label class="min-w-0">
                <span class="mb-2 block text-xs font-semibold text-stone-800"><?= e(t('search.reference')) ?></span>
                <input type="search" name="reference" placeholder="REM-1042" autocomplete="off"
                       value="<?= e((string) ($values['reference'] ?? '')) ?>"
                       class="<?= $sub ?> placeholder:text-stone-500">
            </label>
        </div>

        <div class="mt-5 flex flex-col gap-5">
            <?php foreach ($search['subtypes'] as $type => $kinds): ?>
                <fieldset class="min-w-0" data-for-type="<?= e($type) ?>"<?= ($values['type'] ?? null) === $type ? '' : ' data-idle' ?>>
                    <legend class="<?= $group ?>"><?= e(t('search.kind')) ?>: <?= e(mb_strtolower($search['types'][$type])) ?></legend>
                    <?php $pills('subtype', $kinds, (array) ($values['subtype'] ?? [])); ?>
                </fieldset>
            <?php endforeach; ?>

            <fieldset class="min-w-0" data-for-type="plot"<?= ($values['type'] ?? null) === 'plot' ? '' : ' data-idle' ?>>
                <legend class="<?= $group ?>"><?= e(t('search.zoning')) ?></legend>
                <?php $pills('zoning', $search['zonings'], (array) ($values['zoning'] ?? [])); ?>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="<?= $group ?>"><?= e(t('search.condition')) ?></legend>
                <?php $pills('condition', array_diff_key($search['conditions'], ['any' => 1]), (array) ($values['condition'] ?? []), $search['conditions_only']); ?>
            </fieldset>
        </div>
    </div>
    </div>
</form>
