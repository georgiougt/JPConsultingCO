<?php /** @var array<int, array{label: string, href: string}> $navLinks */ ?>

<footer class="mx-auto max-w-7xl px-4 pb-6 pt-6 sm:px-6">

    <!-- Closing CTA, as its own green tile -->
    <div class="tile grid gap-6 bg-forest-500 p-8 text-white sm:p-10 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7">
            <h2 class="font-display text-3xl font-semibold leading-tight sm:text-4xl">
                Speak with an advisor who works in your time zone
            </h2>
            <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/85">
                Thirty minutes, no obligation — district comparison, purchase costs and the
                residency route for your nationality.
            </p>
        </div>

        <div class="flex flex-wrap gap-3 lg:col-span-5 lg:justify-end">
            <a href="#wizard"
               class="inline-flex items-center justify-center rounded-full bg-tang-500 px-7 py-3.5 text-sm font-semibold text-ink-900 transition-colors duration-200 hover:bg-tang-400">
                Book a consultation
            </a>
            <a href="tel:+35725000000"
               class="inline-flex items-center justify-center rounded-full bg-white/15 px-7 py-3.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-white/25">
                +357 25 000 000
            </a>
        </div>
    </div>

    <!-- Footer bento -->
    <div class="mt-3 grid gap-3 lg:grid-cols-12">

        <div class="tile bg-ivory-100 p-7 lg:col-span-4">
            <p class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-500 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V9.75L12 3l7.5 6.75V21M9.75 21v-5.25h4.5V21" />
                    </svg>
                </span>
                <span class="font-display text-base font-semibold text-ink-900">
                    JP <span class="font-medium text-forest-600">Consulting Co</span>
                </span>
            </p>
            <p class="mt-4 text-sm leading-relaxed text-ink-700">
                Registered estate agents and relocation advisors, Reg. No. 1284/E.
                Offices in Limassol, Larnaca and London.
            </p>
        </div>

        <nav class="tile bg-white p-7 ring-1 ring-inset ring-ivory-200 lg:col-span-2" aria-label="Footer">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-ink-900">Navigate</h2>
            <ul class="mt-4 space-y-2.5 text-sm">
                <?php foreach ($navLinks as $link): ?>
                    <li><a href="<?= e($link['href']) ?>" class="text-ink-700 transition-colors duration-200 hover:text-forest-600"><?= e($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="tile bg-white p-7 ring-1 ring-inset ring-ivory-200 lg:col-span-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-ink-900">Resources</h2>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="/guides/residency" class="text-ink-700 transition-colors duration-200 hover:text-forest-600">Residency guide</a></li>
                <li><a href="/guides/purchase-costs" class="text-ink-700 transition-colors duration-200 hover:text-forest-600">Purchase cost calculator</a></li>
                <li><a href="/guides/tax" class="text-ink-700 transition-colors duration-200 hover:text-forest-600">Non-dom tax briefing</a></li>
                <li><a href="/guides/yields" class="text-ink-700 transition-colors duration-200 hover:text-forest-600">District yield report</a></li>
            </ul>
        </div>

        <div class="tile bg-tang-500 p-7 text-ink-900 lg:col-span-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider">Talk to us</h2>
            <address class="mt-4 space-y-2.5 text-sm not-italic">
                <p>28 Oktovriou Avenue 249<br>Olympic Residence, 3035 Limassol</p>
                <p><a href="tel:+35725000000" class="font-semibold underline underline-offset-4">+357 25 000 000</a></p>
                <p><a href="mailto:invest@jpconsulting.co" class="font-semibold underline underline-offset-4">invest@jpconsulting.co</a></p>
            </address>
        </div>
    </div>

    <div class="mt-4 flex flex-col gap-3 px-1 text-xs text-ink-500 sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; <?= date('Y') ?> JP Consulting Co Ltd.</p>
        <ul class="flex gap-6">
            <li><a href="/privacy" class="transition-colors hover:text-forest-600">Privacy</a></li>
            <li><a href="/terms" class="transition-colors hover:text-forest-600">Terms</a></li>
            <li><a href="/complaints" class="transition-colors hover:text-forest-600">Complaints</a></li>
        </ul>
    </div>
</footer>

<script src="assets/app.js" defer></script>
</body>
</html>
