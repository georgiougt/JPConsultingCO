<?php
/** /admin/settings — the administrator password. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $current = (string) ($_POST['current'] ?? '');
    $next    = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    if (!password_verify($current, auth_password_hash())) {
        $errors['current'] = 'That is not the current password.';
    }
    if (mb_strlen($next) < 10) {
        $errors['password'] = 'Use at least 10 characters.';
    }
    if ($next !== $confirm) {
        $errors['confirm'] = 'The two passwords do not match.';
    }
    if ($next === AUTH_DEFAULT_PASSWORD) {
        $errors['password'] = 'Choose something other than the default.';
    }

    if (!$errors) {
        auth_set_password($next);
        flash('Password changed. Use the new one next time you log in.');
        redirect('/admin/settings');
    }
}

admin_page(
    [
        'title'   => 'Settings',
        'heading' => 'Settings',
        'lede'    => 'Access to the panel.',
    ],
    static function () use ($errors): void {
        $err = static fn (string $key): string => isset($errors[$key])
            ? '<p class="mt-1.5 text-xs font-medium text-red-700">' . e($errors[$key]) . '</p>'
            : '';
        $ring = static fn (string $key): string => isset($errors[$key]) ? 'border-red-400' : '';
        ?>
        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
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

            <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                <h2 class="font-display text-lg font-medium text-stone-900">Before the site goes live</h2>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-stone-600">
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Change the password above from the seeded default.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Replace the brand details in <code class="rounded bg-stone-100 px-1 py-0.5 text-xs">src/config.php</code> —
                        phone, email, address and registration number are all placeholders.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Replace the seeded properties and articles with the real register.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Serve the site over HTTPS — the session cookie only sets its secure flag then.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Uncomment the canonical host rules at the top of
                        <code class="rounded bg-stone-100 px-1 py-0.5 text-xs">.htaccess</code> and set the real
                        domain, so HTTPS and a single www / non-www host are enforced.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Set <code class="rounded bg-stone-100 px-1 py-0.5 text-xs">notify_email</code> and
                        <code class="rounded bg-stone-100 px-1 py-0.5 text-xs">mail_from</code> in
                        <code class="rounded bg-stone-100 px-1 py-0.5 text-xs">src/config.php</code>, then add
                        SPF, DKIM and DMARC records for the domain — without them enquiry
                        notifications will be filtered as spam.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Send a test enquiry through the contact form and confirm it arrives in the office inbox.
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                        Confirm the residency figures on the home page with the client's advocate.
                    </li>
                </ul>
            </section>
        </div>
        <?php
    }
);
