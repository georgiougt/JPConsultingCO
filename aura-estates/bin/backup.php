<?php
/**
 * Back up the database and the uploaded photographs.
 *
 * Run: php bin/backup.php        (nightly, from the hosting panel's cron jobs)
 *
 * Each run makes storage/backups/<date>_<time>/ with the database and an
 * uploads folder, and the last 14 are kept. To restore, stop using the admin
 * panel, delete the .sqlite-wal and .sqlite-shm files beside the database, and
 * copy both back. These backups are on the same server as the site: copy the
 * folder somewhere else as well, or one accident takes both.
 */

declare(strict_types=1);

// Command line only. Some hosts run cron through php-cgi, so ask about the
// request, not just the SAPI.
if (isset($_SERVER['REQUEST_METHOD'])) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../src/bootstrap.php';

const BACKUPS_KEPT = 14;

/** Delete a folder and what is in it. */
function remove_folder(string $folder): void
{
    foreach (array_diff(scandir($folder) ?: [], ['.', '..']) as $entry) {
        $path = $folder . '/' . $entry;
        is_dir($path) && !is_link($path) ? remove_folder($path) : unlink($path);
    }
    rmdir($folder);
}

// The backups hold customers' details and the admin hash: for the owner only.
umask(0077);

$root    = dirname((string) site('db')) . '/backups';
$target  = $root . '/' . date('Y-m-d_His');
$partial = $target . '.partial';

try {
    if (!is_file((string) site('db'))) {
        throw new RuntimeException('There is no database to back up at ' . site('db'));
    }
    if (!is_dir($root) && !mkdir($root, 0700, true)) {
        throw new RuntimeException('Cannot create ' . $root);
    }
    // Left behind by a run that was interrupted.
    foreach (glob($root . '/*.partial', GLOB_ONLYDIR) ?: [] as $abandoned) {
        if (filemtime($abandoned) < time() - 86400) {
            remove_folder($abandoned);
        }
    }
    if (is_dir($target) || !mkdir($partial . '/uploads', 0700, true)) {
        throw new RuntimeException('Cannot create ' . $partial);
    }

    // Before the photographs: one uploaded meanwhile is then an extra file,
    // never a listing whose picture is missing. VACUUM INTO writes a complete,
    // consistent copy even while the site is in use; copying the file does not.
    $copy = $partial . '/' . basename((string) site('db'));
    db()->exec('VACUUM INTO ' . db()->quote($copy));
    $result = (new PDO('sqlite:' . $copy))->query('PRAGMA integrity_check')->fetchColumn();
    if ($result !== 'ok') {
        throw new RuntimeException('The copy of the database is damaged: ' . $result);
    }

    $photos = 0;
    foreach (glob(site('uploads') . '/*') ?: [] as $file) {
        if (!is_file($file)) {
            continue;
        }
        // Stored photographs are never changed, only added and deleted, so a
        // second name for the same file is a real copy that takes no room.
        $to = $partial . '/uploads/' . basename($file);
        if (!@link($file, $to) && !copy($file, $to)) {
            // Deleted in the panel since the folder was listed: nothing lost.
            clearstatcache();
            if (is_file($file)) {
                throw new RuntimeException('Cannot copy ' . $file);
            }
            continue;
        }
        $photos++;
    }

    if (!rename($partial, $target)) {
        throw new RuntimeException('Cannot finish ' . $target);
    }
    touch($target);

    $all = glob($root . '/[0-9]*_[0-9]*[0-9]', GLOB_ONLYDIR) ?: [];
    sort($all);
    foreach (array_slice($all, 0, -BACKUPS_KEPT) as $old) {
        remove_folder($old);
    }

    housekeeping();

    echo 'Backed up the database and ' . $photos . ' photographs to ' . realpath($target) . "\n";
} catch (Throwable $e) {
    if (is_dir($partial)) {
        remove_folder($partial);
    }
    error_log('Backup failed: ' . $e->getMessage());
    file_put_contents('php://stderr', 'Backup failed: ' . $e->getMessage() . "\n");
    exit(1);
}
