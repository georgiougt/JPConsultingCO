<?php /** @var array<int, array{label: string, href: string}> $navLinks */ ?>
<footer class="bg-stone-900 text-stone-300">
    <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">

            <div class="max-w-sm">
                <p class="font-display text-3xl font-semibold text-white">JP <span class="text-sand-300">Consulting Co</span></p>
                <p class="mt-4 text-sm leading-relaxed text-stone-400">
                    <?= e(t('footer.blurb', [
                        'offices' => implode(', ', array_map('city_label', (array) site('offices'))),
                    ])) ?>
                </p>
                <?php if ((string) site('reg') !== ''): ?>
                    <p class="mt-3 text-sm leading-relaxed text-stone-400"><?= e(t('footer.licence', ['reg' => site('reg')])) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-white"><?= e(t('footer.explore')) ?></h2>
                <ul class="mt-5 space-y-3 text-sm">
                    <?php foreach ($navLinks as $link): ?>
                        <li>
                            <a href="<?= e(url($link['href'])) ?>" class="text-stone-400 transition-colors duration-300 hover:text-sand-300">
                                <?= e($link['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-white"><?= e(t('footer.search')) ?></h2>
                <ul class="mt-5 space-y-3 text-sm">
                    <?php foreach (locations_published() as $location): ?>
                        <li>
                            <a href="<?= e(location_url($location)) ?>" class="text-stone-400 transition-colors hover:text-sand-300">
                                <?= e(t('footer.property_in', [
                                    'place' => location_label($location['district']),
                                ])) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="<?= e(url('/for-sale')) ?>?type=penthouse" class="text-stone-400 transition-colors hover:text-sand-300"><?= e(t('footer.penthouses')) ?></a></li>
                    <li><a href="<?= e(url('/for-rent')) ?>" class="text-stone-400 transition-colors hover:text-sand-300"><?= e(t('footer.long_lets')) ?></a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-white"><?= e(t('footer.office')) ?></h2>
                <address class="mt-5 space-y-3 text-sm not-italic text-stone-400">
                    <p><?= e(site('address')[0]) ?><br><?= e(site('address')[1]) ?>, <?= e(site('address')[2]) ?></p>
                    <p><a href="tel:<?= e(site('phone_href')) ?>" class="transition-colors hover:text-sand-300"><?= e(site('phone')) ?></a></p>
                    <p><a href="mailto:<?= e(site('email')) ?>" class="transition-colors hover:text-sand-300"><?= e(site('email')) ?></a></p>
                </address>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-8 text-xs text-stone-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= date('Y') ?> <?= e(site('legal')) ?>. <?= e(t('footer.rights')) ?></p>
            <ul class="flex flex-wrap gap-6">
                <li><a href="<?= e(url('/contact')) ?>" class="transition-colors hover:text-sand-300"><?= e(t('nav.contact')) ?></a></li>
                <li><a href="<?= e(url('/privacy')) ?>" class="transition-colors hover:text-sand-300"><?= e(t('form.privacy_link')) ?></a></li>
            </ul>
        </div>
    </div>
</footer>

<script src="<?= e(asset('assets/app.js')) ?>" defer></script>
</body>
</html>
