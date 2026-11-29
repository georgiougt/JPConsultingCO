<?php
/**
 * Admin chrome — sidebar, topbar, flash messages.
 *
 * Deliberately plainer than the public site: this is a working tool, so it uses
 * one column of dense controls rather than the editorial layout out front.
 */

declare(strict_types=1);

if (!function_exists('admin_nav')) {
    function admin_nav(): array
    {
        return [
            ['label' => 'Dashboard',  'href' => '/admin/',           'icon' => 'M2.25 12l8.954-8.955a1.5 1.5 0 012.122 0L22.28 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75'],
            ['label' => 'Properties', 'href' => '/admin/properties', 'icon' => 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21'],
            ['label' => 'Area guides','href' => '/admin/locations',  'icon' => 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z'],
            ['label' => 'Blog',       'href' => '/admin/posts',      'icon' => 'M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5'],
            ['label' => 'Enquiries',  'href' => '/admin/enquiries',  'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75'],
            ['label' => 'Settings',   'href' => '/admin/settings',   'icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z'],
        ];
    }
}

if (!function_exists('admin_page')) {
    /**
     * Render a full admin screen.
     * $options: title, heading, lede, actions (raw HTML for the header buttons).
     */
    function admin_page(array $options, callable $body): void
    {
        $flash   = flash();
        $here    = current_path();
        $pending = enquiries_unhandled_count();
        ?>
        <!DOCTYPE html>
        <html lang="en" class="h-full">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="robots" content="noindex, nofollow">
            <title><?= e($options['title'] ?? 'Admin') ?> — <?= e(site('name')) ?></title>

            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="<?= e(asset('assets/tailwind.css')) ?>">

        </head>
        <body class="h-full bg-stone-100 font-sans text-stone-900">
        <div class="flex min-h-full flex-col lg:flex-row">

            <!-- Sidebar -->
            <aside class="flex shrink-0 flex-col bg-stone-900 text-stone-300 lg:w-64">
                <div class="flex items-center justify-between px-6 py-5 lg:block">
                    <a href="<?= e(url('/admin/')) ?>" class="flex items-baseline gap-2">
                        <span class="font-display text-xl font-semibold text-white">JP</span>
                        <span class="text-[0.6rem] uppercase tracking-[0.2em] text-stone-500">Admin</span>
                    </a>
                    <button type="button" id="adm-nav-toggle"
                            class="rounded-lg border border-white/20 p-2 text-white lg:hidden"
                            aria-expanded="false" aria-controls="adm-nav">
                        <span class="sr-only">Toggle menu</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        </svg>
                    </button>
                </div>

                <nav id="adm-nav" class="hidden flex-1 px-3 pb-4 lg:block" aria-label="Admin">
                    <ul class="space-y-1">
                        <?php foreach (admin_nav() as $item): ?>
                            <?php
                            $path   = rtrim($item['href'], '/');
                            $active = $here === $path || ($path === '/admin' && $here === '/admin/')
                                || ($path !== '/admin' && str_starts_with($here, $path));
                            ?>
                            <li>
                                <a href="<?= e(url($item['href'])) ?>"
                                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors <?= $active ? 'bg-white/10 text-white' : 'text-stone-400 hover:bg-white/5 hover:text-white' ?>">
                                    <svg class="h-4.5 w-4.5 shrink-0" style="width:1.125rem;height:1.125rem" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="<?= $item['icon'] ?>" />
                                    </svg>
                                    <?= e($item['label']) ?>
                                    <?php if ($item['label'] === 'Enquiries' && $pending > 0): ?>
                                        <span class="ml-auto rounded-full bg-brand-600 px-2 py-0.5 text-[0.65rem] font-semibold text-white"><?= (int) $pending ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <ul class="mt-6 space-y-1 border-t border-white/10 pt-4">
                        <li>
                            <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-400 transition-colors hover:bg-white/5 hover:text-white">
                                <svg class="shrink-0" style="width:1.125rem;height:1.125rem" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                                View site
                            </a>
                        </li>
                        <li>
                            <form method="post" action="<?= e(url('/admin/logout.php')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-400 transition-colors hover:bg-white/5 hover:text-white">
                                    <svg class="shrink-0" style="width:1.125rem;height:1.125rem" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                    </svg>
                                    Log out
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main -->
            <div class="min-w-0 flex-1">
                <header class="border-b border-stone-200 bg-white px-6 py-6 sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h1 class="font-display text-2xl font-semibold text-stone-900 sm:text-3xl">
                                <?= e($options['heading'] ?? $options['title'] ?? '') ?>
                            </h1>
                            <?php if (!empty($options['lede'])): ?>
                                <p class="mt-1.5 text-sm text-stone-600"><?= e($options['lede']) ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($options['actions'])): ?>
                            <div class="flex shrink-0 flex-wrap gap-2"><?= $options['actions'] ?></div>
                        <?php endif; ?>
                    </div>
                </header>

                <main class="px-6 py-8 sm:px-8">
                    <?php if (auth_password_is_default()): ?>
                        <div class="mb-6 flex flex-wrap items-center gap-3 rounded-xl border border-amber-300 bg-amber-50 px-5 py-4">
                            <svg class="h-5 w-5 shrink-0 text-amber-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <p class="flex-1 text-sm text-amber-900">
                                This panel is still using the default password. Change it before the site goes live.
                            </p>
                            <a href="<?= e(url('/admin/settings')) ?>"
                               class="rounded-full bg-amber-800 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-amber-900">
                                Change password
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ($flash): ?>
                        <div role="status"
                             class="mb-6 rounded-xl px-5 py-4 text-sm font-medium <?= $flash['type'] === 'error' ? 'bg-red-50 text-red-800 ring-1 ring-red-200' : 'bg-emerald-50 text-emerald-900 ring-1 ring-emerald-200' ?>">
                            <?= e($flash['message']) ?>
                        </div>
                    <?php endif; ?>

                    <?php $body(); ?>
                </main>
            </div>
        </div>

        <script>
            (function () {
                var toggle = document.getElementById('adm-nav-toggle');
                var nav    = document.getElementById('adm-nav');
                if (!toggle || !nav) { return; }
                toggle.addEventListener('click', function () {
                    var open = nav.classList.toggle('hidden') === false;
                    toggle.setAttribute('aria-expanded', String(open));
                });
            })();
        </script>
        </body>
        </html>
        <?php
    }
}
