<?php
/** /admin/login.php — the only unauthenticated admin screen. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

if (auth_check()) {
    redirect('/admin/');
}

$error = '';
$next  = (string) ($_GET['next'] ?? '');

$throttleKey = 'login:' . client_ip_hash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    // A small delay blunts fast guessing; the throttle stops sustained guessing.
    usleep(300000);

    $wait = throttle_hit($throttleKey, 8, 900);

    if ($wait > 0) {
        $error = 'Too many failed attempts. ' . throttle_wait_message($wait);
    } elseif (auth_attempt((string) ($_POST['password'] ?? ''))) {
        throttle_clear($throttleKey);

        $target = (string) ($_POST['next'] ?? '');

        // Only ever redirect back into this site, never to an absolute URL.
        redirect($target !== '' && str_starts_with($target, '/') && !str_starts_with($target, '//')
            ? $target
            : '/admin/');
    } else {
        $error = 'That password was not recognised.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Staff login — <?= e(site('name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/tailwind.css')) ?>">
</head>
<body class="flex h-full items-center justify-center bg-stone-900 px-5 py-12 font-sans">
    <div class="w-full max-w-sm">
        <div class="text-center">
            <p class="font-display text-3xl font-semibold text-white">JP <span class="text-sand-300">Consulting Co</span></p>
            <p class="mt-2 text-xs uppercase tracking-[0.25em] text-stone-500">Staff area</p>
        </div>

        <form method="post" class="mt-10 rounded-2xl bg-white p-8 shadow-2xl">
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <h1 class="font-display text-2xl font-medium text-stone-900">Log in</h1>
            <p class="mt-2 text-sm text-stone-600">Enter the administrator password to manage the register.</p>

            <?php if ($error !== ''): ?>
                <p role="alert" class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    <?= e($error) ?>
                </p>
            <?php endif; ?>

            <label class="mt-6 block">
                <span class="block text-[0.7rem] font-semibold uppercase tracking-widest text-stone-500">Password</span>
                <input type="password" name="password" required autofocus autocomplete="current-password"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition-colors focus:border-brand-600">
            </label>

            <button type="submit"
                    class="mt-6 w-full rounded-full bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-stone-500">
            <a href="<?= e(url('/')) ?>" class="transition-colors hover:text-sand-300">&larr; Back to the website</a>
        </p>
    </div>
</body>
</html>
