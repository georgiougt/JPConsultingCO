<?php
/**
 * Development router for PHP's built-in server.
 *
 *   php -S localhost:8080 -t . router.php
 *
 * It mirrors what .htaccess does in production: canonicalise the URL with 301s,
 * serve real files as they are, resolve extensionless URLs (/for-sale ->
 * for-sale.php), map /sitemap.xml and /robots.txt to their generators, and
 * refuse the private directories. Apache never sees this file.
 */

declare(strict_types=1);

$root  = __DIR__;
$path  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path  = '/' . ltrim(rawurldecode($path), '/');
$query = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);
$query = $query !== null && $query !== '' ? '?' . $query : '';

/** Send one permanent redirect and stop. */
$moved = static function (string $target) use ($query): bool {
    header('Location: ' . $target . $query, true, 301);

    return true;
};

// Never serve the database, the source directory or the launch config.
if (preg_match('#(^|/)(src|storage|bin|\.claude|\.git)(/|$)#', $path)) {
    http_response_code(404);
    exit('Not found');
}

/*
 * URL canonicalisation.
 *
 * One address per page, or search engines index /about, /about/, /about.php and
 * /About as four pages sharing one page's link equity. Only GET requests are
 * touched — redirecting a POST would drop the form body — and the admin area is
 * left alone because its URLs are .php by design and it is noindex anyway.
 */
$isGet   = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';
$isAdmin = str_contains($path, '/admin/');

if ($isGet && !$isAdmin) {
    // 1. Lowercase. /About and /about are the same page. The first segment is
    //    the site's folder and keeps its own case: it is a name on disk, not a
    //    page, and the static build serves the site from a folder named after
    //    the repository (JPConsultingCO), whose case GitHub Pages respects.
    $folder = (string) strstr(ltrim($path, '/') . '/', '/', true);
    $rest   = substr($path, strlen($folder) + 1);
    if ($rest !== strtolower($rest)) {
        return $moved('/' . $folder . strtolower($rest));
    }

    // 2. /index.php -> the directory itself.
    if (str_ends_with($path, '/index.php')) {
        return $moved(substr($path, 0, -9));
    }

    // 3. Drop the .php extension when the clean URL resolves to the same file.
    if (str_ends_with($path, '.php') && is_file($root . $path)) {
        return $moved(substr($path, 0, -4));
    }

    // 4. Directories keep their trailing slash; pages never have one.
    if (strlen($path) > 1 && str_ends_with($path, '/') && !is_dir($root . rtrim($path, '/'))) {
        return $moved(rtrim($path, '/'));
    }
}

/*
 * Translated URLs: anything under a locale prefix goes to that site's
 * locale.php, which resolves the English path behind it and includes the right
 * script. Mirrored by the single RewriteRule in aura-estates/.htaccess.
 */
if (preg_match('#^(?P<site>/[^/]+)/(ru|el)(/|$)#', $path, $localeMatch)) {
    $dispatcher = $root . $localeMatch['site'] . '/locale.php';
    if (is_file($dispatcher)) {
        require $dispatcher;

        return true;
    }
}

// /sitemap.xml and /robots.txt are generated, so map them to their scripts.
foreach (['/sitemap.xml' => '/sitemap.php', '/robots.txt' => '/robots.php'] as $address => $script) {
    if (str_ends_with($path, $address)) {
        $generator = $root . substr($path, 0, -strlen($address)) . $script;
        if (is_file($generator)) {
            require $generator;

            return true;
        }
    }
}

/*
 * Content routes: clean paths for the two kinds of record that have their own
 * page. Mirrored by the RewriteRules in aura-estates/.htaccess.
 *
 *   /property/<slug>  ->  property.php?ref=<slug>
 *   /blog/<slug>      ->  article.php?slug=<slug>
 */
$routes = [
    '#^(?P<site>.*)/property/(?P<value>[a-z0-9][a-z0-9-]*)$#i' => ['property.php', 'ref'],
    '#^(?P<site>.*)/blog/(?P<value>[a-z0-9][a-z0-9-]*)$#i'     => ['article.php', 'slug'],
    '#^(?P<site>.*)/property-for-sale/(?P<value>[a-z0-9][a-z0-9-]*)$#i' => ['location.php', 'district'],
];

foreach ($routes as $pattern => [$script, $parameter]) {
    if (!preg_match($pattern, $path, $matches)) {
        continue;
    }

    $file = $root . $matches['site'] . '/' . $script;
    if (!is_file($file)) {
        continue;
    }

    $_GET[$parameter]     = $matches['value'];
    $_REQUEST[$parameter] = $matches['value'];
    require $file;

    return true;
}

$target = realpath($root . $path);

// A real file: let the server handle it (static asset or a .php script).
if ($target !== false && is_file($target) && str_starts_with($target, $root)) {
    return false;
}

// A directory with an index: let the server handle it too.
if ($target !== false && is_dir($target) && is_file($target . '/index.php')) {
    return false;
}

// Extensionless URL -> the matching .php file.
$candidate = realpath($root . rtrim($path, '/') . '.php');
if ($candidate !== false && is_file($candidate) && str_starts_with($candidate, $root)) {
    require $candidate;

    return true;
}

// Unknown path inside a site folder -> that site's own 404 page.
$segments = array_values(array_filter(explode('/', $path)));
if ($segments) {
    $notFound = $root . '/' . $segments[0] . '/404.php';
    if (is_file($notFound)) {
        http_response_code(404);
        require $notFound;

        return true;
    }
}

http_response_code(404);
echo '<!doctype html><meta charset="utf-8"><title>404</title><p>Not found.</p>';

return true;
