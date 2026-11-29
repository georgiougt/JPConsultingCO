<?php
/**
 * AuraGlass Cyprus — "List Property" Owner Modal (<dialog>)
 * Welcoming White Glass Theme with Gold & Mediterranean Azure Accents.
 */

declare(strict_types=1);
?>
<dialog id="listModal" class="p-0 rounded-3xl bg-transparent max-w-2xl w-[92vw] overflow-hidden focus:outline-none z-50">
    <div class="glass-search-box rounded-3xl p-6 sm:p-8 border border-white shadow-2xl relative text-slate-800 space-y-6">
        
        <!-- Header with Close Button -->
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
            <div class="space-y-1">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider">Owner & Developer Portal</span>
                <h3 class="text-2xl font-bold font-display text-slate-900 tracking-tight">List Your Cyprus Property</h3>
                <p class="text-xs text-slate-500 font-medium">Feature your asset across JP Consulting Co’s verified investor network.</p>
            </div>
            <button type="button" data-close-modal class="p-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 transition-colors cursor-pointer" aria-label="Close modal">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form onsubmit="event.preventDefault(); alert('Thank you! Your listing inquiry has been received. A JP Consulting Co advisor will contact you within 2 business hours to verify title deeds and schedule 3D scanning.'); document.getElementById('listModal').close();" class="space-y-4 text-left">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Full Name</label>
                    <input type="text" required placeholder="Alexander Constantinou" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Contact Email</label>
                    <input type="email" required placeholder="owner@example.com" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Phone (WhatsApp)</label>
                    <input type="tel" required placeholder="+357 99 000 000" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">District Location</label>
                    <select required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium">
                        <option value="Limassol">Limassol</option>
                        <option value="Paphos">Paphos</option>
                        <option value="Larnaca">Larnaca</option>
                        <option value="Nicosia">Nicosia</option>
                        <option value="Famagusta">Famagusta / Protaras</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Listing Type</label>
                    <select required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium">
                        <option value="sale">For Sale</option>
                        <option value="rent">For Rent (Long-Term)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700">Target Asking Price (€)</label>
                    <input type="number" required placeholder="e.g. 1500000" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Property Details / Title Deed Reference</label>
                <textarea rows="3" placeholder="Specify property type (Penthouse / Villa / Apartment), covered area, Title Deed status, or developer project details..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 font-medium"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
                <button type="button" data-close-modal class="py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-sm font-bold text-slate-600 transition-colors">
                    Cancel
                </button>
                <button type="submit" class="btn-luminous py-2.5 px-6 rounded-xl text-sm font-bold text-white shadow-md">
                    Submit Property Listing
                </button>
            </div>
        </form>

    </div>
</dialog>
