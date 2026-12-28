<?php
/**
 * Sticky masthead.
 * Transparent over the home hero; solid from the first pixel on interior pages.
 *
 * @var array<int, array{label: string, href: string}> $navLinks
 * @var string $variant  'transparent' | 'solid'
 */
$variant = $variant ?? 'solid';
$solid   = $variant === 'solid';
$here    = current_path();

// Switching language keeps the filters. Only on the pages that have any: a
// ?sent=1 or a campaign tag has no business on another address.
$query = in_array($here, ['/for-sale', '/for-rent', '/blog'], true)
    ? (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY)
    : '';
// A page that does not exist does not exist in Greek either: offer the homepage.
$missing   = http_response_code() === 404;
$languages = array_map(
    static fn (array $option): array => [
        'href' => $missing ? url('/', $option['code']) : $option['href'] . ($query !== '' ? '?' . $query : ''),
    ] + $option,
    locale_switch_links()
);
?>
<a href="#top" class="skip-link"><?= e(t('nav.skip')) ?></a>
<header id="site-header"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-400 ease-out"
        data-variant="<?= e($variant) ?>"
        data-state="<?= $solid ? 'solid' : 'top' ?>">
    <div class="header-bar mx-auto flex max-w-7xl items-center justify-between px-5 py-5 transition-all duration-400 sm:px-8 lg:px-12">

        <!-- Wordmark -->
        <a href="<?= e(url('/')) ?>" class="group flex shrink-0 items-baseline gap-2 whitespace-nowrap">
            <span class="font-display text-2xl font-semibold tracking-tight text-white transition-colors duration-400"
                  data-ink>JP</span>
            <span class="text-[0.65rem] uppercase tracking-wider text-white/80 min-[390px]:tracking-widest transition-colors duration-400"
                  data-ink-muted>Consulting Co</span>
        </a>

        <!-- Desktop navigation -->
        <nav class="hidden items-center gap-5 lg:flex xl:gap-9" aria-label="<?= e(t('nav.primary')) ?>">
            <?php foreach ($navLinks as $link): ?>
                <?php $active = $here === $link['href'] || str_starts_with($here, $link['href'] . '/'); ?>
                <a href="<?= e(url($link['href'])) ?>"
                   class="group relative text-sm font-medium text-white/90 transition-colors duration-300 hover:text-white"
                   data-ink-nav
                   <?= $active ? 'data-nav-active aria-current="page"' : '' ?>>
                    <?= e($link['label']) ?>
                    <span class="absolute -bottom-1.5 left-0 h-px bg-brand-500 transition-all duration-300 <?= $active ? 'w-full' : 'w-0 group-hover:w-full' ?>"></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="flex shrink-0 items-center gap-3">

            <!-- Language. A plain list of links, not a script-driven menu: a
                 crawler follows these, and they are what ties the three
                 language versions together in the eyes of a search engine. -->
            <div class="relative hidden lg:block" data-lang-menu>
                <button type="button"
                        class="flex items-center gap-1.5 rounded-full border border-white/30 px-3 py-2 text-xs font-medium text-white/90 transition-colors duration-300 hover:text-white"
                        data-ink-button
                        aria-expanded="false"
                        aria-haspopup="true"
                        aria-controls="lang-menu">
                    <span class="sr-only"><?= e(t('nav.choose_language')) ?></span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.5-2.4 3.75-5.4 3.75-9S14.5 5.4 12 3m0 18c-2.5-2.4-3.75-5.4-3.75-9S9.5 5.4 12 3M3.6 9h16.8M3.6 15h16.8" />
                    </svg>
                    <?= e(strtoupper(current_locale())) ?>
                </button>
                <ul id="lang-menu"
                    class="absolute right-0 top-full mt-2 hidden w-40 overflow-hidden rounded-xl bg-white py-1 shadow-xl ring-1 ring-stone-200">
                    <?php foreach ($languages as $option): ?>
                        <li>
                            <a href="<?= e($option['href']) ?>"
                               hreflang="<?= e($option['code']) ?>"
                               lang="<?= e($option['code']) ?>"
                               class="block px-4 py-2.5 text-sm transition-colors <?= $option['current'] ? 'bg-sand-50 font-semibold text-brand-700' : 'text-stone-700 hover:bg-sand-50 hover:text-brand-700' ?>"
                               <?= $option['current'] ? 'aria-current="true"' : '' ?>>
                                <?= e($option['native']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a href="tel:<?= e(site('phone_href')) ?>"
               class="hidden whitespace-nowrap text-sm font-medium text-white/90 transition-colors duration-300 xl:block"
               data-ink-nav><?= e(site('phone')) ?></a>

            <a href="<?= e(url('/contact')) ?>"
               class="whitespace-nowrap rounded-full bg-brand-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-brand-600/20 transition-all duration-300 hover:bg-brand-700 hover:shadow-xl sm:px-5 sm:text-sm">
                <span class="sm:hidden"><?= e(t('nav.enquire')) ?></span>
                <span class="hidden sm:inline"><?= e(t('nav.book')) ?></span>
            </a>

            <!-- Mobile menu toggle -->
            <button type="button"
                    id="nav-toggle"
                    class="flex h-11 w-11 items-center justify-center rounded-full border border-white/30 text-white transition-colors duration-300 lg:hidden"
                    data-ink-button
                    aria-expanded="false"
                    aria-controls="mobile-nav">
                <span class="sr-only"><?= e(t('nav.toggle')) ?></span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile drawer -->
    <nav id="mobile-nav"
         class="hidden border-t border-stone-200 bg-stone-50 px-5 py-4 lg:!hidden"
         aria-label="<?= e(t('nav.mobile')) ?>">
        <ul class="space-y-1">
            <?php foreach ($navLinks as $link): ?>
                <li>
                    <a href="<?= e(url($link['href'])) ?>"
                       class="block rounded-lg px-3 py-3 text-base font-medium text-stone-800 transition-colors hover:bg-sand-100 hover:text-brand-700">
                        <?= e($link['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="pt-2">
                <a href="tel:<?= e(site('phone_href')) ?>"
                   class="block rounded-lg px-3 py-3 text-base font-medium text-brand-700"><?= e(site('phone')) ?></a>
            </li>
            <li class="mt-2 border-t border-stone-200 pt-3">
                <p class="px-3 pb-1 text-[0.65rem] font-semibold uppercase tracking-widest text-stone-500">
                    <?= e(t('nav.language')) ?>
                </p>
                <ul class="flex flex-wrap gap-2 px-3 pt-1">
                    <?php foreach ($languages as $option): ?>
                        <li>
                            <a href="<?= e($option['href']) ?>"
                               hreflang="<?= e($option['code']) ?>"
                               lang="<?= e($option['code']) ?>"
                               class="inline-flex rounded-full border px-4 py-2 text-sm transition-colors <?= $option['current'] ? 'border-brand-600 bg-brand-600 font-semibold text-white' : 'border-stone-300 text-stone-700 hover:border-brand-600 hover:text-brand-700' ?>"
                               <?= $option['current'] ? 'aria-current="true"' : '' ?>>
                                <?= e($option['native']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>
        </ul>
    </nav>
</header>

<?php if ($solid): ?>
    <!-- Spacer: the masthead is fixed, so interior pages start below it. -->
    <div aria-hidden="true" class="h-[4.5rem]"></div>
<?php endif; ?>
