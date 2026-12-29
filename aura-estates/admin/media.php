<?php
/**
 * /admin/media.php — takes the photographs and the video of the property form,
 * one request per photograph or piece of video, and answers in JSON.
 */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

/** Answer and stop. */
$answer = static function (int $status, array $body): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    $answer(405, ['error' => 'Nothing was sent.']);
}
if (upload_request_too_large()) {
    $answer(413, ['error' => 'is larger than this server accepts.']);
}
if (!auth_check() || !csrf_valid()) {
    $answer(403, ['error' => 'You have been logged out. Open the panel in another tab, log in, then reload this page.']);
}
// The session would otherwise make the next request wait for this one.
session_write_close();

$prefix = input_string($_POST, 'ref');
$kind   = input_string($_POST, 'kind');
$file   = upload_files('file')[0] ?? null;
if (!$file) {
    $answer(422, ['error' => 'did not arrive.']);
}

try {
    pending_clear();

    if ($kind === 'photo') {
        $why = upload_check($file);
        if ($why !== '') {
            $answer(422, ['error' => $why]);
        }
        $path = upload_process($file['tmp_name'], $prefix ?: 'photo');
    } elseif ($kind === 'video') {
        $path = video_receive(
            input_string($_POST, 'id'),
            (int) input_string($_POST, 'offset'),
            (int) input_string($_POST, 'total'),
            $file,
            $prefix ?: 'video'
        );
        if ($path === '') {
            $answer(200, ['more' => true]);
        }
    } else {
        $answer(422, ['error' => 'Unknown kind of file.']);
    }

    pending_add($path);
} catch (DomainException $e) {
    $answer(422, ['error' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('Upload failed: ' . $e->getMessage());
    if (!empty($path)) {
        upload_delete($path);
    }
    $answer(500, ['error' => 'could not be processed. It may be damaged; try exporting it again.']);
}

$answer(200, [
    'path' => $path,
    'key'  => substr(md5($path), 0, 12),
    'url'  => $kind === 'photo' ? image_url($path, 400, 300) : base_url() . '/' . $path,
]);
