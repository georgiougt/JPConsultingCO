<?php
/**
 * Error handling.
 *
 * In development the raw error is useful. In production it is a disclosure:
 * an uncaught exception prints the filesystem path, the stack and often the
 * SQL that failed. Everything is logged either way; only the visitor's view
 * changes.
 */

declare(strict_types=1);

if (!function_exists('app_debug')) {
    /**
     * Debug is opt-in. APP_DEBUG decides when it is set; otherwise only local
     * hostnames qualify, so a real domain is never in debug by accident.
     */
    function app_debug(): bool
    {
        $flag = getenv('APP_DEBUG');
        if ($flag !== false && $flag !== '') {
            return filter_var($flag, FILTER_VALIDATE_BOOLEAN);
        }

        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $host = explode(':', $host)[0];

        return $host === 'localhost'
            || $host === '127.0.0.1'
            || $host === '::1'
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.test');
    }
}

if (!function_exists('error_log_path')) {
    function error_log_path(): string
    {
        return __DIR__ . '/../storage/error.log';
    }
}

if (!function_exists('render_failure')) {
    /**
     * The page a visitor sees when something breaks. Deliberately standalone —
     * it must not depend on the database or any partial, because those are the
     * things most likely to have just failed.
     */
    function render_failure(): void
    {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }

        echo <<<'HTML'
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <meta name="robots" content="noindex">
                <title>Something went wrong — JP Consulting Co</title>
                <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Inter:wght@400&display=swap" rel="stylesheet">
                <style>
                    body { margin: 0; min-height: 100vh; display: flex; align-items: center;
                           justify-content: center; background: #fafaf9; color: #1c1917;
                           font-family: Inter, system-ui, sans-serif; padding: 2rem; }
                    .panel { max-width: 30rem; text-align: center; }
                    h1 { font-family: "Playfair Display", Georgia, serif; font-weight: 500;
                         font-size: 2rem; margin: 0 0 1rem; }
                    p { line-height: 1.7; color: #57534e; margin: 0 0 1.75rem; }
                    a { display: inline-block; background: #c2872a; color: #fff; text-decoration: none;
                        padding: .85rem 1.75rem; border-radius: 999px; font-size: .875rem; font-weight: 600; }
                    a:hover { background: #a06f1f; }
                </style>
            </head>
            <body>
                <div class="panel">
                    <h1>Something went wrong</h1>
                    <p>
                        We have logged the problem and will look into it. Please try again shortly,
                        or call the Limassol office on +357 25 000 000.
                    </p>
                    <a href="/">Back to the homepage</a>
                </div>
            </body>
            </html>
            HTML;
    }
}

if (!function_exists('install_error_handling')) {
    function install_error_handling(): void
    {
        $debug = app_debug();

        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', error_log_path());
        error_reporting(E_ALL);

        set_exception_handler(static function (Throwable $e) use ($debug): void {
            error_log(sprintf(
                '[%s] %s: %s in %s:%d',
                date('Y-m-d H:i:s'),
                $e::class,
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));

            if ($debug) {
                // Local: let PHP print the real thing.
                if (!headers_sent()) {
                    http_response_code(500);
                }
                echo '<pre style="padding:1.5rem;font:13px/1.6 ui-monospace,monospace;white-space:pre-wrap">';
                echo htmlspecialchars((string) $e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                echo '</pre>';

                return;
            }

            render_failure();
        });

        // Fatals bypass the exception handler, so catch them on the way out.
        register_shutdown_function(static function () use ($debug): void {
            $error = error_get_last();
            if ($error === null || !in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                return;
            }

            error_log(sprintf(
                '[%s] Fatal: %s in %s:%d',
                date('Y-m-d H:i:s'),
                $error['message'],
                $error['file'],
                $error['line']
            ));

            if (!$debug) {
                render_failure();
            }
        });
    }
}
