<?php
/**
 * SQLite connection and schema.
 *
 * The schema is created on first connection, so a fresh checkout needs no
 * migration step, and an existing database is brought up to date in place the
 * first time a newer version of the site opens it (DB_SCHEMA_VERSION).
 */

declare(strict_types=1);

// Raise this whenever db_migrate() changes.
const DB_SCHEMA_VERSION = 3;

if (!function_exists('db')) {
    function db(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $config = require __DIR__ . '/config.php';
        $file   = $config['db'];
        $dir    = dirname($file);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Cannot create storage directory: ' . $dir);
        }

        $pdo = new PDO('sqlite:' . $file, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 10,
        ]);

        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA journal_mode = WAL');

        // Under one write lock, and only when needed: several first requests at
        // once would otherwise race each other to add the same column.
        $version = static fn (): int => (int) $pdo->query('PRAGMA user_version')->fetchColumn();
        if ($version() < DB_SCHEMA_VERSION) {
            $pdo->exec('BEGIN IMMEDIATE');
            try {
                if ($version() < DB_SCHEMA_VERSION) {
                    db_migrate($pdo);
                    $pdo->exec('PRAGMA user_version = ' . DB_SCHEMA_VERSION);
                }
                $pdo->exec('COMMIT');
            } catch (Throwable $e) {
                $pdo->exec('ROLLBACK');
                throw $e;
            }
        }

        return $pdo;
    }
}

if (!function_exists('db_migrate')) {
    function db_migrate(PDO $pdo): void
    {
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS properties (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                ref         TEXT    NOT NULL UNIQUE,
                slug        TEXT    NOT NULL UNIQUE,
                title       TEXT    NOT NULL,
                intent      TEXT    NOT NULL DEFAULT 'sale',
                status      TEXT    NOT NULL DEFAULT 'published',
                district    TEXT    NOT NULL DEFAULT '',
                area        TEXT    NOT NULL DEFAULT '',
                type        TEXT    NOT NULL DEFAULT 'villa',
                price       INTEGER NOT NULL DEFAULT 0,
                beds        INTEGER NOT NULL DEFAULT 0,
                baths       INTEGER NOT NULL DEFAULT 0,
                covered     INTEGER NOT NULL DEFAULT 0,
                plot        INTEGER NOT NULL DEFAULT 0,
                year_built  INTEGER,
                condition   TEXT    NOT NULL DEFAULT 'resale',
                badges      TEXT    NOT NULL DEFAULT '[]',
                blurb       TEXT    NOT NULL DEFAULT '',
                description TEXT    NOT NULL DEFAULT '',
                image       TEXT    NOT NULL DEFAULT '',
                featured    INTEGER NOT NULL DEFAULT 0,
                created_at  TEXT    NOT NULL,
                updated_at  TEXT    NOT NULL
            );
            SQL);

        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_properties_intent  ON properties (intent, status)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_properties_district ON properties (district, area)');
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_properties_price   ON properties (price)');

        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS property_images (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                property_id INTEGER NOT NULL REFERENCES properties (id) ON DELETE CASCADE,
                path        TEXT    NOT NULL,
                sort_order  INTEGER NOT NULL DEFAULT 0
            );
            SQL);

        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS posts (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                slug         TEXT    NOT NULL UNIQUE,
                title        TEXT    NOT NULL,
                category     TEXT    NOT NULL DEFAULT 'Market update',
                excerpt      TEXT    NOT NULL DEFAULT '',
                body         TEXT    NOT NULL DEFAULT '',
                image        TEXT    NOT NULL DEFAULT '',
                author       TEXT    NOT NULL DEFAULT 'realestatemarket.cy',
                status       TEXT    NOT NULL DEFAULT 'published',
                published_at TEXT    NOT NULL,
                created_at   TEXT    NOT NULL,
                updated_at   TEXT    NOT NULL
            );
            SQL);

        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS enquiries (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                name        TEXT    NOT NULL,
                email       TEXT    NOT NULL,
                phone       TEXT    NOT NULL DEFAULT '',
                subject     TEXT    NOT NULL DEFAULT '',
                message     TEXT    NOT NULL DEFAULT '',
                property_id INTEGER REFERENCES properties (id) ON DELETE SET NULL,
                source      TEXT    NOT NULL DEFAULT 'contact',
                handled     INTEGER NOT NULL DEFAULT 0,
                created_at  TEXT    NOT NULL
            );
            SQL);

        // Translations of editorial content. One row per field per language,
        // so adding a language is rows rather than columns, and an absent row
        // means "falls back to English" rather than an empty string.
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS translations (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                entity     TEXT NOT NULL,
                entity_id  INTEGER NOT NULL,
                field      TEXT NOT NULL,
                locale     TEXT NOT NULL,
                value      TEXT NOT NULL DEFAULT '',
                updated_at TEXT NOT NULL,
                UNIQUE (entity, entity_id, field, locale)
            );
            SQL);

        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_translations_lookup
                    ON translations (entity, locale, entity_id)');

        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS settings (
                key   TEXT PRIMARY KEY,
                value TEXT NOT NULL
            );
            SQL);

        // District landing pages. One row per district in data/search.php; the
        // editorial copy lives here, the numbers are computed from properties.
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS locations (
                id               INTEGER PRIMARY KEY AUTOINCREMENT,
                district         TEXT    NOT NULL UNIQUE,
                slug             TEXT    NOT NULL UNIQUE,
                title            TEXT    NOT NULL,
                intro            TEXT    NOT NULL DEFAULT '',
                body             TEXT    NOT NULL DEFAULT '',
                image            TEXT    NOT NULL DEFAULT '',
                meta_description TEXT    NOT NULL DEFAULT '',
                status           TEXT    NOT NULL DEFAULT 'draft',
                sort_order       INTEGER NOT NULL DEFAULT 0,
                created_at       TEXT    NOT NULL,
                updated_at       TEXT    NOT NULL
            );
            SQL);

        // Throttling for the public forms and the admin login.
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS rate_limits (
                key          TEXT    PRIMARY KEY,
                hits         INTEGER NOT NULL DEFAULT 0,
                window_start INTEGER NOT NULL
            );
            SQL);

        // Columns added after the first release.
        db_add_column($pdo, 'enquiries', 'ip_hash', "TEXT NOT NULL DEFAULT ''");
        // Why an enquiry looks automated ('honeypot', 'fast', 'session'), or ''.
        db_add_column($pdo, 'enquiries', 'flag', "TEXT NOT NULL DEFAULT ''");
        // 0 when the office could not be emailed about it.
        db_add_column($pdo, 'enquiries', 'notified', 'INTEGER NOT NULL DEFAULT 1');

        // What kind of house, flat or land it is, and the planning zone of land.
        db_add_column($pdo, 'properties', 'subtype', "TEXT NOT NULL DEFAULT ''");
        db_add_column($pdo, 'properties', 'zoning', "TEXT NOT NULL DEFAULT ''");
        // These four used to be types of their own.
        $pdo->exec("UPDATE properties SET subtype = type, type = 'house' WHERE type IN ('villa', 'estate')");
        $pdo->exec("UPDATE properties SET subtype = type, type = 'apartment' WHERE type IN ('penthouse', 'marina')");

        // Where it is; map_mode is 'off', 'area' (roughly) or 'exact'.
        db_add_column($pdo, 'properties', 'lat', 'REAL');
        db_add_column($pdo, 'properties', 'lng', 'REAL');
        db_add_column($pdo, 'properties', 'map_mode', "TEXT NOT NULL DEFAULT 'off'");
        db_add_column($pdo, 'properties', 'video', "TEXT NOT NULL DEFAULT ''");
        db_add_column($pdo, 'properties', 'video_poster', "TEXT NOT NULL DEFAULT ''");

        // Photographs and videos sent ahead of the form that will use them.
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS pending_uploads (
                path       TEXT    PRIMARY KEY,
                created_at INTEGER NOT NULL
            );
            SQL);

        // Addresses a record used to have, so a renamed listing or article
        // redirects instead of going 404.
        $pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS slug_history (
                entity     TEXT    NOT NULL,
                slug       TEXT    NOT NULL,
                entity_id  INTEGER NOT NULL,
                created_at TEXT    NOT NULL,
                PRIMARY KEY (entity, slug)
            );
            SQL);
        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_property_images ON property_images (property_id, sort_order)');
    }
}

if (!function_exists('db_add_column')) {
    /** Add a column to an existing table, if it is not already there. */
    function db_add_column(PDO $pdo, string $table, string $column, string $definition): void
    {
        $columns = $pdo->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_COLUMN, 1);

        if (!in_array($column, $columns, true)) {
            $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
        }
    }
}

if (!function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        $row = db()->prepare('SELECT value FROM settings WHERE key = ?');
        $row->execute([$key]);
        $value = $row->fetchColumn();

        return $value === false ? $default : (string) $value;
    }
}

if (!function_exists('setting_put')) {
    function setting_put(string $key, string $value): void
    {
        $stmt = db()->prepare(
            'INSERT INTO settings (key, value) VALUES (?, ?)
             ON CONFLICT (key) DO UPDATE SET value = excluded.value'
        );
        $stmt->execute([$key, $value]);
    }
}

if (!function_exists('now')) {
    function now(): string
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('transliterate')) {
    /**
     * Greek, Cyrillic and accented Latin letters in plain ASCII, lower case.
     * Done here rather than with ext-intl, which not every host has.
     */
    function transliterate(string $value): string
    {
        static $map = [
            // Greek. The digraphs come first: strtr() prefers the longest match.
            'ου' => 'ou', 'ού' => 'ou', 'αυ' => 'av', 'αύ' => 'av', 'ευ' => 'ev', 'εύ' => 'ev',
            'α' => 'a', 'ά' => 'a', 'β' => 'v', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'έ' => 'e',
            'ζ' => 'z', 'η' => 'i', 'ή' => 'i', 'θ' => 'th', 'ι' => 'i', 'ί' => 'i', 'ϊ' => 'i', 'ΐ' => 'i',
            'κ' => 'k', 'λ' => 'l', 'μ' => 'm', 'ν' => 'n', 'ξ' => 'x', 'ο' => 'o', 'ό' => 'o',
            'π' => 'p', 'ρ' => 'r', 'σ' => 's', 'ς' => 's', 'τ' => 't', 'υ' => 'y', 'ύ' => 'y',
            'ϋ' => 'y', 'ΰ' => 'y', 'φ' => 'f', 'χ' => 'ch', 'ψ' => 'ps', 'ω' => 'o', 'ώ' => 'o',
            // Cyrillic.
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e',
            'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm',
            'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
            'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch', 'ъ' => '',
            'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'і' => 'i', 'ї' => 'yi', 'є' => 'ye', 'ґ' => 'g',
            // Accented Latin.
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae',
            'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i',
            'î' => 'i', 'ï' => 'i', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ö' => 'o', 'ø' => 'o', 'ß' => 'ss', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ÿ' => 'y',
        ];

        return strtr(mb_strtolower($value, 'UTF-8'), $map);
    }
}

if (!function_exists('slugify')) {
    /** $fallback is used when nothing in $value can be spelled in ASCII. */
    function slugify(string $value, string $fallback = 'item'): string
    {
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', transliterate($value)) ?? '', '-');

        return $slug !== '' ? $slug : ($fallback === 'item' ? 'item' : slugify($fallback));
    }
}

if (!function_exists('search_key')) {
    /**
     * What a typed search and a stored text are compared by: "rem 1042" and
     * "REM-1042" agree, and so do "Вилла" and "вилла", or "Λεμεσός" without
     * its accent.
     */
    function search_key(string $value): string
    {
        return preg_replace('/[^a-z0-9]+/', '', transliterate($value)) ?? '';
    }
}

if (!function_exists('unique_slug')) {
    /**
     * A free address in $table ('properties' | 'posts'). One that another
     * record used to have counts as taken: links to it still redirect there.
     */
    function unique_slug(string $table, string $entity, string $title, ?int $ignoreId, string $fallback): string
    {
        $base = slugify($title, $fallback);
        $slug = $base;
        $n    = 2;

        $live = db()->prepare("SELECT 1 FROM $table WHERE slug = ? AND id IS NOT ?");
        $past = db()->prepare('SELECT 1 FROM slug_history WHERE entity = ? AND slug = ? AND entity_id IS NOT ?');

        while (true) {
            $live->execute([$slug, $ignoreId]);
            $past->execute([$entity, $slug, $ignoreId]);
            $taken = $live->fetchColumn() || $past->fetchColumn();
            $live->closeCursor();
            $past->closeCursor();
            if (!$taken) {
                return $slug;
            }
            $slug = $base . '-' . $n++;
        }
    }
}

if (!function_exists('slug_changed')) {
    /** Remember the address a record is leaving, so links to it redirect. */
    function slug_changed(string $entity, int $id, string $old, string $new): void
    {
        // An address in use again is not a former one.
        db()->prepare('DELETE FROM slug_history WHERE entity = ? AND slug = ?')->execute([$entity, $new]);

        if ($old !== '' && $old !== $new) {
            db()->prepare(
                'INSERT INTO slug_history (entity, slug, entity_id, created_at) VALUES (?, ?, ?, ?)
                 ON CONFLICT (entity, slug) DO UPDATE SET entity_id = excluded.entity_id, created_at = excluded.created_at'
            )->execute([$entity, $old, $id, now()]);
        }
    }
}

if (!function_exists('slug_former_owner')) {
    /** The record that used to live at $slug, if any. */
    function slug_former_owner(string $entity, string $slug): ?int
    {
        $stmt = db()->prepare('SELECT entity_id FROM slug_history WHERE entity = ? AND slug = ?');
        $stmt->execute([$entity, $slug]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }
}

if (!function_exists('db_transaction')) {
    /** Run $work so that either all of its writes happen or none does. */
    function db_transaction(callable $work): mixed
    {
        // IMMEDIATE takes the write lock up front: a transaction that starts by
        // reading cannot always be upgraded, and fails at once instead of waiting.
        db()->exec('BEGIN IMMEDIATE');
        try {
            $result = $work();
            db()->exec('COMMIT');

            return $result;
        } catch (Throwable $e) {
            db()->exec('ROLLBACK');
            throw $e;
        }
    }
}

if (!function_exists('housekeeping')) {
    /**
     * Forget what is no longer needed, at most once a day: the hashed address
     * on enquiries after 30 days, and finished throttle windows. Enquiries
     * themselves are never deleted automatically.
     * Runs from the admin panel and from bin/backup.php.
     */
    function housekeeping(): void
    {
        if (setting('housekeeping_on') === date('Y-m-d')) {
            return;
        }

        db()->prepare("UPDATE enquiries SET ip_hash = '' WHERE ip_hash <> '' AND created_at < ?")
            ->execute([date('Y-m-d H:i:s', strtotime('-30 days'))]);
        $old = db()->prepare('DELETE FROM rate_limits WHERE window_start < ?');
        $old->bindValue(1, time() - 86400, PDO::PARAM_INT);
        $old->execute();

        setting_put('housekeeping_on', date('Y-m-d'));
    }
}
