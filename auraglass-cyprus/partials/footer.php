<?php
/**
 * AuraGlass Cyprus — Welcoming White Glass Footer Partial
 */

declare(strict_types=1);

$navLinks = $navLinks ?? [];
?>
<footer id="about" class="relative mt-24 border-t border-slate-200 bg-white/80 backdrop-blur-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Top Row: Newsletter & Value Proposition -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-12 border-b border-slate-200 items-center">
            <div class="lg:col-span-7 space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-amber-800 shadow-sm">
                    <span>JP Consulting Co Market Watch</span>
                </div>
                <h3 class="text-2xl sm:text-3xl font-bold font-display text-slate-900 tracking-tight">
                    Receive Off-Market Cyprus Investment Briefings
                </h3>
                <p class="text-slate-600 text-sm max-w-xl font-medium">
                    Exclusive first access to pre-launch beachfront villas, marina penthouses, and algorithmic yield audits before public listing.
                </p>
            </div>

            <div class="lg:col-span-5">
                <form onsubmit="event.preventDefault(); alert('Subscribed to JP Consulting Co Market Watch!'); this.reset();" class="flex flex-col sm:flex-row gap-3">
                    <input 
                        type="email" 
                        required 
                        placeholder="Enter your private email..." 
                        class="flex-1 px-4 py-3 rounded-2xl bg-white border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 shadow-sm font-medium"
                    >
                    <button type="submit" class="btn-luminous px-6 py-3 rounded-2xl text-sm font-bold text-white whitespace-nowrap shadow-md">
                        Subscribe
                    </button>
                </form>
                <div class="text-[11px] text-slate-500 mt-2 font-medium">Zero spam. Instant unsubscribe at any time.</div>
            </div>
        </div>

        <!-- Middle Row: Navigation Links & Districts -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 py-12 border-b border-slate-200 text-xs sm:text-sm">
            
            <!-- Col 1: Brand -->
            <div class="col-span-2 md:col-span-1 space-y-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-amber-500 via-yellow-400 to-sky-500 p-[1px] shadow-sm">
                        <div class="w-full h-full bg-white rounded-lg flex items-center justify-center font-bold font-display text-xs bg-gradient-to-tr from-amber-600 to-sky-700 bg-clip-text text-transparent">
                            JP
                        </div>
                    </div>
                    <span class="font-display font-bold text-slate-900 text-base">JP Consulting Co</span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium">
                    Operated by JP Consulting Co Ltd. Registered Real Estate Agency Reg. No. 1284/E. 28 Oktovriou Avenue 249, Olympic Residence, Limassol.
                </p>
                <div class="text-xs text-amber-700 font-bold font-mono">
                    Tel: +357 25 000 000
                </div>
            </div>

            <!-- Col 2: Districts -->
            <div class="space-y-3">
                <div class="font-bold font-display uppercase tracking-wider text-xs text-slate-900">Cyprus Districts</div>
                <ul class="space-y-2 text-slate-600 font-medium">
                    <li><a href="index.php?district=limassol#properties" class="hover:text-amber-600 transition-colors">Limassol Marina & Coast</a></li>
                    <li><a href="index.php?district=paphos#properties" class="hover:text-amber-600 transition-colors">Paphos & Sea Caves</a></li>
                    <li><a href="index.php?district=larnaca#properties" class="hover:text-amber-600 transition-colors">Larnaca Marina Quarter</a></li>
                    <li><a href="index.php?district=nicosia#properties" class="hover:text-amber-600 transition-colors">Nicosia Diplomatic Core</a></li>
                    <li><a href="index.php?district=famagusta#properties" class="hover:text-amber-600 transition-colors">Protaras & Ayia Napa</a></li>
                </ul>
            </div>

            <!-- Col 3: PropTech & Services -->
            <div class="space-y-3">
                <div class="font-bold font-display uppercase tracking-wider text-xs text-slate-900">Advisory & Legal</div>
                <ul class="space-y-2 text-slate-600 font-medium">
                    <li><a href="#investment" class="hover:text-amber-600 transition-colors">Cyprus Permanent Residency (6.2)</a></li>
                    <li><a href="#investment" class="hover:text-amber-600 transition-colors">Land Registry Due Diligence</a></li>
                    <li><a href="#investment" class="hover:text-amber-600 transition-colors">Algorithmic Valuation Engine</a></li>
                    <li><button type="button" data-action="list-property" class="text-left hover:text-amber-600 transition-colors font-medium">List Developer Project</button></li>
                    <li><a href="tel:+35725000000" class="hover:text-amber-600 transition-colors">Private Client Desk</a></li>
                </ul>
            </div>

            <!-- Col 4: Property Types -->
            <div class="space-y-3">
                <div class="font-bold font-display uppercase tracking-wider text-xs text-slate-900">Browse By Type</div>
                <ul class="space-y-2 text-slate-600 font-medium">
                    <li><a href="index.php?intent=buy&type=apartment#properties" class="hover:text-amber-600 transition-colors">Seafront Apartments For Sale</a></li>
                    <li><a href="index.php?intent=buy&type=house#properties" class="hover:text-amber-600 transition-colors">Luxury Villas For Sale</a></li>
                    <li><a href="index.php?intent=rent&type=apartment#properties" class="hover:text-sky-600 transition-colors">High-End Coastal Rentals</a></li>
                    <li><a href="index.php?intent=rent&type=house#properties" class="hover:text-sky-600 transition-colors">Golf & Beach Villas For Rent</a></li>
                </ul>
            </div>

        </div>

        <!-- Bottom Row: Copyright & Disclaimers -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 font-medium">
            <div>
                &copy; <?= date('Y'); ?> JP Consulting Co Ltd. All rights reserved.
            </div>
            <div class="flex items-center gap-4">
                <span>Privacy & Cookies</span>
                <span>&bull;</span>
                <span>Terms of Service</span>
                <span>&bull;</span>
                <span>CREA Licensed No. 1284/E</span>
            </div>
        </div>

    </div>
</footer>

<!-- Modals -->
<?php render(__DIR__ . '/property-modal.php'); ?>
<?php render(__DIR__ . '/list-modal.php'); ?>

<!-- Interactive Behavior Controller Script -->
<script src="./assets/app.js"></script>
</body>
</html>
