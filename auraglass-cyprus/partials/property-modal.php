<?php
/**
 * AuraGlass Cyprus — Quick-View Property Modal (<dialog>)
 * Welcoming White Glass Theme with Gold & Mediterranean Azure Accents.
 */

declare(strict_types=1);
?>
<dialog id="propertyModal" class="p-0 rounded-3xl bg-transparent max-w-3xl w-[92vw] overflow-hidden focus:outline-none z-50">
    <div class="glass-search-box rounded-3xl p-6 sm:p-8 border border-white shadow-2xl relative text-slate-800 space-y-6">
        
        <!-- Header with Close Button -->
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div class="space-y-1">
                <span id="modalLocation" class="text-xs text-amber-700 font-bold uppercase tracking-wider"></span>
                <h3 id="modalTitle" class="text-2xl sm:text-3xl font-bold font-display text-slate-900 tracking-tight"></h3>
            </div>
            <button type="button" data-close-modal class="p-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 transition-colors cursor-pointer" aria-label="Close modal">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Featured Media Container -->
        <div class="relative h-64 sm:h-80 w-full rounded-2xl overflow-hidden bg-slate-100">
            <img id="modalImage" src="" alt="Property Preview" class="w-full h-full object-cover">
            <div class="absolute bottom-4 left-4 z-10">
                <span id="modalPrice" class="px-4 py-2 rounded-xl text-xl sm:text-2xl font-extrabold font-display bg-white/95 backdrop-blur-md border border-white/80 text-slate-900 shadow-xl"></span>
            </div>
            <div class="absolute top-4 right-4 z-10">
                <span id="modalYield" class="hidden px-3.5 py-1.5 rounded-xl text-xs font-bold bg-amber-500 text-white backdrop-blur-md border border-amber-300 shadow-md"></span>
            </div>
        </div>

        <!-- Specs Strip -->
        <div class="grid grid-cols-3 gap-3 text-center">
            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-100">
                <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Bedrooms</span>
                <div id="modalBeds" class="text-sm sm:text-base font-extrabold text-amber-800 mt-0.5"></div>
            </div>
            <div class="p-3 rounded-xl bg-sky-50/70 border border-sky-100">
                <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Bathrooms</span>
                <div id="modalBaths" class="text-sm sm:text-base font-extrabold text-sky-800 mt-0.5"></div>
            </div>
            <div class="p-3 rounded-xl bg-slate-100/80 border border-slate-200">
                <span class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Total Area</span>
                <div id="modalArea" class="text-sm sm:text-base font-extrabold text-slate-800 mt-0.5"></div>
            </div>
        </div>

        <!-- Description -->
        <div class="space-y-2">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Property Overview</h4>
            <p id="modalDesc" class="text-sm text-slate-700 leading-relaxed font-medium"></p>
        </div>

        <!-- Actions -->
        <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center gap-3">
            <a href="tel:+35725000000" class="w-full sm:flex-1 py-3 px-5 rounded-xl btn-luminous text-white font-bold text-sm text-center flex items-center justify-center gap-2 shadow-md">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>Call JP Consulting Co (+357 25 000 000)</span>
            </a>
            <button type="button" data-close-modal class="w-full sm:w-auto py-3 px-5 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-sm font-bold text-slate-700 transition-colors">
                Close
            </button>
        </div>

    </div>
</dialog>
