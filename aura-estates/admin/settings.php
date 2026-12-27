<?php
/** /admin/settings — the administrator password, and what is left to do before launch. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';
require __DIR__ . '/partials/golive.php';

auth_require();

$errors  = [];
$problem = admin_post_problem(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $problem === '') {
    // Passwords are taken exactly as typed, spaces included.
    $current = is_string($_POST['current'] ?? null) ? $_POST['current'] : '';
    $next    = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';

    // The same limit as the login, so this form is no way around it.
    $throttle = 'password:' . client_ip_hash();
    $wait     = throttle_hit($throttle, 8, 900);
    if ($wait > 0) {
        $errors['current'] = 'Too many attempts. ' . throttle_wait_message($wait);
    } elseif (!password_verify($current, auth_password_hash())
        && !(hash_equals(AUTH_DEFAULT_PASSWORD, $current) && auth_default_allowed())) {
        $errors['current'] = 'That is not the current password.';
    }
    if (mb_strlen($next) < 10) {
        $errors['password'] = 'Use at least 10 characters.';
    } elseif (strlen($next) > AUTH_PASSWORD_MAX_BYTES) {
        $errors['password'] = 'That is too long: at most 72 characters, or 36 in Greek or Russian.';
    } elseif (preg_match('/[\x00-\x1F\x7F]/', $next)) {
        $errors['password'] = 'Use characters that can be typed.';
    } elseif (count(array_unique(mb_str_split(mb_strtolower($next)))) < 5
        || strcasecmp(trim($next), AUTH_DEFAULT_PASSWORD) === 0) {
        $errors['password'] = 'That one is too easy to guess.';
    }
    if ($next !== $confirm) {
        $errors['confirm'] = 'The two passwords do not match.';
    }

    if (!$errors) {
        auth_set_password($next);
        throttle_clear($throttle);
        flash('Password changed. Anyone else who was logged in has been logged out.');
        redirect('/admin/settings');
    }
}

admin_page(
    [
        'title'   => 'Settings',
        'heading' => 'Settings',
        'lede'    => 'Access to the panel, and what is left to do before the site goes live.',
    ],
    static function () use ($errors, $problem): void {
        $err = static fn (string $key): string => isset($errors[$key])
            ? '<p class="mt-1.5 text-xs font-medium text-red-700">' . e($errors[$key]) . '</p>'
            : '';
        $ring = static fn (string $key): string => isset($errors[$key]) ? 'border-red-400' : '';
        admin_problem_box($problem);
        ?>
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <section class="min-w-0 rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                <h2 class="font-display text-lg font-medium text-stone-900">Change the administrator password</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    One password protects the whole panel. It is stored only as a hash — nobody, including us,
                    can read it back.
                </p>

                <form method="post" class="mt-6">
                    <?= csrf_field() ?>

                    <label class="block">
                        <span class="adm-label">Current password</span>
                        <input type="password" name="current" required autocomplete="current-password"
                               class="adm-input <?= $ring('current') ?>">
                        <?= $err('current') ?>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">New password</span>
                        <input type="password" name="password" required autocomplete="new-password"
                               class="adm-input <?= $ring('password') ?>">
                        <?= $err('password') ?>
                        <span class="mt-1.5 block text-xs text-stone-500">At least 10 characters.</span>
                    </label>

                    <label class="mt-5 block">
                        <span class="adm-label">Confirm new password</span>
                        <input type="password" name="confirm" required autocomplete="new-password"
                               class="adm-input <?= $ring('confirm') ?>">
                        <?= $err('confirm') ?>
                    </label>

                    <button type="submit" class="mt-6 rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                        Change password
                    </button>
                </form>
            </section>

            <section class="min-w-0 rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                <?php $checks = golive_checks(); $open = count(array_filter($checks, static fn (array $c): bool => !$c['ok'] && $c['must'])); ?>
                <h2 class="font-display text-lg font-medium text-stone-900">Before the site goes live</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    Checked just now:
                    <?= $open === 0 ? 'nothing left to do here.' : $open . ($open === 1 ? ' thing' : ' things') . ' to do.' ?>
                </p>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-stone-700">
                    <?php foreach ($checks as $check): ?>
                        <?php
                        [$word, $tone] = match (true) {
                            $check['ok']   => ['Done', 'bg-emerald-50 text-emerald-800 ring-emerald-200'],
                            $check['must'] => ['To do', 'bg-red-50 text-red-800 ring-red-200'],
                            default        => ['Optional', 'bg-stone-100 text-stone-700 ring-stone-200'],
                        };
                        ?>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 w-20 shrink-0 rounded-full px-2 py-0.5 text-center text-[0.65rem] font-semibold uppercase tracking-wider ring-1 <?= $tone ?>"><?= e($word) ?></span>
                            <span class="min-w-0 break-words"><?= e($check['text']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <h3 class="mt-8 text-sm font-semibold text-stone-900">Only a person can check these</h3>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-relaxed text-stone-700">
                    <li>Uncomment the canonical host rules in .htaccess with the real domain, so there is one address and it is HTTPS.</li>
                    <li>Add SPF, DKIM and DMARC records for the domain, then send a test enquiry and see it arrive in the office inbox, not in spam.</li>
                    <li>Read the sample articles, area guides, team and office details, and replace or remove them.</li>
                    <li>Have an advocate approve the tax, residency and privacy texts.</li>
                </ul>
            </section>
        </div>
        <?php
    }
);
