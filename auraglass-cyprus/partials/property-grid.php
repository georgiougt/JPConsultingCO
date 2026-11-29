<?php
/**
 * AuraGlass Cyprus — Dynamic Property Grid (Welcoming White Glass Theme)
 */

declare(strict_types=1);

/** @var array $properties */
$count = count($properties);
?>
<section id="properties" class="relative py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto scroll-mt-24">
    
    <!-- Section Header Strip -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 pb-6 border-b border-slate-200">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-amber-800 shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                <span>Verified Cyprus Portfolio</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-display font-extrabold text-slate-900 tracking-tight">
                Curated Luxury Residences
            </h2>
            <p class="text-slate-600 text-sm sm:text-base max-w-xl font-medium">
                Every residence features verified Land Registry title deeds, bioclimatic architecture, and comprehensive investment projections.
            </p>
        </div>

        <!-- Filter Metrics & Counter -->
        <div class="flex flex-col items-start md:items-end gap-2">
            <span id="resultsCounter" class="px-4 py-2 rounded-2xl glass-nav text-sm font-extrabold font-display text-slate-900 border border-white shadow-md">
                <?= $count; ?> Propert<?= $count === 1 ? 'y' : 'ies'; ?> Found
            </span>
            <div id="activeFiltersContainer" class="flex flex-wrap items-center gap-1.5">
                <!-- Populated dynamically by app.js or PHP -->
            </div>
        </div>
    </div>

    <!-- Dynamic 3-Column Grid Loop -->
    <div id="propertyGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        <?php foreach ($properties as $property): ?>
            <?php render(__DIR__ . '/property-card.php', ['property' => $property]); ?>
        <?php endforeach; ?>
    </div>

    <!-- No Results Empty State Handled Dynamically -->
    <div id="noResultsState" class="<?= $count === 0 ? '' : 'hidden'; ?> text-center py-20 px-6 rounded-3xl glass-card max-w-2xl mx-auto my-8 space-y-5 border border-white">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600 shadow-inner">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <div class="space-y-2">
            <h3 class="text-xl font-bold font-display text-slate-900">No Matching Properties Found</h3>
            <p class="text-slate-600 text-sm max-w-md mx-auto">
                No active residences match your selected combination of district, intent, and budget criteria.
            </p>
        </div>
        <div>
            <a href="index.php#properties" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl btn-luminous text-xs font-bold text-white shadow-md">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Reset All Search Filters</span>
            </a>
        </div>
    </div>

</section>
