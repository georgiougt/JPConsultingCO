<?php
/**
 * Admin authentication.
 *
 * One administrator. The password is stored only as a password_hash() digest in
 * the settings table — never in a file, never in the repository. Sessions carry
 * the login; every mutating admin form carries a CSRF token.
 */

declare(strict_types=1);

const AUTH_PASSWORD_KEY = 'admin_password_hash';
const AUTH_DEFAULT_PASSWORD = 'changeme-now';

if (!function_exists('session_start_once')) {
    function session_start_once(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
        session_start();
    }
}

if (!function_exists('auth_password_hash')) {
    function auth_password_hash(): string
    {
        $hash = setting(AUTH_PASSWORD_KEY);

        if ($hash === null) {
            // First run: seed the documented default so the panel is reachable.
            $hash = password_hash(AUTH_DEFAULT_PASSWORD, PASSWORD_DEFAULT);
            setting_put(AUTH_PASSWORD_KEY, $hash);
        }

        return $hash;
    }
}

if (!function_exists('auth_password_is_default')) {
    /** Drives the "change this password" warning in the panel. */
    function auth_password_is_default(): bool
    {
        return password_verify(AUTH_DEFAULT_PASSWORD, auth_password_hash());
    }
}

if (!function_exists('auth_attempt')) {
    function auth_attempt(string $password): bool
    {
        // Constant-ish cost even on failure: password_verify always runs.
        if (!password_verify($password, auth_password_hash())) {
            return false;
        }

        session_start_once();
        session_regenerate_id(true);
        $_SESSION['admin']    = true;
        $_SESSION['since']    = time();

        return true;
    }
}

if (!function_exists('auth_set_password')) {
    function auth_set_password(string $password): void
    {
        setting_put(AUTH_PASSWORD_KEY, password_hash($password, PASSWORD_DEFAULT));
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        session_start_once();

        return !empty($_SESSION['admin']);
    }
}

if (!function_exists('auth_logout')) {
    function auth_logout(): void
    {
        session_start_once();
        $_SESSION = [];
        session_destroy();
    }
}

if (!function_exists('auth_require')) {
    /** Guard at the top of every admin screen. */
    function auth_require(): void
    {
        if (auth_check()) {
            return;
        }

        header('Location: ' . url('/admin/login.php') . '?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? ''));
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        session_start_once();

        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    /** Aborts the request when a POST arrives without a matching token. */
    function csrf_verify(): void
    {
        session_start_once();
        $token = (string) ($_POST['_token'] ?? '');

        if ($token === '' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(419);
            exit('Session expired. Go back, reload the page and try again.');
        }
    }
}

if (!function_exists('flash')) {
    /** One-shot message across a redirect. */
    function flash(?string $message = null, string $type = 'success'): ?array
    {
        session_start_once();

        if ($message !== null) {
            $_SESSION['flash'] = ['message' => $message, 'type' => $type];

            return null;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $flash;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
        exit;
    }
}
