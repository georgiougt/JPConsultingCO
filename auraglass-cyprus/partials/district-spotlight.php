<?php
/**
 * AuraGlass Cyprus — Interactive District Spotlight Carousel/Grid
 * Welcoming White Glass cards with gold yields and Mediterranean azure highlights.
 */

declare(strict_types=1);

$districts = $districts ?? [];
?>
<section id="districts" class="relative py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto scroll-mt-24">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto space-y-4 mb-16 reveal-on-scroll">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-50 border border-sky-200 text-xs font-bold text-sky-800 shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
            <span>Regional Investment Intelligence</span>
        </div>
        <h2 class="text-3xl sm:text-5xl font-display font-extrabold text-slate-900 tracking-tight">
            Cyprus District <span class="bg-gradient-to-r from-amber-600 via-amber-500 to-sky-600 bg-clip-text text-transparent">Spotlight</span>
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-medium">
            From the bustling cosmopolitan beachfront of Limassol to the tranquil sunset shores of Paphos and Larnaca’s high-yield marina transformation.
        </p>
    </div>

    <!-- Glass Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        <?php foreach ($districts as $idx => $d): ?>
            <div class="glass-card rounded-3xl overflow-hidden flex flex-col justify-between group border border-white p-1.5 reveal-on-scroll stagger-<?= ($idx % 3) + 1; ?>">
                
                <!-- Card Image Header -->
                <div class="relative h-56 w-full rounded-[22px] overflow-hidden bg-slate-100">
                    <img 
                        src="<?= e(pexels($d['image'], 800, 500)); ?>" 
                        alt="<?= e($d['name']); ?> Cyprus investment district" 
                        loading="lazy"
                        class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700 ease-out"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
                    
                    <!-- Region Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-xl text-xs font-bold font-display uppercase tracking-wider backdrop-blur-md bg-white/95 border border-white/80 text-amber-800 shadow-md">
                            <?= e($d['badge']); ?>
                        </span>
                    </div>

                    <!-- District Name & Tagline Overlay -->
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="text-2xl font-bold font-display text-white tracking-tight drop-shadow-sm">
                            <?= e($d['name']); ?>
                        </h3>
                        <p class="text-xs text-slate-200 font-medium drop-shadow-sm">
                            <?= e($d['tagline']); ?>
                        </p>
                    </div>
                </div>

                <!-- Card Body & Stats -->
                <div class="p-5 flex flex-col flex-grow justify-between space-y-5">
                    
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                        <?= e($d['description']); ?>
                    </p>

                    <!-- Key PropTech Metrics Strip (Gold & Azure) -->
                    <div class="grid grid-cols-3 gap-2 p-3 rounded-2xl bg-amber-50/50 border border-amber-100/80 text-center">
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase tracking-wider font-bold">Avg Price</div>
                            <div class="text-xs sm:text-sm font-extrabold text-slate-900 font-mono mt-0.5">€<?= number_format($d['avg_price_sqm']); ?>/m²</div>
                        </div>
                        <div class="border-x border-amber-200/60">
                            <div class="text-[10px] text-slate-500 uppercase tracking-wider font-bold">Net Yield</div>
                            <div class="text-xs sm:text-sm font-extrabold text-amber-700 font-mono mt-0.5"><?= e($d['avg_yield']); ?></div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase tracking-wider font-bold">YoY Growth</div>
                            <div class="text-xs sm:text-sm font-extrabold text-sky-700 font-mono mt-0.5"><?= e($d['growth_yoy']); ?></div>
                        </div>
                    </div>

                    <!-- Highlight Bullets -->
                    <div class="space-y-1.5 text-xs text-slate-700 font-medium">
                        <?php foreach (array_slice($d['highlights'], 0, 3) as $h): ?>
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="truncate"><?= e($h); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- One-Click District Filter Action -->
                    <div class="pt-2">
                        <button 
                            type="button" 
                            onclick="filterByDistrict('<?= e($d['id']); ?>')"
                            class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-amber-500 hover:text-white border border-slate-200 hover:border-amber-500 text-xs font-bold text-slate-800 transition-all flex items-center justify-center gap-2 cursor-pointer group/btn shadow-sm"
                        >
                            <span>Explore <?= e($d['name']); ?> Listings</span>
                            <svg class="w-3.5 h-3.5 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                </div>

            </div>
        <?php endforeach; ?>
    </div>

</section>
