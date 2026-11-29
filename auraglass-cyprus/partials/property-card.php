<?php
/**
 * AuraGlass Cyprus — Welcoming White Glass Property Card Component
 * Frosted white glass container with gold and Mediterranean azure accents.
 */

declare(strict_types=1);

/** @var array $property */
$priceFormatted = $property['intent'] === 'rent'
    ? euro($property['price']) . ($property['rent_frequency'] ?? ' / month')
    : euro($property['price']);
?>
<article 
    class="property-card-item reveal-on-scroll group relative bg-white/85 backdrop-blur-xl border border-white/95 rounded-2xl p-4 text-slate-800 shadow-lg hover:border-amber-400/60 hover:shadow-[0_20px_45px_rgba(212,175,55,0.2)] transition-all duration-300 flex flex-col justify-between"
    data-intent="<?= e($property['intent']); ?>"
    data-type="<?= e($property['type']); ?>"
    data-district="<?= e($property['district']); ?>"
    data-price="<?= (int) $property['price']; ?>"
    data-beds="<?= (int) $property['beds']; ?>"
    data-baths="<?= (int) $property['baths']; ?>"
    data-area="<?= (int) $property['area']; ?>"
    data-description="<?= e($property['description']); ?>"
    data-yield="<?= e($property['yield'] ?? ''); ?>"
>
    <!-- Top Media Frame with Floating Badges & Zoom Hover Effect -->
    <div class="relative w-full h-64 rounded-xl overflow-hidden mb-4 bg-slate-100">
        <img 
            src="<?= e(pexels($property['image'], 800, 600)); ?>" 
            alt="<?= e($property['title']); ?>" 
            loading="lazy"
            class="w-full h-full object-cover object-center transform group-hover:scale-110 transition-transform duration-700 ease-out"
        >
        
        <!-- Subtle gradient overlay on image -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/15 pointer-events-none"></div>

        <!-- Floating Badges Top Left -->
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
            <!-- Intent Badge (Gold for Buy, Mediterranean Azure for Rent) -->
            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wider uppercase backdrop-blur-md shadow-md <?= $property['intent'] === 'buy' ? 'bg-amber-500 text-white border border-amber-300' : 'bg-sky-600 text-white border border-sky-400'; ?>">
                <?= $property['intent'] === 'buy' ? 'For Sale' : 'For Rent'; ?>
            </span>
            <!-- Type Badge -->
            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wide backdrop-blur-md bg-white/90 text-slate-800 border border-white/60 shadow-sm">
                <?= $property['type'] === 'apartment' ? 'Apartment' : 'House / Villa'; ?>
            </span>
            <?php if (!empty($property['verified'])): ?>
                <span class="px-2 py-1 rounded-lg text-[10px] font-bold backdrop-blur-md bg-amber-50/95 text-amber-800 border border-amber-300 flex items-center gap-1 shadow-sm">
                    <svg class="w-3 h-3 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Verified
                </span>
            <?php endif; ?>
        </div>

        <!-- Floating Bookmark / Favorite Heart Top Right -->
        <button 
            type="button" 
            class="fav-btn absolute top-3 right-3 p-2 rounded-full backdrop-blur-md bg-white/80 hover:bg-white border border-white/90 text-slate-700 hover:text-slate-900 transition-all duration-200 z-10 cursor-pointer group/fav shadow-md" 
            aria-label="Save to favorites"
            data-favorite="false"
        >
            <svg class="w-4 h-4 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>

        <!-- Floating Price Pill Bottom Left -->
        <div class="absolute bottom-3 left-3 z-10">
            <span class="property-price px-3.5 py-1.5 rounded-xl text-lg sm:text-xl font-extrabold font-display bg-white/95 backdrop-blur-md border border-white/90 text-slate-950 shadow-md tracking-tight">
                <?= e($priceFormatted); ?>
            </span>
        </div>

        <!-- Energy Rating Bottom Right -->
        <?php if (!empty($property['energy'])): ?>
            <div class="absolute bottom-3 right-3 z-10">
                <span class="px-2 py-1 rounded-md text-[10px] font-bold bg-amber-500/90 text-white backdrop-blur-md border border-amber-300 shadow-sm">
                    Energy <?= e($property['energy']); ?>
                </span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Card Content Body -->
    <div class="flex flex-col flex-grow justify-between space-y-4">
        <div>
            <!-- Location Spec -->
            <div class="flex items-center gap-1.5 text-xs text-slate-500 mb-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="property-location truncate"><?= e($property['location']); ?></span>
            </div>

            <!-- Title -->
            <h3 class="property-title text-lg font-bold font-display text-slate-900 tracking-tight group-hover:text-amber-600 transition-colors line-clamp-1">
                <?= e($property['title']); ?>
            </h3>

            <!-- Short Blurb -->
            <p class="text-xs text-slate-600 mt-1 line-clamp-2 leading-relaxed">
                <?= e($property['description']); ?>
            </p>
        </div>

        <!-- Specifications Strip: Bedrooms, Bathrooms, Covered m² -->
        <div class="pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-center text-xs">
            <!-- Bedrooms -->
            <div class="p-2 rounded-xl bg-amber-50/60 border border-amber-100/80 flex flex-col items-center justify-center">
                <div class="flex items-center gap-1 text-amber-700 font-extrabold">
                    <!-- Bed SVG Icon -->
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span><?= (int) $property['beds']; ?></span>
                </div>
                <span class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold mt-0.5">Beds</span>
            </div>

            <!-- Bathrooms -->
            <div class="p-2 rounded-xl bg-sky-50/60 border border-sky-100/80 flex flex-col items-center justify-center">
                <div class="flex items-center gap-1 text-sky-700 font-extrabold">
                    <!-- Bath SVG Icon -->
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                    </svg>
                    <span><?= (int) $property['baths']; ?></span>
                </div>
                <span class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold mt-0.5">Baths</span>
            </div>

            <!-- Square Meters -->
            <div class="p-2 rounded-xl bg-slate-100/70 border border-slate-200/60 flex flex-col items-center justify-center">
                <div class="flex items-center gap-1 text-slate-700 font-extrabold">
                    <!-- Area SVG Icon -->
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                    </svg>
                    <span><?= (int) $property['area']; ?></span>
                </div>
                <span class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold mt-0.5">m² Covered</span>
            </div>
        </div>

        <!-- Action Row -->
        <div class="pt-2 flex items-center gap-2">
            <button 
                type="button" 
                data-action="preview"
                class="flex-1 py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200 text-xs font-bold text-slate-700 transition-all flex items-center justify-center gap-1.5 hover:border-amber-400 cursor-pointer shadow-sm"
            >
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Quick View</span>
            </button>

            <button 
                type="button" 
                data-action="list-property"
                class="py-2.5 px-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-xs font-bold text-white transition-all flex items-center justify-center gap-1 cursor-pointer shadow-[0_2px_8px_rgba(212,175,55,0.3)] hover:shadow-[0_4px_12px_rgba(212,175,55,0.45)]"
            >
                <span>Inquire</span>
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>

    </div>
</article>
