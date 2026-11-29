<?php /** @var array<int, array{label: string, href: string}> $navLinks */ ?>

<!-- Closing CTA -->
<section id="talk" class="bg-sea-700 px-5 py-16 sm:px-8 lg:py-20">
    <div class="mx-auto flex max-w-6xl flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <h2 class="font-display text-3xl font-medium leading-tight text-white sm:text-4xl">
                Still not sure where to look?
            </h2>
            <p class="mt-4 text-base leading-relaxed text-sea-100">
                Tell us how you want your week to go — the school run, the commute, how far you'll
                walk for a coffee — and we'll tell you which three areas fit and which to rule out.
            </p>
        </div>

        <form action="/enquiry" method="post" class="flex w-full max-w-md flex-col gap-3 sm:flex-row">
            <label class="flex-1">
                <span class="sr-only">Email address</span>
                <input type="email" name="email" required autocomplete="email"
                       placeholder="you@example.com"
                       class="w-full rounded-full border border-white/25 bg-white/10 px-5 py-3.5 text-sm text-white placeholder:text-sea-100/70 outline-none transition-colors duration-200 focus:border-white focus:bg-white/15">
            </label>
            <button type="submit"
                    class="whitespace-nowrap rounded-full bg-white px-6 py-3.5 text-sm font-semibold text-sea-700 transition-colors duration-200 hover:bg-paper-100">
                Start the conversation
            </button>
        </form>
    </div>
</section>

<footer class="border-t border-paper-200 bg-paper-50 px-5 py-12 sm:px-8">
    <div class="mx-auto max-w-6xl">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <p class="flex items-baseline gap-2">
                    <span class="font-display text-xl font-semibold tracking-tight text-ink-900">JP</span>
                    <span class="text-[0.65rem] font-medium uppercase tracking-[0.2em] text-ink-500">Consulting Co</span>
                </p>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-ink-700">
                    Licensed estate agents, Reg. No. 1284/E. Offices in Limassol, Larnaca and London.
                </p>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-900">Explore</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <?php foreach ($navLinks as $link): ?>
                        <li>
                            <a href="<?= e($link['href']) ?>" class="text-ink-700 transition-colors duration-200 hover:text-sea-700">
                                <?= e($link['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-900">Areas</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="/areas/limassol-marina" class="text-ink-700 transition-colors duration-200 hover:text-sea-700">Limassol Marina</a></li>
                    <li><a href="/areas/kato-paphos" class="text-ink-700 transition-colors duration-200 hover:text-sea-700">Kato Paphos</a></li>
                    <li><a href="/areas/oroklini" class="text-ink-700 transition-colors duration-200 hover:text-sea-700">Oroklini</a></li>
                    <li><a href="/areas/protaras" class="text-ink-700 transition-colors duration-200 hover:text-sea-700">Protaras</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-ink-900">Talk to us</h2>
                <address class="mt-4 space-y-2.5 text-sm not-italic text-ink-700">
                    <p>28 Oktovriou Avenue 249<br>Olympic Residence, 3035 Limassol</p>
                    <p><a href="tel:+35725000000" class="transition-colors duration-200 hover:text-sea-700">+357 25 000 000</a></p>
                    <p><a href="mailto:hello@jpconsulting.co" class="transition-colors duration-200 hover:text-sea-700">hello@jpconsulting.co</a></p>
                </address>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-paper-200 pt-6 text-xs text-ink-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= date('Y') ?> JP Consulting Co Ltd. All rights reserved.</p>
            <ul class="flex gap-6">
                <li><a href="/privacy" class="transition-colors hover:text-sea-700">Privacy</a></li>
                <li><a href="/terms" class="transition-colors hover:text-sea-700">Terms</a></li>
                <li><a href="/cookies" class="transition-colors hover:text-sea-700">Cookies</a></li>
            </ul>
        </div>
    </div>
</footer>

<script src="assets/app.js" defer></script>
</body>
</html>
