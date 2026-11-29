<?php
/**
 * Three-step shortlist wizard, as a two-tile bento: the green rail on the left
 * carries the progress, the ivory tile on the right carries the questions.
 * Steps are plain radio groups, so the form still works with JavaScript off.
 *
 * @var array<int, array> $wizard
 */
?>
<section id="wizard" class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
    <div class="grid gap-3 lg:grid-cols-12">

        <!-- Progress rail -->
        <div class="tile flex flex-col justify-between bg-forest-500 p-7 text-white sm:p-8 lg:col-span-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-white/75">Shortlist builder</p>
                <h2 class="mt-4 font-display text-3xl font-semibold leading-tight">
                    Three questions.<br>One tailored shortlist.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/85">
                    An advisor sends matched properties, full cost breakdowns and the residency
                    route for your nationality — within one business day.
                </p>
            </div>

            <ol id="wizard-progress" class="mt-8 space-y-3">
                <?php foreach ($wizard as $index => $stepData): ?>
                    <li data-step-marker="<?= (int) $stepData['step'] ?>"
                        class="flex items-center gap-3 rounded-2xl bg-white/10 px-4 py-3 <?= $index === 0 ? 'is-active' : '' ?>">
                        <span class="marker-dot flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white/40 text-sm font-semibold text-white transition-colors duration-300">
                            <?= (int) $stepData['step'] ?>
                        </span>
                        <span class="marker-text text-sm font-medium text-white/80 transition-colors duration-300">
                            <?= e($stepData['label']) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>

        <!-- Questions -->
        <div class="tile bg-ivory-100 p-6 sm:p-8 lg:col-span-8">
            <form id="wizard-form" action="/shortlist" method="post">

                <?php foreach ($wizard as $index => $stepData): ?>
                    <fieldset data-step-panel="<?= (int) $stepData['step'] ?>"
                              class="<?= $index === 0 ? 'is-active' : '' ?>">
                        <legend class="sr-only">Step <?= (int) $stepData['step'] ?>: <?= e($stepData['label']) ?></legend>

                        <p class="text-xs font-semibold uppercase tracking-wider text-forest-600">
                            Step <?= (int) $stepData['step'] ?> of <?= count($wizard) ?>
                        </p>
                        <h3 class="mt-2 font-display text-2xl font-semibold text-ink-900">
                            <?= e($stepData['question']) ?>
                        </h3>
                        <p class="mt-2 text-sm text-ink-700"><?= e($stepData['hint']) ?></p>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <?php foreach ($stepData['options'] as $option): ?>
                                <label class="relative block cursor-pointer">
                                    <input type="radio"
                                           name="<?= e($stepData['name']) ?>"
                                           value="<?= e($option['value']) ?>"
                                           data-answer="<?= e($stepData['name']) ?>"
                                           data-answer-title="<?= e($option['title']) ?>"
                                           class="peer sr-only">

                                    <span class="flex h-full flex-col rounded-2xl bg-white p-4 ring-1 ring-inset ring-ivory-200 transition-all duration-200 hover:ring-ivory-300 peer-checked:bg-forest-100 peer-checked:ring-2 peer-checked:ring-forest-500 peer-focus-visible:ring-2 peer-focus-visible:ring-tang-500">
                                        <span class="flex items-center justify-between gap-3">
                                            <span class="font-semibold text-ink-900"><?= e($option['title']) ?></span>
                                            <span data-radio-ring
                                                  class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-ivory-300 transition-colors duration-200">
                                                <span data-radio-dot class="h-2 w-2 rounded-full bg-transparent transition-colors duration-200"></span>
                                            </span>
                                        </span>
                                        <span class="mt-1.5 text-sm leading-relaxed text-ink-700"><?= e($option['note']) ?></span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                <?php endforeach; ?>

                <!-- Result panel -->
                <div data-step-panel="4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-forest-600">Ready</p>
                    <h3 class="mt-2 font-display text-2xl font-semibold text-ink-900">Your brief is ready to send</h3>

                    <dl id="wizard-summary" class="mt-6 grid gap-3 sm:grid-cols-3">
                        <?php foreach ($wizard as $stepData): ?>
                            <div class="rounded-2xl bg-white p-4 ring-1 ring-inset ring-ivory-200">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-ink-500"><?= e($stepData['label']) ?></dt>
                                <dd data-summary="<?= e($stepData['name']) ?>" class="mt-1.5 font-semibold text-ink-900">—</dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-ink-900">Email</span>
                            <input type="email" name="email" required autocomplete="email" placeholder="jane@example.com"
                                   class="w-full rounded-2xl border border-ivory-200 bg-white px-4 py-3 text-sm outline-none transition-colors duration-200 focus:border-forest-500">
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-ink-900">Phone (optional)</span>
                            <input type="tel" name="phone" autocomplete="tel" placeholder="+44 7700 900000"
                                   class="w-full rounded-2xl border border-ivory-200 bg-white px-4 py-3 text-sm outline-none transition-colors duration-200 focus:border-forest-500">
                        </label>
                    </div>
                </div>

                <!-- Controls -->
                <div class="mt-7 flex items-center justify-between gap-4 border-t border-ivory-200 pt-6">
                    <button type="button" id="wizard-back"
                            class="rounded-full px-5 py-3 text-sm font-semibold text-ink-500 transition-colors duration-200 hover:text-ink-900 disabled:cursor-not-allowed disabled:opacity-40"
                            disabled>
                        Back
                    </button>

                    <p id="wizard-hint" class="hidden text-sm font-medium text-forest-600">Pick an option to continue</p>

                    <button type="button" id="wizard-next"
                            class="rounded-full bg-ink-900 px-7 py-3 text-sm font-semibold text-white transition-colors duration-200 hover:bg-forest-600">
                        Continue
                    </button>

                    <button type="submit" id="wizard-submit"
                            class="hidden rounded-full bg-tang-500 px-7 py-3 text-sm font-semibold text-ink-900 transition-colors duration-200 hover:bg-tang-400">
                        Send my brief
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
