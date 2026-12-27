<?php
/**
 * Request throttling.
 *
 * A fixed window counter per key, kept in SQLite. Enough to stop a form being
 * hammered or a password being guessed; it is not a substitute for a WAF on a
 * site under real attack.
 */

declare(strict_types=1);

if (!function_exists('ip_in_range')) {
    /** Whether $ip is $range, or falls inside it when $range is a CIDR block. */
    function ip_in_range(string $ip, string $range): bool
    {
        [$network, $bits] = array_pad(explode('/', $range, 2), 2, null);
        $address = @inet_pton($ip);
        $network = @inet_pton((string) $network);
        if ($address === false || $network === false || strlen($address) !== strlen($network)) {
            return false;
        }

        $bits  = $bits === null ? strlen($address) * 8 : (int) $bits;
        $whole = intdiv($bits, 8);
        if (strncmp($address, $network, $whole) !== 0) {
            return false;
        }

        $rest = $bits % 8;
        if ($rest === 0) {
            return true;
        }
        $mask = (0xFF << (8 - $rest)) & 0xFF;

        return (ord($address[$whole]) & $mask) === (ord($network[$whole]) & $mask);
    }
}

if (!function_exists('client_ip')) {
    /**
     * The visitor's address. Forwarded headers are believed only when the
     * request came through a proxy listed in config 'trusted_proxies'; anyone
     * else could write whatever they like in them.
     */
    function client_ip(): string
    {
        $remote  = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $proxies = (array) site('trusted_proxies');
        $trusted = static function (string $ip) use ($proxies): bool {
            foreach ($proxies as $range) {
                if (ip_in_range($ip, (string) $range)) {
                    return true;
                }
            }

            return false;
        };

        if (!$proxies || !$trusted($remote)) {
            return $remote;
        }

        // Right to left: the last address our own proxies did not add.
        $hops = array_map('trim', explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')));
        foreach (array_reverse($hops) as $hop) {
            if (filter_var($hop, FILTER_VALIDATE_IP) === false) {
                break;
            }
            if (!$trusted($hop)) {
                return $hop;
            }
        }

        return $remote;
    }
}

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

        return hash('sha256', $salt . client_ip());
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

        // One statement, so simultaneous requests are all counted and none
        // fails on the lock. Integers are bound as such: SQLite sorts any
        // number below any text, which would keep the window open for ever.
        $stmt = db()->prepare(
            'INSERT INTO rate_limits (key, hits, window_start) VALUES (:key, 1, :now)
             ON CONFLICT (key) DO UPDATE SET
                hits         = CASE WHEN :now - window_start >= :window THEN 1 ELSE hits + 1 END,
                window_start = CASE WHEN :now - window_start >= :window THEN :now ELSE window_start END'
        );
        $stmt->bindValue(':key', $key);
        $stmt->bindValue(':now', $now, PDO::PARAM_INT);
        $stmt->bindValue(':window', $windowSeconds, PDO::PARAM_INT);
        $stmt->execute();

        return throttle_wait($key, $max + 1, $windowSeconds);
    }
}

if (!function_exists('throttle_wait')) {
    /** Seconds until $key drops below $max, or 0 if it is. Records nothing. */
    function throttle_wait(string $key, int $max, int $windowSeconds): int
    {
        $stmt = db()->prepare('SELECT hits, window_start FROM rate_limits WHERE key = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        $elapsed = $row ? time() - (int) $row['window_start'] : $windowSeconds;

        return $row && $elapsed < $windowSeconds && (int) $row['hits'] >= $max
            ? max(1, $windowSeconds - $elapsed)
            : 0;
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
            ? t('throttle.wait_one')
            : t('throttle.wait_many', ['minutes' => $minutes]);
    }
}

if (!function_exists('form_opened')) {
    /**
     * Note when a form was first shown, so we can spot instant submissions.
     * Never restarted by a later view: correcting a typo, or opening a second
     * listing in another tab, must not make a real person look like a bot.
     */
    function form_opened(string $form): void
    {
        session_start_once();
        $_SESSION['form_opened'][$form] ??= time();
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
