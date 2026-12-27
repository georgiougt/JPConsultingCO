<?php
/**
 * Front controller for the translated URLs.
 *
 * Everything under /ru/ and /el/ arrives here, because those paths have no
 * file of their own — /ru/kontakty is answered by contact.php. The locale and
 * the English path behind the request are worked out by current_path(), which
 * every page then agrees with, so the page itself needs no changes.
 *
 * English URLs never reach this file: they map straight onto their filenames
 * and are served directly, which keeps the existing routes untouched.
 */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';
require __DIR__ . '/src/routing.php';

// current_path() strips the locale prefix, reverses the translated segment and
// pins current_locale() as a side effect.
$route = resolve_route(current_path());

if ($route === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// The English address with a language in front of it (/ru/for-sale) names a real
// page, but every page has one address per language and this is not it.
$proper = localise_path(current_path());
if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true) && request_path() !== $proper) {
    $query = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    header('Location: ' . url(current_path()) . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}

foreach ($route['params'] as $key => $value) {
    $_GET[$key]     = $value;
    $_REQUEST[$key] = $value;
}

require __DIR__ . '/' . $route['script'];
