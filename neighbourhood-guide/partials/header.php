<?php /** @var array<int, array{label: string, href: string}> $navLinks */ ?>
<header class="sticky top-0 z-50 border-b border-paper-200/80 bg-paper-50/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8">

        <a href="#top" class="flex items-baseline gap-2">
            <span class="font-display text-xl font-semibold tracking-tight text-ink-900">JP</span>
            <span class="text-[0.65rem] font-medium uppercase tracking-[0.2em] text-ink-500">Consulting Co</span>
        </a>

        <nav class="hidden items-center gap-8 md:flex" aria-label="Primary">
            <?php foreach ($navLinks as $link): ?>
                <a href="<?= e($link['href']) ?>"
                   class="text-sm font-medium text-ink-700 transition-colors duration-200 hover:text-sea-700">
                    <?= e($link['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-2">
            <a href="#talk"
               class="whitespace-nowrap rounded-full bg-ink-900 px-5 py-2.5 text-sm font-semibold text-paper-50 transition-colors duration-200 hover:bg-sea-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-sea-600 focus-visible:ring-offset-2">
                Talk to us
            </a>

            <button type="button"
                    id="nav-toggle"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-paper-200 text-ink-700 md:hidden"
                    aria-expanded="false"
                    aria-controls="mobile-nav">
                <span class="sr-only">Toggle navigation</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" class="hidden border-t border-paper-200 px-5 py-3 md:hidden" aria-label="Mobile">
        <ul class="space-y-1">
            <?php foreach ($navLinks as $link): ?>
                <li>
                    <a href="<?= e($link['href']) ?>"
                       class="block rounded-lg px-3 py-3 text-base font-medium text-ink-700 transition-colors hover:bg-paper-100 hover:text-sea-700">
                        <?= e($link['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
