<?php
/** /admin/login.php — the only unauthenticated admin screen. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/login.php';

$next  = input_string($_POST, 'next') ?: input_string($_GET, 'next');
$error = '';

if (!auth_check()) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $error = auth_login(input_string($_POST, '_password', false));
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $error !== '') {
        admin_login_page($error, '', ['next' => $next]);
        exit;
    }
}

header('Location: ' . auth_return_url($next), true, 303);
exit;
