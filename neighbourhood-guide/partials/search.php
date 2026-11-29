<?php
/**
 * Direction 2 — the search panel.
 *
 * Laid out in two bands rather than one long row, because this direction argues
 * that the place comes first: "Where" (buy/rent, district, area) sits above
 * "What" (type, bedrooms, price, reference). Behaviour lives in assets/app.js.
 *
 * @var array $search  from data/search.php
 */

$option_tags = static function (array $items, string $placeholder): string {
    $html = '<option value="">' . e($placeholder) . '</option>';

    foreach ($items as $value => $label) {
        $html .= '<option value="' . e((string) $value) . '">' . e((string) $label) . '</option>';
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

$label   = 'mb-1.5 block text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-ink-500';
$control = 'w-full cursor-pointer rounded-xl border border-paper-200 bg-paper-50 px-3.5 py-3 text-sm font-medium text-ink-900 outline-none transition-colors duration-200 hover:border-ink-500 focus:border-sea-600';
?>
<form action="/search" method="get" id="guide-search" data-search
      class="rounded-2xl border border-paper-200 bg-white p-5 shadow-sm sm:p-6">

    <script type="application/json" data-search-payload>
        <?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>
    </script>

    <!-- Band one: where. -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[auto_1fr_1fr_auto] lg:items-end">

        <div class="min-w-0">
            <span class="<?= $label ?>">I want to</span>
            <div class="inline-flex rounded-xl border border-paper-200 bg-paper-50 p-1" role="group" aria-label="Buy or rent">
                <?php foreach ($search['intents'] as $value => $text): ?>
                    <label class="cursor-pointer">
                        <input type="radio" name="intent" value="<?= e($value) ?>"
                               <?= $value === 'sale' ? 'checked' : '' ?>
                               data-search-intent class="peer sr-only">
                        <span class="block rounded-lg px-5 py-2 text-sm font-semibold text-ink-500 transition-colors duration-200 peer-checked:bg-sea-700 peer-checked:text-white">
                            <?= e($text) ?>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <label class="min-w-0 block">
            <span class="<?= $label ?>">District</span>
            <select name="district" data-search-district class="<?= $control ?>">
                <option value="">Anywhere in Cyprus</option>
                <?php foreach ($search['districts'] as $value => $district): ?>
                    <option value="<?= e($value) ?>"><?= e($district['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="min-w-0 block">
            <span class="<?= $label ?>">Area</span>
            <select name="area" data-search-area class="<?= $control ?>">
                <?= $option_tags($allAreas, 'Any area') ?>
            </select>
        </label>

        <button type="submit"
                class="flex items-center justify-center gap-2 rounded-xl bg-sea-700 px-7 py-3 text-sm font-semibold text-white transition-colors duration-200 hover:bg-sea-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-sea-600 focus-visible:ring-offset-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
            </svg>
            Search
        </button>
    </div>

    <!-- Band two: what. -->
    <div class="mt-5 grid gap-4 border-t border-paper-100 pt-5 sm:grid-cols-2 lg:grid-cols-5">

        <label class="min-w-0 block">
            <span class="<?= $label ?>">Property type</span>
            <select name="type" class="<?= $control ?>">
                <?= $option_tags($search['types'], 'Any type') ?>
            </select>
        </label>

        <label class="min-w-0 block">
            <span class="<?= $label ?>">Bedrooms</span>
            <select name="bedrooms" class="<?= $control ?>">
                <?= $option_tags($search['bedrooms'], 'Any') ?>
            </select>
        </label>

        <label class="min-w-0 block">
            <span class="<?= $label ?>">Price from</span>
            <select name="price_min" data-range="price" data-bound="min" class="<?= $control ?>">
                <?= $option_tags($price_items($search['prices']), 'No minimum') ?>
            </select>
        </label>

        <label class="min-w-0 block">
            <span class="<?= $label ?>">Price to</span>
            <select name="price_max" data-range="price" data-bound="max" class="<?= $control ?>">
                <?= $option_tags($price_items($search['prices']), 'No maximum') ?>
            </select>
        </label>

        <label class="min-w-0 block">
            <span class="<?= $label ?>">Reference</span>
            <input type="search" name="reference" placeholder="JP-3081" autocomplete="off"
                   class="<?= $control ?> placeholder:font-normal placeholder:text-ink-500/60">
        </label>
    </div>

    <!-- Advanced -->
    <div class="mt-5 flex justify-center border-t border-paper-100 pt-4">
        <button type="button" data-search-toggle aria-expanded="false" aria-controls="guide-search-advanced"
                class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-sea-700 transition-colors duration-200 hover:text-sea-600">
            Advanced filters
            <svg class="h-4 w-4 transition-transform duration-200" data-search-chevron
                 fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
    </div>

    <!-- The toggled element carries no display utility of its own: a `grid`
         class would out-rank the browser's [hidden] rule and never collapse. -->
    <div id="guide-search-advanced" hidden class="mt-4">
        <div class="grid gap-4 rounded-xl bg-paper-100 p-5 sm:grid-cols-2 lg:grid-cols-4">

            <fieldset class="min-w-0">
                <legend class="<?= $label ?>">Year of construction</legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="year_min" data-range="year" data-bound="min" aria-label="Built from" class="<?= $control ?>">
                        <?= $option_tags($years, 'Min') ?>
                    </select>
                    <select name="year_max" data-range="year" data-bound="max" aria-label="Built to" class="<?= $control ?>">
                        <?= $option_tags($years, 'Max') ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="<?= $label ?>">Total covered area</legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="covered_min" data-range="covered" data-bound="min" aria-label="Covered area from" class="<?= $control ?>">
                        <?= $option_tags($measure_items($search['covered']), 'Min') ?>
                    </select>
                    <select name="covered_max" data-range="covered" data-bound="max" aria-label="Covered area to" class="<?= $control ?>">
                        <?= $option_tags($measure_items($search['covered']), 'Max') ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="<?= $label ?>">Plot area</legend>
                <div class="grid grid-cols-2 gap-2">
                    <select name="plot_min" data-range="plot" data-bound="min" aria-label="Plot area from" class="<?= $control ?>">
                        <?= $option_tags($measure_items($search['plot']), 'Min') ?>
                    </select>
                    <select name="plot_max" data-range="plot" data-bound="max" aria-label="Plot area to" class="<?= $control ?>">
                        <?= $option_tags($measure_items($search['plot']), 'Max') ?>
                    </select>
                </div>
            </fieldset>

            <fieldset class="min-w-0">
                <legend class="<?= $label ?>">Condition</legend>
                <select name="condition" aria-label="Condition" class="<?= $control ?>">
                    <?php foreach ($search['conditions'] as $value => $text): ?>
                        <option value="<?= e($value) ?>"><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </fieldset>
        </div>
    </div>
</form>
