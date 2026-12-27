<?php
/**
 * District landing pages.
 *
 * These exist because the filtered register (/for-sale?district=limassol)
 * canonicalises away to /for-sale, which left the most valuable search of all —
 * "property for sale in Limassol" — with nowhere to land. A location page is a
 * filter view promoted to a real page, and it only earns that promotion by
 * carrying copy that could not have been written about anywhere else.
 *
 * The editorial text is stored and edited in the admin panel; every number on
 * the page is computed from the live register, so nothing goes stale.
 */

declare(strict_types=1);

if (!function_exists('locations_published')) {
    function locations_published(): array
    {
        return apply_translations('location', db()
            ->query("SELECT * FROM locations WHERE status = 'published' ORDER BY sort_order, title")
            ->fetchAll());
    }
}

if (!function_exists('locations_all')) {
    function locations_all(): array
    {
        return db()->query('SELECT * FROM locations ORDER BY sort_order, title')->fetchAll();
    }
}

if (!function_exists('location_find')) {
    function location_find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM locations WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }
}

if (!function_exists('location_find_by_slug')) {
    function location_find_by_slug(string $slug): ?array
    {
        $stmt = db()->prepare("SELECT * FROM locations WHERE slug = ? AND status = 'published'");
        $stmt->execute([$slug]);
        $row = $stmt->fetch();

        return $row ? apply_translation('location', $row) : null;
    }
}

if (!function_exists('location_stats')) {
    /**
     * The figures shown on a district page, read from the register rather than
     * typed in — so they cannot drift out of date as stock turns over.
     *
     * 'total' and 'to_rent' are what is on the market (property_on_market_sql).
     * The prices are asking prices: not those of sold or reserved homes, and
     * 0 when no listing gives one.
     */
    function location_stats(string $district): array
    {
        $stmt = db()->prepare(
            "SELECT COUNT(*) AS total,
                    MIN(asking) AS low,
                    MAX(asking) AS high,
                    AVG(CASE WHEN covered > 0 THEN asking * 1.0 / covered END) AS per_m2
             FROM (SELECT covered, CASE WHEN status = 'published' AND price > 0 THEN price END AS asking
                   FROM properties
                   WHERE district = ? AND intent = 'sale' AND " . property_on_market_sql() . ')'
        );
        $stmt->execute([$district]);
        $row = $stmt->fetch() ?: [];

        $rent = db()->prepare(
            "SELECT COUNT(*) FROM properties WHERE district = ? AND intent = 'rent' AND " . property_on_market_sql()
        );
        $rent->execute([$district]);

        return [
            'total'   => (int) ($row['total'] ?? 0),
            'low'     => (int) ($row['low'] ?? 0),
            'high'    => (int) ($row['high'] ?? 0),
            'per_m2'  => (int) round((float) ($row['per_m2'] ?? 0)),
            'to_rent' => (int) $rent->fetchColumn(),
        ];
    }
}

if (!function_exists('location_area_counts')) {
    /**
     * Areas within the district that actually have stock, most first.
     * Areas with nothing in them are left out — an empty link is a dead end.
     */
    function location_area_counts(string $district): array
    {
        $stmt = db()->prepare(
            "SELECT area, COUNT(*) AS total
             FROM properties
             WHERE district = ? AND intent = 'sale' AND " . property_on_market_sql() . "
             GROUP BY area
             ORDER BY total DESC, area"
        );
        $stmt->execute([$district]);

        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $rows[] = [
                'area'  => $row['area'],
                'label' => property_area_label($district, (string) $row['area']),
                'total' => (int) $row['total'],
            ];
        }

        return $rows;
    }
}

if (!function_exists('locations_ensure')) {
    /** An empty draft for every district that has no guide yet, to be written. */
    function locations_ensure(): void
    {
        $have  = db()->query('SELECT district FROM locations')->fetchAll(PDO::FETCH_COLUMN);
        $order = 0;
        foreach ((require __DIR__ . '/../data/search.php')['districts'] as $key => $district) {
            $order++;
            if (in_array($key, $have, true)) {
                continue;
            }
            db()->prepare(
                "INSERT OR IGNORE INTO locations (district, slug, title, status, sort_order, created_at, updated_at)
                 VALUES (?, ?, ?, 'draft', ?, ?, ?)"
            )->execute([$key, $key, 'Property for sale in ' . $district['label'], $order, now(), now()]);
        }
    }
}

if (!function_exists('location_save')) {
    function location_save(array $data, ?int $id = null): int
    {
        $columns = ['district', 'slug', 'title', 'intro', 'body', 'image', 'meta_description', 'status', 'sort_order'];

        $row = [];
        foreach ($columns as $column) {
            $row[$column] = $data[$column] ?? '';
        }

        if ($id === null) {
            $row['created_at'] = now();
            $row['updated_at'] = now();

            $names = array_keys($row);
            $stmt  = db()->prepare(
                'INSERT INTO locations (' . implode(', ', $names) . ')
                 VALUES (' . implode(', ', array_map(static fn ($n) => ':' . $n, $names)) . ')'
            );
            $stmt->execute(array_combine(array_map(static fn ($n) => ':' . $n, $names), array_values($row)));

            return (int) db()->lastInsertId();
        }

        $row['updated_at'] = now();
        $assignments = implode(', ', array_map(static fn ($n) => "$n = :$n", array_keys($row)));

        $stmt = db()->prepare("UPDATE locations SET $assignments WHERE id = :id");
        $stmt->execute(array_merge(
            array_combine(array_map(static fn ($n) => ':' . $n, array_keys($row)), array_values($row)),
            [':id' => $id]
        ));

        return $id;
    }
}
