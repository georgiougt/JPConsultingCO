<?php
/**
 * AuraGlass Cyprus — Floating White Glass Navigation Bar
 */

declare(strict_types=1);

$navLinks = $navLinks ?? [
    ['label' => 'Properties',  'href' => '#properties'],
    ['label' => 'Districts',   'href' => '#districts'],
    ['label' => 'Investment',  'href' => '#investment'],
    ['label' => 'PropTech',    'href' => '#investment'],
    ['label' => 'About',       'href' => '#about'],
];
?>
<header class="fixed top-4 inset-x-0 z-50 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto pointer-events-none">
    <nav class="pointer-events-auto rounded-full px-5 sm:px-6 py-3.5 glass-nav flex items-center justify-between transition-all duration-300 shadow-xl" aria-label="Main Navigation">
        <!-- Brand Emblem & Logo -->
        <a href="#" class="flex items-center gap-3 group">
            <div class="relative w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 via-yellow-400 to-sky-500 p-[1.5px] shadow-[0_0_15px_rgba(212,175,55,0.35)] group-hover:shadow-[0_0_25px_rgba(2,132,199,0.5)] transition-all duration-300">
                <div class="w-full h-full bg-white/95 backdrop-blur-md rounded-xl flex items-center justify-center">
                    <span class="font-display font-extrabold text-sm tracking-tighter bg-gradient-to-tr from-amber-600 to-sky-700 bg-clip-text text-transparent group-hover:scale-110 transition-transform">JP</span>
                </div>
            </div>
            <div class="flex flex-col">
                <span class="text-base sm:text-lg font-display font-bold tracking-tight text-slate-900 flex items-center gap-1.5">
                    JP Consulting <span class="bg-gradient-to-r from-amber-600 via-amber-500 to-sky-600 bg-clip-text text-transparent">Co</span>
                </span>
                <span class="text-[10px] tracking-wider uppercase text-slate-500 font-semibold hidden sm:inline-block">Cyprus Luxury Real Estate & PropTech</span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <div class="hidden md:flex items-center gap-1 lg:gap-2">
            <?php foreach ($navLinks as $item): ?>
                <a href="<?= e($item['href']); ?>" class="px-3.5 py-1.5 rounded-full text-sm font-medium text-slate-600 hover:text-slate-950 hover:bg-slate-100 transition-all duration-200">
                    <?= e($item['label']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Action Area -->
        <div class="flex items-center gap-3">
            <!-- "List Property" Luminous Action Button (Gold Gradient) -->
            <button type="button" data-action="list-property" class="btn-luminous px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-bold text-white flex items-center gap-2 transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                <span>List Property</span>
            </button>

            <!-- Mobile Hamburger Toggle -->
            <button type="button" id="mobileMenuBtn" aria-expanded="false" aria-label="Toggle navigation menu" class="md:hidden p-2 rounded-full bg-slate-100 border border-slate-200 text-slate-700 hover:text-slate-950 hover:bg-slate-200 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Drawer Menu -->
    <div id="mobileMenu" class="hidden md:hidden mt-3 rounded-2xl glass-nav p-5 flex flex-col gap-3 shadow-2xl pointer-events-auto border border-white/80 animate-fadeIn">
        <?php foreach ($navLinks as $item): ?>
            <a href="<?= e($item['href']); ?>" class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:text-slate-950 hover:bg-slate-100 transition-colors flex items-center justify-between">
                <span><?= e($item['label']); ?></span>
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        <?php endforeach; ?>
        <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500 px-2">
            <span>Regulated PropTech Portal</span>
            <span class="text-amber-600 font-bold">100% Verified Deeds</span>
        </div>
    </div>
</header>
