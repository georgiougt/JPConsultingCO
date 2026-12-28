<?php
/**
 * Path -> script resolution.
 *
 * Apache and the dev router both understand the English URLs directly, because
 * those map onto the filenames. The translated URLs do not — /ru/kontakty has
 * no kontakty.php behind it — so both hand the request to locale.php, which
 * asks this table which script actually answers.
 *
 * One table, used by both servers: a route added here works in development and
 * in production without touching .htaccess.
 */

declare(strict_types=1);

if (!function_exists('resolve_route')) {
    /**
     * @param  string $path  the ENGLISH canonical path, e.g. '/for-sale'
     * @return array{script: string, params: array<string, string>}|null
     */
    function resolve_route(string $path): ?array
    {
        $path = '/' . trim($path, '/');

        $static = [
            '/'         => 'index.php',
            '/for-sale' => 'for-sale.php',
            '/for-rent' => 'for-rent.php',
            '/about'    => 'about.php',
            '/blog'     => 'blog.php',
            '/contact'  => 'contact.php',
            '/privacy'  => 'privacy.php',
            '/search'   => 'search.php',
        ];

        if (isset($static[$path])) {
            return ['script' => $static[$path], 'params' => []];
        }

        // Record pages: one path segment of route, one of slug.
        $records = [
            '/property'          => ['property.php', 'ref'],
            '/blog'              => ['article.php', 'slug'],
            '/property-for-sale' => ['location.php', 'district'],
        ];

        foreach ($records as $prefix => [$script, $parameter]) {
            if (preg_match('#^' . preg_quote($prefix, '#') . '/([a-z0-9][a-z0-9-]*)$#i', $path, $m)) {
                return ['script' => $script, 'params' => [$parameter => $m[1]]];
            }
        }

        return null;
    }
}
