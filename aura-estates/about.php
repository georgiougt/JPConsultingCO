<?php
/** /about — who realestatemarket.cy are, how they work, and who the client deals with. */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

/* Placeholder team — replace with the client's own people before launch. */
$team = [
    [
        'name'  => 'Elena Papadopoulou',
        'role'  => t('team.r1'),
        'bio'   => t('team.b1'),
        'image' => 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg',
    ],
    [
        'name'  => 'Marios Christofi',
        'role'  => t('team.r2'),
        'bio'   => t('team.b2'),
        'image' => 'https://images.pexels.com/photos/2379005/pexels-photo-2379005.jpeg',
    ],
    [
        'name'  => 'Sophia Ioannou',
        'role'  => t('team.r3'),
        'bio'   => t('team.b3'),
        'image' => 'https://images.pexels.com/photos/1181519/pexels-photo-1181519.jpeg',
    ],
    [
        'name'  => 'Andreas Georgiou',
        'role'  => t('team.r4'),
        'bio'   => t('team.b4'),
        'image' => 'https://images.pexels.com/photos/614810/pexels-photo-614810.jpeg',
    ],
];

// The commitments, from the language catalogue so they read as promises
// in whichever language the client is reading them.
$principles = [];
for ($i = 1; $i <= 2; $i++) {
    $principles[] = ['title' => t("about.p{$i}_title"), 'copy' => t("about.p{$i}_copy")];
}

// Figures counted from the site itself. Claims about turnover, years or head
// count need evidence from the agency before they go here.
$counts = property_counts();
$stats  = array_filter([
    [count((array) site('offices')), t('about.stat_offices')],
    [(int) ($counts['sale'] ?? 0), t('about.stat_sale')],
    [(int) ($counts['rent'] ?? 0), t('about.stat_rent')],
    [
        (int) db()->query("SELECT COUNT(DISTINCT district) FROM properties WHERE status = 'published'")->fetchColumn(),
        t('about.stat_districts'),
    ],
], static fn (array $stat): bool => $stat[0] > 0);

page(
    [
        'title'       => page_title(t('about.head')),
        'description' => t('about.description'),
        'schema'      => [
            breadcrumb_schema([
                ['name' => t('property.home'), 'path' => '/'],
                ['name' => t('nav.about'), 'path' => '/about'],
            ]),
        ],
        'header'      => 'solid',
        'image'       => 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg',
    ],
    static function () use ($team, $principles, $stats): void {
        render(__DIR__ . '/partials/page-hero.php', [
            'eyebrow' => t('about.eyebrow'),
            'title'   => t('about.h1'),
            'lede'    => t('about.lede'),
            'image'   => 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg',
        ]);
        ?>

        <!-- Mission -->
        <section class="reveal bg-stone-50 py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1.3fr_1fr] lg:gap-20 lg:px-12">
                <div>
                    <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('about.mission_eyebrow')) ?></p>
                    <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl">
                        <?= e(t('about.mission_title')) ?>
                    </h2>
                    <p class="mt-6 text-base leading-relaxed text-stone-700">
                        <?= e(t('about.mission_p1')) ?>
                    </p>
                    <p class="mt-5 text-base leading-relaxed text-stone-700">
                        <?= e(t('about.mission_p2')) ?>
                    </p>
                    <?php if ((string) site('reg') !== ''): ?>
                        <p class="mt-5 text-base leading-relaxed text-stone-700">
                            <?= e(t('about.mission_p3', ['reg' => site('reg')])) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-2 gap-4 self-start">
                    <?php foreach ($stats as [$figure, $caption]): ?>
                        <div class="rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-stone-200">
                            <p class="font-display text-3xl font-semibold text-stone-900"><?= (int) $figure ?></p>
                            <p class="mt-2 text-xs uppercase tracking-wider text-stone-500"><?= e($caption) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- How we work -->
        <section class="reveal border-y border-stone-200 bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                <div class="max-w-2xl">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('about.how_eyebrow')) ?></p>
                    <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl">
                        <?= e(t('about.how_title')) ?>
                    </h2>
                </div>

                <div class="mt-12 grid gap-7 sm:grid-cols-2">
                    <?php foreach ($principles as $index => $principle): ?>
                        <div class="rounded-2xl bg-sand-50 p-8 ring-1 ring-sand-200">
                            <p class="font-display text-2xl text-brand-700"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></p>
                            <h3 class="mt-4 font-display text-xl font-medium text-stone-900"><?= e($principle['title']) ?></h3>
                            <p class="mt-3 text-sm leading-relaxed text-stone-600"><?= e($principle['copy']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Team -->
        <section class="reveal bg-stone-50 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                <div class="max-w-2xl">
                    <p class="text-[0.7rem] font-semibold uppercase tracking-widest text-brand-700"><?= e(t('about.team_eyebrow')) ?></p>
                    <h2 class="mt-4 font-display text-3xl font-medium leading-tight text-stone-900 sm:text-4xl">
                        <?= e(t('about.team_title')) ?>
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-stone-600">
                        <?= e(t('about.team_lede')) ?>
                    </p>
                </div>

                <ul class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($team as $member): ?>
                        <li class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
                            <div class="aspect-[4/5] overflow-hidden bg-sand-100">
                                <img src="<?= e(image_url($member['image'], 600, 750)) ?>"
                                     alt="<?= e($member['name']) ?>" width="600" height="750" loading="lazy" decoding="async"
                                     class="h-full w-full object-cover">
                            </div>
                            <div class="p-6">
                                <h3 class="font-display text-xl font-medium text-stone-900"><?= e($member['name']) ?></h3>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-brand-700"><?= e($member['role']) ?></p>
                                <p class="mt-3 text-sm leading-relaxed text-stone-600"><?= e($member['bio']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- Offices -->
        <section class="reveal bg-stone-900 py-20 text-stone-300 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                <h2 class="font-display text-3xl font-medium text-white sm:text-4xl"><?= e(t('about.offices_title')) ?></h2>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-stone-400">
                    <?= e(t('about.offices_lede')) ?>
                </p>

                <dl class="mt-12 grid gap-10 sm:grid-cols-3">
                    <?php
                    $offices = [
                        [t('district.limassol'), site('address')[0] . ', ' . site('address')[1], site('address')[2], t('office.head')],
                        [t('district.larnaca'), 'Athinon Avenue 42', '6023 Larnaca', t('office.eastern')],
                        [city_label('London'), '14 Hanover Square', 'London W1S 1HP', t('office.appointment')],
                    ];
                    foreach ($offices as [$city, $line1, $line2, $note]):
                        ?>
                        <div class="border-t border-white/10 pt-6">
                            <dt class="font-display text-2xl text-white"><?= e($city) ?></dt>
                            <dd class="mt-3 text-sm leading-relaxed text-stone-400">
                                <?= e($line1) ?><br><?= e($line2) ?>
                                <span class="mt-3 block text-xs uppercase tracking-wider text-sand-300"><?= e($note) ?></span>
                            </dd>
                        </div>
                    <?php endforeach; ?>
                </dl>

                <a href="<?= e(url('/contact')) ?>"
                   class="mt-12 inline-flex rounded-full bg-brand-600 px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                    <?= e(t('about.cta')) ?>
                </a>
            </div>
        </section>
        <?php
    }
);
