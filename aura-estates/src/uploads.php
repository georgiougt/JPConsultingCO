<?php
/**
 * Image uploads for the admin panel.
 *
 * Files are accepted on their real MIME type (not the filename or the
 * browser-supplied type), then drawn afresh and saved under a random name in
 * uploads/. The original is never kept: a phone writes the place a picture was
 * taken into the file, and the listing pages deliberately do not give exact
 * locations away.
 */

declare(strict_types=1);

// Kept in step with .user.ini; the server may allow less, see upload_limit().
const UPLOAD_MAX_BYTES = 20 * 1024 * 1024;
// Decoding takes memory by the pixel, whatever the size of the file.
const UPLOAD_MAX_PIXELS = 25_000_000;
// Longest side of the picture that is kept, and of the copy made for cards.
const UPLOAD_MAX_SIDE  = 2400;
const UPLOAD_CARD_SIDE = 960;

if (!function_exists('upload_allowed_types')) {
    /** MIME type => what decodes it. */
    function upload_allowed_types(): array
    {
        return [
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png'  => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
        ];
    }
}

if (!function_exists('ini_bytes')) {
    /** A php.ini size such as '20M' in bytes; 0 means no limit. */
    function ini_bytes(string $name): int
    {
        $value = trim((string) ini_get($name));
        $unit  = ['k' => 1024, 'm' => 1024 ** 2, 'g' => 1024 ** 3][strtolower(substr($value, -1))] ?? 1;

        return max(0, (int) $value * $unit);
    }
}

if (!function_exists('upload_limit')) {
    /** The largest single file that really gets through, in bytes. */
    function upload_limit(): int
    {
        return min(array_filter([UPLOAD_MAX_BYTES, ini_bytes('upload_max_filesize'), ini_bytes('post_max_size')]));
    }
}

if (!function_exists('upload_size_label')) {
    function upload_size_label(int $bytes): string
    {
        return $bytes >= 1024 * 1024
            ? rtrim(rtrim(number_format($bytes / 1024 / 1024, 1, '.', ''), '0'), '.') . ' MB'
            : (int) floor($bytes / 1024) . ' KB';
    }
}

if (!function_exists('upload_request_too_large')) {
    /**
     * PHP throws the whole request away when it exceeds post_max_size: no
     * fields, no files, no token. It must not be mistaken for an expired form.
     */
    function upload_request_too_large(): bool
    {
        $limit = ini_bytes('post_max_size');

        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
            && !$_POST && !$_FILES
            && $limit > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $limit;
    }
}

if (!function_exists('upload_files')) {
    /**
     * The files chosen in one input, single or multiple, as a plain list of
     * $_FILES entries. Empty slots are left out.
     */
    function upload_files(string $field): array
    {
        $entry = $_FILES[$field] ?? null;
        if (!is_array($entry) || !isset($entry['error'])) {
            return [];
        }

        $files = [];
        foreach ((array) $entry['error'] as $i => $error) {
            if (!is_int($error) || $error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $file = ['error' => $error];
            foreach (['name', 'tmp_name', 'size'] as $key) {
                $file[$key] = is_array($entry[$key]) ? $entry[$key][$i] : $entry[$key];
            }
            $files[] = $file;
        }

        return $files;
    }
}

if (!function_exists('upload_max_pixels')) {
    /** The largest picture there is memory for: about 25 megapixels, or less on a tight host. */
    function upload_max_pixels(): int
    {
        // Hosts that ignore .user.ini usually start at 128M and let us ask for more.
        $memory = ini_bytes('memory_limit');
        if ($memory > 0 && $memory < 256 * 1024 * 1024 && @ini_set('memory_limit', '256M') !== false) {
            $memory = ini_bytes('memory_limit');
        }
        if ((int) ini_get('memory_limit') < 0) {
            return UPLOAD_MAX_PIXELS;
        }

        // Some 6.5 bytes a pixel to decode, and room for the two smaller
        // versions. Running out is fatal and would lose the form, so stay clear.
        $free = $memory - memory_get_usage(true) - 48 * 1024 * 1024;

        return max(0, min(UPLOAD_MAX_PIXELS, (int) ($free / 6.5)));
    }
}

if (!function_exists('upload_check')) {
    /** Why a file cannot be used, in words for the person who chose it; '' if it can. */
    function upload_check(array $file): string
    {
        $tooBig = 'is too large: the most this server accepts is ' . upload_size_label(upload_limit()) . ' per photograph.';

        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return $tooBig;
        }
        if ($file['error'] === UPLOAD_ERR_PARTIAL) {
            return 'did not arrive complete. Check the connection and try again.';
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
            return 'could not be received by the server (error code ' . (int) $file['error'] . ').';
        }
        if ($file['size'] > UPLOAD_MAX_BYTES) {
            return $tooBig;
        }

        $mime   = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '';
        $decode = upload_allowed_types()[$mime] ?? null;
        if ($decode === null) {
            return in_array($mime, ['image/heic', 'image/heif'], true)
                ? 'is in the iPhone\'s HEIC format, which browsers cannot show. On the phone choose Settings, Camera, '
                    . 'Formats, Most Compatible; or export the picture as JPEG.'
                : 'is not a JPEG, PNG or WebP picture.';
        }
        if (!function_exists($decode)) {
            return 'cannot be processed: PHP\'s GD extension is missing on this server. Ask the hosting company to switch it on.';
        }

        $size = @getimagesize($file['tmp_name']);
        if (!$size || $size[0] < 1 || $size[1] < 1) {
            return 'is damaged and cannot be opened.';
        }
        $most = upload_max_pixels();
        if ($size[0] * $size[1] > $most) {
            return sprintf(
                'has too many pixels (%d megapixels; the most is %d). Export a smaller copy, or choose a lower resolution in the camera settings.',
                (int) round($size[0] * $size[1] / 1e6),
                (int) ($most / 1e6)
            );
        }

        return '';
    }
}

if (!function_exists('upload_store')) {
    /**
     * Process and keep the files chosen in one input: all of them or, if any
     * is refused, none.
     *
     * Call it only once everything else about the form is in order, and hand
     * the paths to upload_discard() if the record then fails to save.
     *
     * @return array{paths: string[], error: string}
     */
    function upload_store(string $field, string $prefix = 'img'): array
    {
        $files  = upload_files($field);
        $errors = [];
        foreach ($files as $file) {
            $why = upload_check($file);
            if ($why !== '') {
                $errors[] = '“' . $file['name'] . '” ' . $why;
            }
        }

        $paths = [];
        if (!$errors) {
            foreach ($files as $file) {
                try {
                    $paths[] = upload_process($file['tmp_name'], $prefix);
                } catch (Throwable $e) {
                    error_log('Upload failed: ' . $e->getMessage());
                    $errors[] = '“' . $file['name'] . '” could not be processed. It may be damaged; try exporting it again.';
                    upload_discard($paths);
                    $paths = [];
                    break;
                }
            }
        }

        return ['paths' => $paths, 'error' => implode(' ', $errors)];
    }
}

if (!function_exists('upload_process')) {
    /** Draw one picture afresh, upright and at a sensible size. Returns its stored path. */
    function upload_process(string $source, string $prefix): string
    {
        @set_time_limit(60);

        $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($source) ?: '';
        $image = @(upload_allowed_types()[$mime])($source);
        if (!$image) {
            throw new RuntimeException('GD cannot decode a ' . $mime);
        }

        // Smaller first: turning the full-size picture would double the memory.
        $turn  = $mime === 'image/jpeg' ? jpeg_orientation($source) : 1;
        $image = image_shrink($image, UPLOAD_MAX_SIDE);
        $image = image_upright($image, $turn);

        // PNG and WebP are kept only where something shows through; as JPEG a
        // photograph is a fraction of the size.
        $extension = $mime !== 'image/jpeg' && image_has_transparency($image)
            ? ($mime === 'image/png' ? 'png' : 'webp')
            : 'jpg';

        $dir = rtrim((string) site('uploads'), '/');
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Cannot create ' . $dir);
        }

        $stored = 'uploads/' . slugify($prefix, 'img') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $card   = image_shrink($image, UPLOAD_CARD_SIDE);
        foreach ([$stored => $image, upload_card_path($stored) => $card] as $path => $version) {
            $target = $dir . '/' . basename($path);
            if (!image_write($version, $target, $extension)) {
                upload_delete($stored);
                throw new RuntimeException('Cannot write ' . $target);
            }
            @chmod($target, 0644);
        }

        return $stored;
    }
}

if (!function_exists('jpeg_orientation')) {
    /**
     * The EXIF orientation of a JPEG, 1 to 8; 1 is upright. Read by hand
     * because ext-exif is optional and without it every upright phone picture
     * would end up on its side.
     */
    function jpeg_orientation(string $file): int
    {
        $data = (string) file_get_contents($file, false, null, 0, 256 * 1024);
        $at   = 2;

        while ($at + 4 <= strlen($data) && $data[$at] === "\xFF") {
            $marker = ord($data[$at + 1]);
            $length = unpack('n', $data, $at + 2)[1];
            if ($marker === 0xDA || $length < 2) {
                break;
            }
            if ($marker === 0xE1 && substr($data, $at + 4, 6) === "Exif\0\0") {
                $tiff  = substr($data, $at + 10, $length - 8);
                $short = str_starts_with($tiff, 'II') ? 'v' : 'n';
                $long  = $short === 'v' ? 'V' : 'N';
                if (strlen($tiff) < 8) {
                    break;
                }
                $directory = unpack($long, $tiff, 4)[1];
                if ($directory + 2 > strlen($tiff)) {
                    break;
                }
                $entries = unpack($short, $tiff, $directory)[1];
                for ($i = 0; $i < $entries; $i++) {
                    $entry = $directory + 2 + $i * 12;
                    if ($entry + 12 > strlen($tiff)) {
                        break;
                    }
                    if (unpack($short, $tiff, $entry)[1] === 0x0112) {
                        $value = unpack($short, $tiff, $entry + 8)[1];

                        return $value >= 1 && $value <= 8 ? $value : 1;
                    }
                }
                break;
            }
            $at += 2 + $length;
        }

        return 1;
    }
}

if (!function_exists('image_shrink')) {
    /** The picture with its longest side at most $side; never enlarged. */
    function image_shrink(GdImage $image, int $side): GdImage
    {
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        $width  = imagesx($image);
        $height = imagesy($image);
        $scale  = min(1, $side / max($width, $height));
        if ($scale >= 1) {
            return $image;
        }

        $w     = max(1, (int) round($width * $scale));
        $h     = max(1, (int) round($height * $scale));
        $small = imagecreatetruecolor($w, $h);
        imagealphablending($small, false);
        imagecopyresampled($small, $image, 0, 0, 0, 0, $w, $h, $width, $height);

        return $small;
    }
}

if (!function_exists('image_upright')) {
    /** Undo an EXIF orientation: the pixels as the photographer saw them. */
    function image_upright(GdImage $image, int $orientation): GdImage
    {
        if (in_array($orientation, [2, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        } elseif ($orientation === 4) {
            imageflip($image, IMG_FLIP_VERTICAL);
        }

        // imagerotate() turns anticlockwise.
        $angle = [3 => 180, 5 => 90, 6 => 270, 7 => 270, 8 => 90][$orientation] ?? 0;

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }
}

if (!function_exists('image_has_transparency')) {
    function image_has_transparency(GdImage $image): bool
    {
        $width  = imagesx($image);
        $height = imagesy($image);
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                if (imagecolorat($image, $x, $y) >> 24) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (!function_exists('image_write')) {
    function image_write(GdImage $image, string $target, string $extension): bool
    {
        if ($extension === 'jpg') {
            imageinterlace($image, true);

            return @imagejpeg($image, $target, 82);
        }

        imagesavealpha($image, true);

        return $extension === 'png' ? @imagepng($image, $target, 9) : @imagewebp($image, $target, 82);
    }
}

if (!function_exists('upload_card_path')) {
    /** The smaller copy of a stored picture: uploads/x.jpg -> uploads/x-card.jpg. */
    function upload_card_path(string $stored): string
    {
        return preg_replace('/(\.[a-z]+)$/', '-card$1', $stored) ?? $stored;
    }
}

if (!function_exists('upload_delete')) {
    /** Remove a previously stored upload and its card; external URLs are left alone. */
    function upload_delete(?string $stored): void
    {
        $stored = trim((string) $stored);
        $root   = realpath((string) site('uploads'));

        if ($root === false || !str_starts_with($stored, 'uploads/')) {
            return;
        }

        foreach ([$stored, upload_card_path($stored)] as $path) {
            $real = realpath($root . '/' . substr($path, strlen('uploads/')));

            // Never delete outside uploads/.
            if ($real && str_starts_with($real, $root . '/') && is_file($real)) {
                @unlink($real);
            }
        }
    }
}

if (!function_exists('upload_discard')) {
    /** Remove files just stored for a record that was then not saved. */
    function upload_discard(array $paths): void
    {
        array_map('upload_delete', $paths);
    }
}
