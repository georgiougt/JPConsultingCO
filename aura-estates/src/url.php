<?php
/**
 * URL building.
 *
 * The site runs either from the repository root (/aura-estates/...) or served
 * on its own (`php -S localhost:8001 -t aura-estates`, base ''). Both are
 * resolved here so no template ever hard-codes a prefix.
 */

declare(strict_types=1);

if (!function_exists('base_url')) {
    function base_url(): string
    {
        static $base = null;
        if ($base !== null) {
            return $base;
        }

        $appDir  = realpath(__DIR__ . '/..') ?: '';
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';

        // App directory sitting inside the document root -> that suffix is the base.
        if ($docRoot !== '' && $appDir !== '' && str_starts_with($appDir, $docRoot)) {
            $base = rtrim(str_replace('\\', '/', substr($appDir, strlen($docRoot))), '/');
        } else {
            $base = '';
        }

        return $base;
    }
}

if (!function_exists('url')) {
    /**
     * Absolute-from-root URL for an in-site path: url('/for-sale').
     *
     * The argument is ALWAYS the English canonical path. The locale prefix and
     * the translated segment are applied here, so a template never has to know
     * which language it is rendering — see src/i18n.php.
     */
    function url(string $path = '/', ?string $locale = null): string
    {
        // Only the path is translated; a query string or fragment is carried over.
        $cut  = strcspn($path, '?#');
        $tail = substr($path, $cut);
        $path = localise_path('/' . ltrim(substr($path, 0, $cut), '/'), $locale);

        return base_url() . ($path === '' || $path === '/' ? '/' : rtrim($path, '/')) . $tail;
    }
}

if (!function_exists('asset')) {
    /** Cache-busted asset URL — the mtime changes when the file does. */
    function asset(string $path): string
    {
        $path = ltrim($path, '/');
        $file = __DIR__ . '/../' . $path;
        $stamp = is_file($file) ? '?v=' . filemtime($file) : '';

        return base_url() . '/' . $path . $stamp;
    }
}

if (!function_exists('request_path')) {
    /** Raw request path with the base prefix stripped, locale prefix intact. */
    function request_path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = base_url();

        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . ltrim($path, '/');

        // Treat /index.php and /for-sale.php as their clean equivalents.
        $path = preg_replace('#/index\.php$#', '/', $path) ?? $path;
        $path = preg_replace('#\.php$#', '', $path) ?? $path;

        return $path === '' ? '/' : $path;
    }
}

if (!function_exists('current_path')) {
    /**
     * The ENGLISH canonical path for this request: '/for-sale'.
     *
     * A request for /ru/prodazha-nedvizhimosti answers '/for-sale' here, which
     * is what keeps active-nav checks, canonical tags and hreflang working
     * without a language branch at every call site.
     */
    function current_path(): string
    {
        static $resolved = null;

        return $resolved ??= locale_resolve(request_path());
    }
}

if (!function_exists('query_url')) {
    /** Current path with $changes merged into the query string. */
    function query_url(array $changes, ?string $path = null): string
    {
        $params = $_GET;
        foreach ($changes as $key => $value) {
            if ($value === null || $value === '') {
                unset($params[$key]);
            } else {
                $params[$key] = $value;
            }
        }
        $query = http_build_query($params);

        return url($path ?? current_path()) . ($query !== '' ? '?' . $query : '');
    }
}

if (!function_exists('image_url')) {
    /**
     * Resolve a stored image reference for display.
     * Uploaded files are stored as 'uploads/xyz.jpg'; anything starting http
     * is an external (placeholder) URL and is sized through pexels().
     */
    function image_url(?string $stored, int $width = 1200, int $height = 800): string
    {
        $stored = trim((string) $stored);

        if ($stored === '') {
            return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode(
                '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '">'
                . '<rect width="100%" height="100%" fill="#f5f0e6"/></svg>'
            );
        }

        if (str_starts_with($stored, 'http://') || str_starts_with($stored, 'https://')) {
            return str_contains($stored, 'images.pexels.com')
                ? pexels($stored, $width, $height)
                : $stored;
        }

        // Uploads keep a smaller copy for cards and thumbnails.
        if ($width <= 960 && str_starts_with($stored, 'uploads/')) {
            $card = upload_card_path($stored);
            if (is_file(site('uploads') . '/' . basename($card))) {
                $stored = $card;
            }
        }

        return base_url() . '/' . ltrim($stored, '/');
    }
}

if (!function_exists('request_is_https')) {
    /** Whether the visitor's side of this request is HTTPS, CDN included. */
    function request_is_https(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    }
}

if (!function_exists('site_origin')) {
    /**
     * scheme://host for absolute URLs: the configured origin, or the request's
     * own host while none is set. PHP's dev server always follows the request —
     * bin/build-static.py relies on that to publish under another host.
     */
    function site_origin(): string
    {
        $origin = rtrim((string) site('origin'), '/');
        if ($origin !== '' && PHP_SAPI !== 'cli-server') {
            return $origin;
        }

        $scheme = request_is_https() ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

        return $scheme . '://' . $host;
    }
}

if (!function_exists('absolute_url')) {
    /** Absolute URL for an in-site path — required by canonical and og: tags. */
    function absolute_url(string $path = '/'): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return site_origin() . url($path);
    }
}

if (!function_exists('absolute_image')) {
    /** Absolute URL for a stored image reference, for og:image. */
    function absolute_image(?string $stored, int $width = 1200, int $height = 630): string
    {
        $resolved = image_url($stored, $width, $height);

        if (str_starts_with($resolved, 'http://') || str_starts_with($resolved, 'https://')) {
            return $resolved;
        }
        if (str_starts_with($resolved, 'data:')) {
            return absolute_image(default_share_image(), $width, $height);
        }

        return site_origin() . $resolved;
    }
}

if (!function_exists('default_share_image')) {
    /** The share image used when a page has no picture of its own. */
    function default_share_image(): string
    {
        return (string) site('og_image');
    }
}

if (!function_exists('property_url')) {
    /**
     * The public address of one listing.
     *
     * Every link to a property goes through here, so the URL shape is a
     * one-line change rather than a hunt through the templates.
     */
    function property_url(array $property): string
    {
        return url('/property/' . $property['slug']);
    }
}

if (!function_exists('post_url')) {
    /** The public address of one article. */
    function post_url(array $post): string
    {
        return url('/blog/' . $post['slug']);
    }
}

if (!function_exists('location_url')) {
    /** The public address of one district landing page. */
    function location_url(array $location): string
    {
        return url('/property-for-sale/' . $location['slug']);
    }
}
