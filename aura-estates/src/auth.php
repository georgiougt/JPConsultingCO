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
// 'first' while the generated password is in use, 'own' once it was changed.
const AUTH_STATE_KEY = 'admin_password_state';
// Set at the first login with the generated password.
const AUTH_USED_KEY = 'admin_password_used';
// Published in the README, so it opens nothing but a local dev server.
const AUTH_DEFAULT_PASSWORD = 'changeme-now';
const AUTH_IDLE_SECONDS = 8 * 3600;
// bcrypt ignores anything after this many bytes.
const AUTH_PASSWORD_MAX_BYTES = 72;

if (!function_exists('session_start_once')) {
    function session_start_once(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => request_is_https(),
        ]);

        // A visitor writing a careful enquiry, or an editor writing an article,
        // takes longer than PHP's default 24 minutes. A folder of our own keeps
        // other sites on the same server from clearing it out sooner.
        ini_set('session.gc_maxlifetime', (string) (8 * 3600));
        $folder = dirname((string) site('db')) . '/sessions';
        if (is_dir($folder) || @mkdir($folder, 0700, true) || is_dir($folder)) {
            if (is_writable($folder)) {
                session_save_path($folder);
                ini_set('session.gc_probability', '1');
                ini_set('session.gc_divisor', '100');
            }
        }

        session_start();
    }
}

if (!function_exists('auth_first_password_file')) {
    /** Where the generated first password is left for the owner to read. */
    function auth_first_password_file(): string
    {
        return dirname((string) site('db')) . '/first-admin-password.txt';
    }
}

if (!function_exists('auth_password_ready')) {
    /**
     * Whether the stored password is one somebody can know and nobody can
     * guess. A password the owner chose always is.
     */
    function auth_password_ready(): bool
    {
        $hash = setting(AUTH_PASSWORD_KEY);
        if ($hash === null) {
            return false;
        }

        $state = setting(AUTH_STATE_KEY);
        if ($state === null && !password_verify(AUTH_DEFAULT_PASSWORD, $hash)) {
            // A database from before the state was recorded, already changed.
            setting_put(AUTH_STATE_KEY, $state = 'own');
        }

        // The database may have been copied here without its text file; a
        // password that has been used is known to someone all the same.
        return $state === 'own'
            || ($state === 'first' && (is_file(auth_first_password_file()) || setting(AUTH_USED_KEY) !== null));
    }
}

if (!function_exists('auth_password_hash')) {
    /**
     * The stored hash. On first use there is none, or only the published
     * default: a random password takes its place, written to a text file that
     * the web server refuses to serve.
     */
    function auth_password_hash(): string
    {
        if (!auth_password_ready()) {
            // One at a time, or two first visitors would leave the file and
            // the database holding different passwords.
            db_transaction(static function (): void {
                if (auth_password_ready()) {
                    return;
                }

                $password = implode('-', str_split(bin2hex(random_bytes(10)), 5));
                $file     = auth_first_password_file();
                $mask     = umask(0077);
                $written  = file_put_contents($file, "First password for the staff area (/admin/):\n\n    {$password}\n\n"
                    . "Log in, then choose your own under Settings. This file is deleted when you do.\n");
                umask($mask);
                if ($written === false) {
                    throw new RuntimeException('Cannot write the first admin password to ' . $file);
                }

                setting_put(AUTH_PASSWORD_KEY, password_hash($password, PASSWORD_DEFAULT));
                setting_put(AUTH_STATE_KEY, 'first');
            });
        }

        return (string) setting(AUTH_PASSWORD_KEY);
    }
}

if (!function_exists('auth_password_is_first')) {
    /** Drives the "choose your own password" warning in the panel. */
    function auth_password_is_first(): bool
    {
        auth_password_hash();

        return setting(AUTH_STATE_KEY) === 'first';
    }
}

if (!function_exists('auth_default_allowed')) {
    /** PHP's own dev server, reached from the same machine. */
    function auth_default_allowed(): bool
    {
        return PHP_SAPI === 'cli-server'
            && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
            && auth_password_is_first();
    }
}

if (!function_exists('auth_password_version')) {
    /** Changes with the password, which ends every session opened before. */
    function auth_password_version(): string
    {
        return substr(hash('sha256', auth_password_hash()), 0, 16);
    }
}

if (!function_exists('auth_attempt')) {
    function auth_attempt(string $password): bool
    {
        // Constant-ish cost even on failure: password_verify always runs.
        $hash = auth_password_hash();
        if (password_verify($password, $hash)) {
            if (setting(AUTH_USED_KEY) === null) {
                setting_put(AUTH_USED_KEY, now());
            }
            if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                setting_put(AUTH_PASSWORD_KEY, password_hash($password, PASSWORD_DEFAULT));
            }
        } elseif (!hash_equals(AUTH_DEFAULT_PASSWORD, $password) || !auth_default_allowed()) {
            return false;
        }

        auth_session_begin();

        return true;
    }
}

if (!function_exists('auth_session_begin')) {
    function auth_session_begin(): void
    {
        session_start_once();
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['pw']    = auth_password_version();
        $_SESSION['seen']  = time();
    }
}

if (!function_exists('auth_login')) {
    /** One attempt from the login form. Returns what went wrong, '' if nothing. */
    function auth_login(string $password): string
    {
        if (!csrf_valid()) {
            return 'This page had been open too long. Please enter the password again.';
        }

        // A small delay blunts fast guessing; the throttle stops sustained guessing.
        usleep(300000);
        $key  = 'login:' . client_ip_hash();
        $wait = throttle_hit($key, 8, 900);

        if ($wait > 0) {
            return 'Too many failed attempts. ' . throttle_wait_message($wait);
        }
        if (!auth_attempt($password)) {
            return 'That password was not recognised.';
        }
        throttle_clear($key);

        return '';
    }
}

if (!function_exists('auth_set_password')) {
    /** Change the password. Everyone is logged out but the person doing it. */
    function auth_set_password(string $password): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        db_transaction(static function () use ($hash): void {
            setting_put(AUTH_PASSWORD_KEY, $hash);
            setting_put(AUTH_STATE_KEY, 'own');
        });

        $file = auth_first_password_file();
        if (is_file($file) && !@unlink($file)) {
            error_log('Delete ' . $file . ' by hand: it holds the old first password.');
        }

        auth_session_begin();
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        session_start_once();
        if (empty($_SESSION['admin'])) {
            return false;
        }

        if (time() - (int) ($_SESSION['seen'] ?? 0) > AUTH_IDLE_SECONDS
            || !hash_equals(auth_password_version(), (string) ($_SESSION['pw'] ?? ''))) {
            unset($_SESSION['admin'], $_SESSION['pw'], $_SESSION['seen'], $_SESSION['csrf']);
            session_regenerate_id(true);

            return false;
        }

        $_SESSION['seen'] = time();

        return true;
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

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $_POST) {
            // Logged out while writing: ask for the password here and carry the
            // work along. It comes back on the form, unsaved, because without
            // a token of its own it is not yet a request to save anything.
            require_once __DIR__ . '/../admin/partials/login.php';

            $password = input_string($_POST, '_password', false);
            $error    = $password !== '' ? auth_login($password) : '';
            // Never the fields of the change-password form: no password in the page.
            unset($_POST['_password'], $_POST['_token'], $_POST['current'], $_POST['password'], $_POST['confirm']);
            if ($password !== '' && $error === '') {
                return;
            }

            http_response_code(403);
            admin_login_page($error, 'You have been logged out. Log in to carry on: what you typed is kept.', $_POST);
            exit;
        }

        header('Location: ' . url('/admin/login.php') . '?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? ''));
        exit;
    }
}

if (!function_exists('auth_return_url')) {
    /**
     * Where to go after logging in: an address inside the staff area, or its
     * front page. Browsers read "/\host" and "/<tab>/host" as another site, so
     * this lists what is allowed rather than what is not.
     */
    function auth_return_url(string $next): string
    {
        $base = base_url();
        $path = $base !== '' && str_starts_with($next, $base . '/') ? substr($next, strlen($base)) : $next;

        return preg_match('#^/admin(/[A-Za-z0-9._-]*)?(\?[^\\\\\x00-\x20\x7f]*)?$#D', $path)
            ? $base . $path
            : $base . '/admin/';
    }
}

if (!function_exists('input_string')) {
    /** One text field of a request; an array or a missing field reads as ''. */
    function input_string(array $source, string $key, bool $trim = true): string
    {
        $value = $source[$key] ?? '';
        $value = is_scalar($value) ? mb_scrub((string) $value, 'UTF-8') : '';

        return $trim ? trim($value) : $value;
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

if (!function_exists('csrf_valid')) {
    /** Whether this POST carries the token its session was given. */
    function csrf_valid(): bool
    {
        session_start_once();
        $token = $_POST['_token'] ?? '';

        return is_string($token) && $token !== ''
            && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    }
}

if (!function_exists('csrf_verify')) {
    /** Hard stop. The admin forms use admin_post_problem(), which explains itself. */
    function csrf_verify(): void
    {
        if (!csrf_valid()) {
            http_response_code(403);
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
