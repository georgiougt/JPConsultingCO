<?php
/**
 * Request throttling.
 *
 * A fixed window counter per key, kept in SQLite. Enough to stop a form being
 * hammered or a password being guessed; it is not a substitute for a WAF on a
 * site under real attack.
 */

declare(strict_types=1);

if (!function_exists('client_ip_hash')) {
    /**
     * A stable, salted hash of the caller's IP.
     *
     * The raw address is never stored — the hash is only ever compared with
     * itself, which is all throttling and abuse tracing need.
     */
    function client_ip_hash(): string
    {
        $salt = setting('ip_salt');

        if ($salt === null) {
            $salt = bin2hex(random_bytes(32));
            setting_put('ip_salt', $salt);
        }

        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');

        return hash('sha256', $salt . $ip);
    }
}

if (!function_exists('throttle_hit')) {
    /**
     * Record one attempt against $key.
     * Returns the number of seconds to wait, or 0 when the caller is under the
     * limit and may proceed.
     */
    function throttle_hit(string $key, int $max, int $windowSeconds): int
    {
        $now = time();

        $stmt = db()->prepare('SELECT hits, window_start FROM rate_limits WHERE key = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();

        // No record, or the window has rolled over: start a fresh one.
        if (!$row || ($now - (int) $row['window_start']) >= $windowSeconds) {
            $insert = db()->prepare(
                'INSERT INTO rate_limits (key, hits, window_start) VALUES (?, 1, ?)
                 ON CONFLICT (key) DO UPDATE SET hits = 1, window_start = excluded.window_start'
            );
            $insert->execute([$key, $now]);

            return 0;
        }

        $hits = (int) $row['hits'] + 1;

        $update = db()->prepare('UPDATE rate_limits SET hits = ? WHERE key = ?');
        $update->execute([$hits, $key]);

        if ($hits > $max) {
            return max(1, $windowSeconds - ($now - (int) $row['window_start']));
        }

        return 0;
    }
}

if (!function_exists('throttle_clear')) {
    /** Forget a key — called after a successful login. */
    function throttle_clear(string $key): void
    {
        $stmt = db()->prepare('DELETE FROM rate_limits WHERE key = ?');
        $stmt->execute([$key]);
    }
}

if (!function_exists('throttle_wait_message')) {
    function throttle_wait_message(int $seconds): string
    {
        $minutes = (int) ceil($seconds / 60);

        return $minutes <= 1
            ? 'Please wait a minute and try again.'
            : "Please wait about {$minutes} minutes and try again.";
    }
}

if (!function_exists('form_opened')) {
    /** Note when a form was rendered, so we can spot instant submissions. */
    function form_opened(string $form): void
    {
        session_start_once();
        $_SESSION['form_opened'][$form] = time();
    }
}

if (!function_exists('form_submitted_too_fast')) {
    /**
     * True when the form came back faster than a person could fill it in.
     * If the timestamp is missing the check is skipped — never block someone
     * whose session simply expired.
     */
    function form_submitted_too_fast(string $form, int $seconds = 3): bool
    {
        session_start_once();
        $opened = $_SESSION['form_opened'][$form] ?? null;

        if ($opened === null) {
            return false;
        }

        return (time() - (int) $opened) < $seconds;
    }
}
