<?php /** @var array<int, array{label: string, href: string}> $navLinks */ ?>
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6">

        <!-- The header is itself a tile, floating on the white ground. -->
        <div class="tile flex items-center justify-between gap-4 bg-ivory-100 px-4 py-3 sm:px-5">

            <a href="#top" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-500 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V9.75L12 3l7.5 6.75V21M9.75 21v-5.25h4.5V21" />
                    </svg>
                </span>
                <span class="whitespace-nowrap font-display text-base font-semibold tracking-tight text-ink-900">
                    JP <span class="hidden font-medium text-forest-600 sm:inline">Consulting Co</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary">
                <?php foreach ($navLinks as $link): ?>
                    <a href="<?= e($link['href']) ?>"
                       class="rounded-full px-4 py-2 text-sm font-medium text-ink-700 transition-colors duration-200 hover:bg-white hover:text-forest-600">
                        <?= e($link['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="flex items-center gap-2">
                <a href="tel:+35725000000"
                   class="hidden text-sm font-medium text-ink-700 transition-colors hover:text-forest-600 xl:block">
                    +357 25 000 000
                </a>

                <a href="#wizard"
                   class="whitespace-nowrap rounded-full bg-forest-500 px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-forest-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-forest-500 focus-visible:ring-offset-2">
                    <span class="sm:hidden">Start</span>
                    <span class="hidden sm:inline">Start my search</span>
                </a>

                <button type="button"
                        id="nav-toggle"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-ink-900 lg:hidden"
                        aria-expanded="false"
                        aria-controls="mobile-nav">
                    <span class="sr-only">Toggle navigation</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        <nav id="mobile-nav" class="tile mt-2 hidden bg-ivory-100 p-3 lg:hidden" aria-label="Mobile">
            <ul class="space-y-1">
                <?php foreach ($navLinks as $link): ?>
                    <li>
                        <a href="<?= e($link['href']) ?>"
                           class="block rounded-2xl px-4 py-3 text-base font-medium text-ink-900 transition-colors hover:bg-white hover:text-forest-600">
                            <?= e($link['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
