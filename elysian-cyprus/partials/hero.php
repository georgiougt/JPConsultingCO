<?php
/**
 * Bento hero. The search is the point of the page, so it sits inside the first
 * tile directly under the headline — visible without scrolling. The lead panel,
 * image and stat tiles follow on the row beneath.
 *
 * @var array<int, array{value: string, label: string}> $stats
 * @var array $search
 */
$heroImage = 'https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg';

/** Tile fills, cycled across the stat strip. */
$statFills = [
    'bg-tang-500 text-ink-900',
    'bg-ivory-100 text-ink-900',
    'bg-forest-500 text-white',
    'bg-white text-ink-900 ring-1 ring-inset ring-ivory-200',
];
?>
<section id="top" class="mx-auto max-w-7xl px-4 pb-6 pt-6 sm:px-6">

    <div class="grid gap-3 lg:grid-cols-12">

        <!-- Headline + search: the first tile, full width -->
        <div class="tile bg-ivory-100 p-6 sm:p-9 lg:col-span-12">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-forest-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>
                        For EU &amp; non-EU buyers
                    </p>

                    <h1 class="mt-5 font-display text-4xl font-semibold leading-[1.08] tracking-tight text-ink-900 sm:text-5xl lg:text-[3.3rem]">
                        Own in Cyprus.
                        <span class="text-forest-600">Relocate, let, or both.</span>
                    </h1>
                </div>

                <p class="max-w-md text-sm leading-relaxed text-ink-700 lg:pb-2">
                    District shortlists, due diligence, the Council purchase permit, tax structuring
                    and the residency application — under a single fixed fee.
                </p>
            </div>

            <!-- Search -->
            <div class="mt-7">
                <div class="mb-2.5 flex flex-wrap items-baseline justify-between gap-2 px-1">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-forest-600">Search the register</h2>
                    <p class="text-xs text-ink-500">1,240 homes &middot; updated daily</p>
                </div>

                <?php render(__DIR__ . '/search.php', ['search' => $search]); ?>
            </div>

            <p class="mt-5 flex flex-wrap items-center gap-x-2 gap-y-1 px-1 text-sm text-ink-700">
                Not sure where to look?
                <a href="#wizard" class="inline-flex items-center gap-1.5 font-semibold text-forest-600 transition-colors duration-200 hover:text-forest-700">
                    Answer three questions and we'll shortlist for you
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </p>
        </div>

        <!-- Image -->
        <div class="tile tile-hover group min-h-[15rem] lg:col-span-4">
            <img src="<?= e(pexels($heroImage, 900, 800)) ?>"
                 alt="Living room of a modern apartment, furnished and ready to let"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                 loading="lazy">
            <span class="absolute bottom-4 left-4 rounded-full bg-white/95 px-4 py-1.5 text-xs font-semibold text-ink-900 backdrop-blur">
                Limassol · ready to move
            </span>
        </div>

        <!-- Headline stat -->
        <div class="tile flex min-h-[15rem] flex-col justify-between bg-forest-500 p-7 text-white lg:col-span-3">
            <p class="text-xs font-semibold uppercase tracking-wider text-white/75">Purchase permit</p>

            <div>
                <p class="font-display text-5xl font-semibold leading-none">100%</p>
                <p class="mt-2 text-sm leading-snug text-white/85">
                    Council approvals obtained for non-EU clients since 2019.
                </p>
            </div>

            <ul class="mt-6 space-y-1.5 text-sm text-white/85">
                <?php foreach (['Independent legal counsel', 'Fixed advisory fee'] as $point): ?>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-tang-500" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <?= e($point) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Lead capture -->
        <div class="tile bg-white p-6 ring-1 ring-inset ring-ivory-200 sm:p-7 lg:col-span-5">
            <h2 class="font-display text-xl font-semibold text-ink-900">Request the 2026 investor pack</h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-700">
                District-by-district yields, purchase costs, tax treatment and the residency
                checklist — sent as a PDF.
            </p>

            <form action="/leads" method="post" class="mt-5 space-y-3">
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-ink-900">Full name</span>
                        <input type="text" name="name" required autocomplete="name" placeholder="Jane Doe"
                               class="w-full rounded-2xl border border-ivory-200 bg-ivory-50 px-4 py-3 text-sm outline-none transition-colors duration-200 focus:border-forest-500 focus:bg-white">
                    </label>

                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-ink-900">Email</span>
                        <input type="email" name="email" required autocomplete="email" placeholder="jane@example.com"
                               class="w-full rounded-2xl border border-ivory-200 bg-ivory-50 px-4 py-3 text-sm outline-none transition-colors duration-200 focus:border-forest-500 focus:bg-white">
                    </label>
                </div>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-ink-900">Country of residence</span>
                    <select name="country"
                            class="w-full cursor-pointer rounded-2xl border border-ivory-200 bg-ivory-50 px-4 py-3 text-sm outline-none transition-colors duration-200 focus:border-forest-500 focus:bg-white">
                        <?php foreach (['United Kingdom', 'Germany', 'Israel', 'United Arab Emirates', 'India', 'Poland', 'Other'] as $country): ?>
                            <option value="<?= e(strtolower($country)) ?>"><?= e($country) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <button type="submit"
                        class="w-full rounded-2xl bg-ink-900 px-6 py-3.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-forest-600">
                    Send me the investor pack
                </button>

                <p class="text-center text-[0.7rem] leading-relaxed text-ink-500">
                    GDPR compliant. No third-party sharing, unsubscribe in one click.
                </p>
            </form>
        </div>
    </div>

    <!-- Stat strip -->
    <dl class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($stats as $index => $stat): ?>
            <div class="tile tile-hover flex flex-col p-6 <?= e($statFills[$index % count($statFills)]) ?>">
                <dd class="font-display text-3xl font-semibold"><?= e($stat['value']) ?></dd>
                <dt class="mt-1.5 text-xs font-medium uppercase tracking-wider opacity-70"><?= e($stat['label']) ?></dt>
            </div>
        <?php endforeach; ?>
    </dl>
</section>
