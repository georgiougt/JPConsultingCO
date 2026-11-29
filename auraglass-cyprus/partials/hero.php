<?php
/**
 * AuraGlass Cyprus — Welcoming Mediterranean Hero Section
 */

declare(strict_types=1);

$searchConfig = $searchConfig ?? [];
?>
<section class="relative min-h-[92vh] flex flex-col justify-center items-center pt-32 pb-20 overflow-hidden">
    
    <!-- Coastal Background Image with Warm Sunlit Mediterranean Gradient Mesh Overlay -->
    <div class="absolute inset-0 z-0">
        <img 
            src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080" 
            alt="Cyprus sun-drenched coastal shoreline over turquoise waters" 
            class="w-full h-full object-cover object-center scale-105 transform animate-pulse [animation-duration:14s]"
            fetchpriority="high"
        >
        <!-- Sunlit Transparent Light Mesh & Mediterranean Glow Overlays -->
        <div class="absolute inset-0 bg-gradient-to-b from-white/75 via-white/60 to-stone-50/95"></div>
        <div class="absolute inset-0 bg-radial-gradient from-amber-100/30 via-transparent to-stone-50/80 mix-blend-multiply"></div>
        <!-- Soft golden-warm vignette -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-amber-200/20 via-sky-100/20 to-stone-50/90"></div>
    </div>

    <!-- Hero Content Container -->
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 text-center space-y-8">
        
        <!-- Glowing Pill Tag in Warm Gold & Mediterranean Sea with Shimmer Sweep -->
        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass-nav shimmer-badge border border-amber-300/60 text-xs font-bold tracking-wide uppercase text-amber-800 shadow-[0_0_20px_rgba(212,175,55,0.2)]">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
            <span>JP Consulting Co — Mediterranean PropTech Portal</span>
        </div>

        <!-- Headline & Sub-headline -->
        <div class="space-y-4 max-w-4xl mx-auto">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-display font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                Find Your <span class="bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-700 bg-clip-text text-transparent drop-shadow-sm">Sanctuary</span> in the Sun
            </h1>
            <p class="text-base sm:text-xl text-slate-700 font-medium max-w-2xl mx-auto leading-relaxed">
                Discover verified luxury apartments and coastal houses for sale or rent across Limassol, Paphos, Larnaca, Nicosia, and Famagusta.
            </p>
        </div>

        <!-- Search Widget Component (Luminous White Glass) -->
        <div class="pt-2 sm:pt-4">
            <?php render(__DIR__ . '/search-widget.php', ['searchConfig' => $searchConfig]); ?>
        </div>

        <!-- Trust Stats / Micro Strip in Luminous White Glass with Scroll Reveal -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto pt-6 text-left">
            <div class="p-4 rounded-2xl glass-card text-center sm:text-left border border-white/90 reveal-on-scroll stagger-1">
                <div class="text-2xl font-extrabold font-display text-slate-900">€2.8B+</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Verified Cyprus Real Estate</div>
            </div>
            <div class="p-4 rounded-2xl glass-card text-center sm:text-left border border-white/90 reveal-on-scroll stagger-2">
                <div class="text-2xl font-extrabold font-display text-amber-600">100%</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Clean Title Deed Guarantee</div>
            </div>
            <div class="p-4 rounded-2xl glass-card text-center sm:text-left border border-white/90 reveal-on-scroll stagger-3">
                <div class="text-2xl font-extrabold font-display text-sky-600">0%</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Buyer Brokerage Commission</div>
            </div>
            <div class="p-4 rounded-2xl glass-card text-center sm:text-left border border-white/90 reveal-on-scroll stagger-4">
                <div class="text-2xl font-extrabold font-display text-amber-700">340 Days</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Annual Mediterranean Sunshine</div>
            </div>
        </div>

    </div>

</section>
