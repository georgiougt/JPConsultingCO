<?php
/** /admin/logout.php — POST only, so a stray link cannot log anyone out. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    auth_logout();
}

redirect('/admin/login.php');
