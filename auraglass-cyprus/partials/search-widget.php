<?php
/**
 * AuraGlass Cyprus — Luminous White Glass Multi-Mode Search Widget
 * Featuring Gold & Mediterranean Azure Intent Toggles, Selectors, Range Slider, and Luminous Submit.
 */

declare(strict_types=1);

$searchConfig  = $searchConfig ?? [];
$currentIntent = $_GET['intent'] ?? 'buy';
$currentType   = $_GET['type'] ?? 'all';
$currentDist   = $_GET['district'] ?? 'all';
$currentBeds   = $_GET['beds'] ?? 'any';
$currentMaxP   = isset($_GET['max_price']) ? (int) $_GET['max_price'] : ($currentIntent === 'rent' ? 10000 : 6000000);
?>
<div class="w-full max-w-5xl mx-auto px-4 sm:px-6">
    <div class="glass-search-box rounded-3xl p-5 sm:p-7 md:p-8 backdrop-blur-2xl border border-white shadow-2xl relative z-20">
        
        <form id="searchForm" action="#properties" method="GET" class="space-y-6">
            <!-- Top Controls Row: Intent Segments (Gold / Mediterranean Azure) -->
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200/80 pb-5">
                <!-- Intent Toggle Buttons [Buy] / [Rent] -->
                <div class="inline-flex p-1.5 rounded-2xl bg-slate-100/90 border border-slate-200 backdrop-blur-xl shadow-inner">
                    <input type="hidden" name="intent" id="intentInput" value="<?= e($currentIntent); ?>">
                    
                    <button type="button" id="intentBuyBtn" data-intent="buy" class="px-6 py-2 rounded-xl text-sm font-bold transition-all duration-300 flex items-center gap-2 <?= $currentIntent === 'buy' ? 'bg-amber-500 text-white shadow-[0_2px_12px_rgba(212,175,55,0.4)]' : 'text-slate-600 hover:text-slate-900'; ?>">
                        <span class="w-2 h-2 rounded-full <?= $currentIntent === 'buy' ? 'bg-white animate-pulse' : 'bg-slate-400'; ?>"></span>
                        <span>Buy Property</span>
                    </button>

                    <button type="button" id="intentRentBtn" data-intent="rent" class="px-6 py-2 rounded-xl text-sm font-bold transition-all duration-300 flex items-center gap-2 <?= $currentIntent === 'rent' ? 'bg-sky-600 text-white shadow-[0_2px_12px_rgba(2,132,199,0.4)]' : 'text-slate-600 hover:text-slate-900'; ?>">
                        <span class="w-2 h-2 rounded-full <?= $currentIntent === 'rent' ? 'bg-white animate-pulse' : 'bg-slate-400'; ?>"></span>
                        <span>Rent Property</span>
                    </button>
                </div>

                <!-- Mediterranean Title Registry Badge -->
                <div class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-800 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                    </span>
                    <span>Direct MLS & Cyprus Title Registry</span>
                </div>
            </div>

            <!-- Main Filter Grid (District, Type, Price, Beds) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5 items-end">
                
                <!-- 1. District Dropdown (col-span-3) -->
                <div class="lg:col-span-3 space-y-2 text-left">
                    <label for="districtSelect" class="block text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Cyprus District</span>
                    </label>
                    <div class="relative">
                        <select name="district" id="districtSelect" class="w-full appearance-none px-4 py-3 rounded-2xl bg-white hover:bg-slate-50 focus:bg-white border border-slate-300 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-400/30 text-slate-800 text-sm font-medium transition-all duration-200 cursor-pointer shadow-sm">
                            <option value="all" <?= $currentDist === 'all' ? 'selected' : ''; ?>>All Districts (Cyprus)</option>
                            <option value="limassol" <?= $currentDist === 'limassol' ? 'selected' : ''; ?>>Limassol (Coastal & Marina)</option>
                            <option value="paphos" <?= $currentDist === 'paphos' ? 'selected' : ''; ?>>Paphos (Sea Caves & Golf)</option>
                            <option value="larnaca" <?= $currentDist === 'larnaca' ? 'selected' : ''; ?>>Larnaca (Marina & Port)</option>
                            <option value="nicosia" <?= $currentDist === 'nicosia' ? 'selected' : ''; ?>>Nicosia (Capital Core)</option>
                            <option value="famagusta" <?= $currentDist === 'famagusta' ? 'selected' : ''; ?>>Famagusta (Protaras & Ayia Napa)</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- 2. Property Type Selector (col-span-3) -->
                <div class="lg:col-span-3 space-y-2 text-left">
                    <label for="typeSelect" class="block text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Property Type</span>
                    </label>
                    <div class="relative">
                        <select name="type" id="typeSelect" class="w-full appearance-none px-4 py-3 rounded-2xl bg-white hover:bg-slate-50 focus:bg-white border border-slate-300 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-slate-800 text-sm font-medium transition-all duration-200 cursor-pointer shadow-sm">
                            <option value="all" <?= $currentType === 'all' ? 'selected' : ''; ?>>All Types</option>
                            <option value="apartment" <?= $currentType === 'apartment' ? 'selected' : ''; ?>>Apartment / Penthouse</option>
                            <option value="house" <?= $currentType === 'house' ? 'selected' : ''; ?>>House / Luxury Villa</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- 3. Dynamic Price Range Slider (col-span-4) -->
                <div class="lg:col-span-4 space-y-2 text-left">
                    <div class="flex items-center justify-between">
                        <label for="priceRange" class="block text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Max Budget</span>
                        </label>
                        <span id="priceDisplay" class="text-xs font-bold text-amber-700 font-mono">
                            <?= $currentIntent === 'rent' ? '€' . number_format($currentMaxP) . ' / mo' : '€' . number_format($currentMaxP / 1000000, 2) . 'M'; ?>
                        </span>
                    </div>
                    <div class="pt-2 px-1">
                        <input type="range" name="max_price" id="priceRange" min="<?= $currentIntent === 'rent' ? 1000 : 500000; ?>" max="<?= $currentIntent === 'rent' ? 15000 : 10000000; ?>" step="<?= $currentIntent === 'rent' ? 500 : 250000; ?>" value="<?= $currentMaxP; ?>" class="w-full cursor-pointer">
                    </div>
                </div>

                <!-- 4. Luminous Submit Button in Warm Gold (col-span-2) -->
                <div class="lg:col-span-2">
                    <button type="submit" id="searchSubmitBtn" class="btn-luminous w-full py-3.5 px-5 rounded-2xl text-sm font-bold text-white flex items-center justify-center gap-2 cursor-pointer shadow-lg">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Search</span>
                    </button>
                </div>
            </div>

            <!-- Bottom Row: Bedroom Pill Selectors & Active Reset -->
            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-200 text-xs">
                <div class="flex items-center gap-2">
                    <span class="text-slate-600 font-semibold">Bedrooms:</span>
                    <input type="hidden" name="beds" id="bedsInput" value="<?= e($currentBeds); ?>">
                    <div id="bedsContainer" class="inline-flex items-center gap-1.5">
                        <?php 
                        $bedOptions = [
                            'any' => 'Any',
                            '1'   => '1+',
                            '2'   => '2+',
                            '3'   => '3+',
                            '4'   => '4+',
                            '5'   => '5+',
                        ];
                        foreach ($bedOptions as $val => $label): 
                            $valStr = (string) $val;
                            $isActive = (string) $currentBeds === $valStr;
                        ?>
                            <button type="button" data-beds="<?= e($valStr); ?>" class="px-3.5 py-1 rounded-xl font-bold transition-all duration-200 border <?= $isActive ? 'bg-amber-500 border-amber-500 text-white shadow-[0_2px_8px_rgba(212,175,55,0.4)]' : 'bg-slate-100 border-slate-200 text-slate-600 hover:bg-slate-200 hover:text-slate-900'; ?>">
                                <?= e($label); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-slate-500">
                    <span class="flex items-center gap-1 font-medium">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Instant Live Matching
                    </span>
                    <span>&bull;</span>
                    <a href="index.php" class="text-slate-600 hover:text-amber-600 font-semibold transition-colors">Reset Filters</a>
                </div>
            </div>

        </form>

    </div>
</div>
