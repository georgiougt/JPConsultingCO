<?php
/**
 * The login screen: /admin/login.php, and any admin form submitted after its
 * session ended (see auth_require()).
 */

declare(strict_types=1);

if (!function_exists('hidden_fields')) {
    /** Hidden inputs that post $values again exactly as they came, nested or not. */
    function hidden_fields(array $values, string $within = ''): string
    {
        $html = '';
        foreach ($values as $key => $value) {
            $name  = $within === '' ? (string) $key : $within . '[' . $key . ']';
            $html .= is_array($value)
                ? hidden_fields($value, $name)
                : '<input type="hidden" name="' . e($name) . '" value="' . e((string) $value) . '">';
        }

        return $html;
    }
}

if (!function_exists('admin_login_page')) {
    /** $carry: fields to post along with the password. */
    function admin_login_page(string $error, string $notice = '', array $carry = []): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        $first = auth_password_is_first();
        ?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Staff login — <?= e(site('name')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('assets/tailwind.css')) ?>">
</head>
<body class="flex h-full items-center justify-center bg-stone-900 px-5 py-12 font-sans">
    <main class="w-full max-w-sm">
        <div class="text-center">
            <p class="font-display text-3xl font-semibold text-white">JP <span class="text-sand-300">Consulting Co</span></p>
            <p class="mt-2 text-xs uppercase tracking-[0.25em] text-stone-400">Staff area</p>
        </div>

        <form method="post" class="mt-10 rounded-2xl bg-white p-8 shadow-2xl">
            <?= csrf_field() ?>
            <?= hidden_fields($carry) ?>

            <h1 class="font-display text-2xl font-medium text-stone-900">Log in</h1>
            <p class="mt-2 text-sm text-stone-600">
                <?= e($notice !== '' ? $notice : 'Enter the administrator password to manage the register.') ?>
            </p>

            <?php if ($error !== ''): ?>
                <p role="alert" class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    <?= e($error) ?>
                </p>
            <?php endif; ?>

            <label class="mt-6 block">
                <span class="block text-[0.7rem] font-semibold uppercase tracking-widest text-stone-600">Password</span>
                <input type="password" name="_password" required autofocus autocomplete="current-password"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-4 py-3 text-sm outline-none transition-colors focus:border-brand-600">
            </label>

            <button type="submit"
                    class="mt-6 w-full rounded-full bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
                Log in
            </button>

            <?php if ($first): ?>
                <p class="mt-5 text-xs leading-relaxed text-stone-600">
                    First time here? The first password is in the file
                    <strong class="font-semibold"><?= e(basename(auth_first_password_file())) ?></strong>
                    in the website's storage folder on the server.
                </p>
            <?php endif; ?>
        </form>

        <p class="mt-6 text-center text-xs text-stone-400">
            <a href="<?= e(url('/')) ?>" class="transition-colors hover:text-sand-300">&larr; Back to the website</a>
        </p>
    </main>
</body>
</html>
        <?php
    }
}
