<?php
/**
 * Image uploads for the admin panel.
 *
 * Files are accepted on their real MIME type (not the filename or the
 * browser-supplied type), renamed to a random slug, and written under uploads/.
 */

declare(strict_types=1);

const UPLOAD_MAX_BYTES = 6 * 1024 * 1024;

if (!function_exists('upload_allowed_types')) {
    function upload_allowed_types(): array
    {
        return [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
    }
}

if (!function_exists('upload_store')) {
    /**
     * Handle one $_FILES entry.
     * Returns ['path' => 'uploads/ab12.jpg'] or ['error' => '...'] or null when
     * no file was submitted.
     */
    function upload_store(?array $file, string $prefix = 'img'): ?array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'The upload did not complete (error code ' . (int) $file['error'] . ').'];
        }

        if ($file['size'] > UPLOAD_MAX_BYTES) {
            return ['error' => 'Image is larger than ' . (int) (UPLOAD_MAX_BYTES / 1024 / 1024) . 'MB.'];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return ['error' => 'That file was not received as an upload.'];
        }

        $mime    = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '';
        $allowed = upload_allowed_types();

        if (!isset($allowed[$mime])) {
            return ['error' => 'Only JPEG, PNG and WebP images are accepted (detected: ' . e($mime) . ').'];
        }

        $config = require __DIR__ . '/config.php';
        $dir    = $config['uploads'];

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['error' => 'The uploads directory could not be created.'];
        }

        $name   = slugify($prefix) . '-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
        $target = rtrim($dir, '/') . '/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['error' => 'The image could not be written to disk.'];
        }

        @chmod($target, 0644);

        return ['path' => 'uploads/' . $name];
    }
}

if (!function_exists('upload_delete')) {
    /** Remove a previously stored upload; external URLs are left alone. */
    function upload_delete(?string $stored): void
    {
        $stored = trim((string) $stored);

        if ($stored === '' || !str_starts_with($stored, 'uploads/')) {
            return;
        }

        $config = require __DIR__ . '/config.php';
        $file   = dirname($config['uploads']) . '/' . $stored;
        $real   = realpath($file);
        $root   = realpath($config['uploads']);

        // Never delete outside uploads/.
        if ($real && $root && str_starts_with($real, $root) && is_file($real)) {
            @unlink($real);
        }
    }
}
