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
const DB_SCHEMA_VERSION = 2;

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
                author       TEXT    NOT NULL DEFAULT 'JP Consulting Co',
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

if (!function_exists('slugify')) {
    function slugify(string $value): string
    {
        $slug = strtolower(trim($value));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';

        return trim($slug, '-') ?: 'item';
    }
}
