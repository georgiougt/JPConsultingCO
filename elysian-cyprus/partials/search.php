<?php
/**
 * Direction 3 — the search panel.
 *
 * A plain labelled form on a white card: two rows of four, then a footer bar
 * carrying the advanced toggle and the submit. Investors read forms; nothing
 * here is hidden behind an icon. Behaviour lives in assets/app.js.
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

$label   = 'mb-1.5 block text-xs font-semibold text-ink-900';
$control = 'w-full cursor-pointer rounded-2xl border border-ivory-200 bg-ivory-50 px-4 py-3 text-sm font-medium text-ink-900 outline-none transition-colors duration-200 hover:border-ivory-300 focus:border-forest-500 focus:bg-white';
?>
<form action="/search" method="get" id="investor-search" data-search
      class="tile bg-white p-5 ring-1 ring-inset ring-ivory-200 sm:p-6">

    <script type="application/json" data-search-payload>
        <?= json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>
    </script>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <label class="block min-w-0">
            <span class="<?= $label ?>">Listing type</span>
            <select name="intent" data-search-intent class="<?= $control ?>">
                <?php foreach ($search['intents'] as $value => $text): ?>
                    <option value="<?= e($value) ?>"><?= e($text) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">District</span>
            <select name="district" data-search-district class="<?= $control ?>">
                <option value="">All districts</option>
                <?php foreach ($search['districts'] as $value => $district): ?>
                    <option value="<?= e($value) ?>"><?= e($district['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">Area</span>
            <select name="area" data-search-area class="<?= $control ?>">
                <?= $option_tags($allAreas, 'All areas') ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">Property type</span>
            <select name="type" class="<?= $control ?>">
                <?= $option_tags($search['types'], 'All types') ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">Bedrooms</span>
            <select name="bedrooms" class="<?= $control ?>">
                <?= $option_tags($search['bedrooms'], 'Any') ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">Price from</span>
            <select name="price_min" data-range="price" data-bound="min" class="<?= $control ?>">
                <?= $option_tags($price_items($search['prices']), 'No minimum') ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">Price to</span>
            <select name="price_max" data-range="price" data-bound="max" class="<?= $control ?>">
                <?= $option_tags($price_items($search['prices']), 'No maximum') ?>
            </select>
        </label>

        <label class="block min-w-0">
            <span class="<?= $label ?>">Reference</span>
            <input type="search" name="reference" placeholder="JP-7701" autocomplete="off"
                   class="<?= $control ?> placeholder:font-normal placeholder:text-ink-500/60">
        </label>
    </div>

    <!-- The toggled element below carries no display utility: a `grid` class
         would out-rank the browser's [hidden] rule and never collapse. -->
    <div id="investor-search-advanced" hidden class="mt-5 border-t border-ivory-200 pt-5">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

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

    <!-- Footer bar -->
    <div class="mt-5 flex flex-col gap-3 border-t border-ivory-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
        <button type="button" data-search-toggle aria-expanded="false" aria-controls="investor-search-advanced"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-600 transition-colors duration-200 hover:text-forest-700">
            Advanced filters
            <svg class="h-4 w-4 transition-transform duration-200" data-search-chevron
                 fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </button>

        <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-forest-500 px-8 py-3.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-forest-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-forest-500 focus-visible:ring-offset-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
            </svg>
            Search properties
        </button>
    </div>
</form>
