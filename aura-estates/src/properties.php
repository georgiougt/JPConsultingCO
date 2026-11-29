<?php
/**
 * Property repository.
 *
 * The only place that knows SQL for listings. Views receive plain arrays with
 * the same keys the old data/properties.php exposed, so partials did not change
 * shape when the array became a database.
 */

declare(strict_types=1);

if (!function_exists('property_hydrate')) {
    /** Decode the stored row into the shape the templates expect. */
    function property_hydrate(array $row, ?array $ready = null): array
    {
        // Translated title/blurb/description replace the English before any
        // label is derived from them.
        $row = apply_translation('property', $row, $ready);

        $row['badges'] = json_decode($row['badges'] ?? '[]', true) ?: [];
        $row['beds']   = (int) $row['beds'];
        $row['baths']  = (int) $row['baths'];
        $row['covered'] = (int) $row['covered'];
        $row['plot']   = (int) $row['plot'];
        $row['price']  = (int) $row['price'];
        $row['featured'] = (bool) $row['featured'];

        $vocab            = property_vocabulary();
        $row['area_label']     = property_area_label($row['district'], $row['area']);
        $row['district_label'] = $vocab['districts'][$row['district']]['label'] ?? ucfirst((string) $row['district']);
        $row['type_label']     = $vocab['types'][$row['type']] ?? ucfirst((string) $row['type']);
        $row['location']       = trim($row['area_label'] . ', ' . $row['district_label'], ', ');

        return $row;
    }
}

if (!function_exists('property_hydrate_all')) {
    /**
     * Hydrate a list, fetching all their translations in ONE query.
     *
     * array_map('property_hydrate', …) would ask the translations table once
     * per listing — nine extra queries on a register page, sixty on the admin
     * list. This preloads instead.
     *
     * @param array<int, array> $rows
     */
    function property_hydrate_all(array $rows): array
    {
        if (!$rows) {
            return [];
        }

        $ready = current_locale() === default_locale()
            ? []
            : translations_bulk('property', array_column($rows, 'id'), current_locale());

        return array_map(
            static fn (array $row): array => property_hydrate($row, $ready[(int) ($row['id'] ?? 0)] ?? []),
            $rows
        );
    }
}

if (!function_exists('property_vocabulary')) {
    /** The search vocabulary — districts, areas, types, ladders. */
    /**
     * The search vocabulary, with every label in the current language.
     *
     * data/search.php stays the single source of the STRUCTURE — which
     * districts exist, which areas sit under them, the price ladder. Only the
     * human-readable labels are overlaid from the translation catalogue, so
     * adding a district is still a one-file change and the three catalogues
     * simply gain a key. A label with no translation falls back to English
     * rather than disappearing.
     */
    function property_vocabulary(): array
    {
        static $cache = [];
        $locale = current_locale();

        if (isset($cache[$locale])) {
            return $cache[$locale];
        }

        $vocab = require __DIR__ . '/../data/search.php';

        foreach ($vocab['districts'] as $key => $district) {
            $vocab['districts'][$key]['label'] = t('district.' . $key);
            foreach (array_keys($district['areas']) as $area) {
                $vocab['districts'][$key]['areas'][$area] = t('area.' . $area);
            }
        }
        foreach (array_keys($vocab['types']) as $key) {
            $vocab['types'][$key] = t('type.' . $key);
        }
        foreach (array_keys($vocab['conditions']) as $key) {
            $vocab['conditions'][$key] = t('condition.' . $key);
        }
        foreach (array_keys($vocab['intents']) as $key) {
            $vocab['intents'][$key] = t('intent.' . $key);
        }

        return $cache[$locale] = $vocab;
    }
}

if (!function_exists('property_area_label')) {
    function property_area_label(string $district, string $area): string
    {
        $vocab = property_vocabulary();

        if (isset($vocab['districts'][$district]['areas'][$area])) {
            return $vocab['districts'][$district]['areas'][$area];
        }

        foreach ($vocab['districts'] as $entry) {
            if (isset($entry['areas'][$area])) {
                return $entry['areas'][$area];
            }
        }

        return ucfirst(str_replace('-', ' ', $area));
    }
}

if (!function_exists('property_price_label')) {
    /** Sale prices are absolute; rents are monthly. */
    function property_price_label(array $property): string
    {
        return $property['intent'] === 'rent'
            ? euro((int) $property['price']) . '/mo'
            : euro((int) $property['price']);
    }
}

if (!function_exists('property_status_labels')) {
    function property_status_labels(): array
    {
        return [
            'draft'        => t('status.draft'),
            'published'    => t('status.published'),
            'under-offer'  => t('status.under-offer'),
            'sold'         => t('status.sold'),
            'let'          => t('status.let'),
        ];
    }
}

if (!function_exists('property_filters_from_request')) {
    /**
     * Normalise the GET parameters the search bar submits.
     * Unknown keys are ignored; every value is cast before it reaches SQL.
     */
    function property_filters_from_request(array $query): array
    {
        $int = static fn (string $key): ?int =>
            isset($query[$key]) && $query[$key] !== '' ? (int) $query[$key] : null;

        $str = static fn (string $key): ?string =>
            isset($query[$key]) && trim((string) $query[$key]) !== '' ? trim((string) $query[$key]) : null;

        return [
            'intent'      => $str('intent'),
            'district'    => $str('district'),
            'area'        => $str('area'),
            'type'        => $str('type'),
            'bedrooms'    => $int('bedrooms'),
            'price_min'   => $int('price_min'),
            'price_max'   => $int('price_max'),
            'reference'   => $str('reference'),
            'year_min'    => $int('year_min'),
            'year_max'    => $int('year_max'),
            'covered_min' => $int('covered_min'),
            'covered_max' => $int('covered_max'),
            'plot_min'    => $int('plot_min'),
            'plot_max'    => $int('plot_max'),
            'condition'   => $str('condition'),
            'sort'        => $str('sort') ?? 'newest',
            'page'        => max(1, (int) ($query['page'] ?? 1)),
        ];
    }
}

if (!function_exists('property_where')) {
    /** Build the shared WHERE clause + bindings from normalised filters. */
    function property_where(array $f, bool $publicOnly = true): array
    {
        $where  = [];
        $params = [];

        if ($publicOnly) {
            $where[] = "status <> 'draft'";
        }

        $simple = [
            'intent'   => 'intent',
            'district' => 'district',
            'area'     => 'area',
            'type'     => 'type',
        ];
        foreach ($simple as $key => $column) {
            if (!empty($f[$key])) {
                $where[]            = "$column = :$key";
                $params[":$key"]    = $f[$key];
            }
        }

        if (!empty($f['condition']) && $f['condition'] !== 'any') {
            $where[]             = 'condition = :condition';
            $params[':condition'] = $f['condition'];
        }

        if (!empty($f['bedrooms'])) {
            $where[]           = 'beds >= :bedrooms';
            $params[':bedrooms'] = (int) $f['bedrooms'];
        }

        $ranges = [
            'price'   => 'price',
            'year'    => 'year_built',
            'covered' => 'covered',
            'plot'    => 'plot',
        ];
        foreach ($ranges as $key => $column) {
            if (!empty($f[$key . '_min'])) {
                $where[]                   = "$column >= :{$key}_min";
                $params[":{$key}_min"]     = (int) $f[$key . '_min'];
            }
            if (!empty($f[$key . '_max'])) {
                $where[]                   = "$column <= :{$key}_max";
                $params[":{$key}_max"]     = (int) $f[$key . '_max'];
            }
        }

        if (!empty($f['reference'])) {
            $where[]            = '(ref LIKE :reference OR title LIKE :reference)';
            $params[':reference'] = '%' . $f['reference'] . '%';
        }

        if (!empty($f['status'])) {
            $where[]           = 'status = :status';
            $params[':status'] = $f['status'];
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }
}

if (!function_exists('property_order')) {
    function property_order(?string $sort): string
    {
        return match ($sort) {
            'price-asc'  => 'ORDER BY price ASC',
            'price-desc' => 'ORDER BY price DESC',
            'beds-desc'  => 'ORDER BY beds DESC, price DESC',
            'oldest'     => 'ORDER BY created_at ASC',
            default      => 'ORDER BY featured DESC, created_at DESC',
        };
    }
}

if (!function_exists('properties_search')) {
    /**
     * Filtered, sorted, paginated listings.
     * Returns ['items' => [...], 'total' => int, 'pages' => int, 'page' => int].
     */
    function properties_search(array $filters, int $perPage = 9, bool $publicOnly = true): array
    {
        [$where, $params] = property_where($filters, $publicOnly);

        $countStmt = db()->prepare("SELECT COUNT(*) FROM properties $where");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $pages  = max(1, (int) ceil($total / $perPage));
        $page   = min(max(1, (int) ($filters['page'] ?? 1)), $pages);
        $offset = ($page - 1) * $perPage;

        $order = property_order($filters['sort'] ?? null);
        $stmt  = db()->prepare("SELECT * FROM properties $where $order LIMIT $perPage OFFSET $offset");
        $stmt->execute($params);

        return [
            'items' => property_hydrate_all($stmt->fetchAll()),
            'total' => $total,
            'pages' => $pages,
            'page'  => $page,
        ];
    }
}

if (!function_exists('properties_featured')) {
    function properties_featured(int $limit = 6): array
    {
        $stmt = db()->prepare(
            "SELECT * FROM properties
             WHERE status = 'published'
             ORDER BY featured DESC, price DESC
             LIMIT $limit"
        );
        $stmt->execute();

        return property_hydrate_all($stmt->fetchAll());
    }
}

if (!function_exists('property_find')) {
    function property_find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM properties WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? property_hydrate($row) : null;
    }
}

if (!function_exists('property_find_by_slug')) {
    function property_find_by_slug(string $slug): ?array
    {
        $stmt = db()->prepare('SELECT * FROM properties WHERE slug = ? OR ref = ?');
        $stmt->execute([$slug, strtoupper($slug)]);
        $row = $stmt->fetch();

        return $row ? property_hydrate($row) : null;
    }
}

if (!function_exists('property_similar')) {
    /** Same district, same intent, excluding the property itself. */
    function property_similar(array $property, int $limit = 3): array
    {
        $stmt = db()->prepare(
            "SELECT * FROM properties
             WHERE id <> :id AND status = 'published' AND intent = :intent
             ORDER BY (district = :district) DESC, ABS(price - :price) ASC
             LIMIT $limit"
        );
        $stmt->execute([
            ':id'       => $property['id'],
            ':intent'   => $property['intent'],
            ':district' => $property['district'],
            ':price'    => $property['price'],
        ]);

        return property_hydrate_all($stmt->fetchAll());
    }
}

if (!function_exists('property_save')) {
    /**
     * Insert or update. $data uses column names; $id null inserts.
     * Returns the property id.
     */
    function property_save(array $data, ?int $id = null): int
    {
        $columns = [
            'ref', 'slug', 'title', 'intent', 'status', 'district', 'area', 'type',
            'price', 'beds', 'baths', 'covered', 'plot', 'year_built', 'condition',
            'badges', 'blurb', 'description', 'image', 'featured',
        ];

        $row = [];
        foreach ($columns as $column) {
            $row[$column] = $data[$column] ?? null;
        }
        $row['badges'] = is_array($row['badges'])
            ? json_encode(array_values(array_filter($row['badges'])))
            : ($row['badges'] ?: '[]');

        if ($id === null) {
            $row['created_at'] = now();
            $row['updated_at'] = now();

            $names        = array_keys($row);
            $placeholders = array_map(static fn ($n) => ':' . $n, $names);

            $stmt = db()->prepare(
                'INSERT INTO properties (' . implode(', ', $names) . ')
                 VALUES (' . implode(', ', $placeholders) . ')'
            );
            $stmt->execute(array_combine($placeholders, array_values($row)));

            return (int) db()->lastInsertId();
        }

        $row['updated_at'] = now();
        $assignments = implode(', ', array_map(static fn ($n) => "$n = :$n", array_keys($row)));

        $stmt = db()->prepare("UPDATE properties SET $assignments WHERE id = :id");
        $stmt->execute(array_merge(
            array_combine(array_map(static fn ($n) => ':' . $n, array_keys($row)), array_values($row)),
            [':id' => $id]
        ));

        return $id;
    }
}

if (!function_exists('property_delete')) {
    function property_delete(int $id): void
    {
        $stmt = db()->prepare('DELETE FROM properties WHERE id = ?');
        $stmt->execute([$id]);
    }
}

if (!function_exists('property_next_ref')) {
    /** Next free JP-#### reference. */
    function property_next_ref(): string
    {
        $max = (int) db()->query(
            "SELECT COALESCE(MAX(CAST(SUBSTR(ref, 4) AS INTEGER)), 1000) FROM properties WHERE ref LIKE 'JP-%'"
        )->fetchColumn();

        return 'JP-' . str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('property_unique_slug')) {
    function property_unique_slug(string $title, ?int $ignoreId = null): string
    {
        $base = slugify($title);
        $slug = $base;
        $n    = 2;

        while (true) {
            $stmt = db()->prepare('SELECT id FROM properties WHERE slug = ? AND id IS NOT ?');
            $stmt->execute([$slug, $ignoreId]);
            if (!$stmt->fetchColumn()) {
                return $slug;
            }
            $slug = $base . '-' . $n++;
        }
    }
}

if (!function_exists('property_counts')) {
    /** Dashboard tallies. */
    function property_counts(): array
    {
        return [
            'total'     => (int) db()->query('SELECT COUNT(*) FROM properties')->fetchColumn(),
            'sale'      => (int) db()->query("SELECT COUNT(*) FROM properties WHERE intent = 'sale' AND status = 'published'")->fetchColumn(),
            'rent'      => (int) db()->query("SELECT COUNT(*) FROM properties WHERE intent = 'rent' AND status = 'published'")->fetchColumn(),
            'draft'     => (int) db()->query("SELECT COUNT(*) FROM properties WHERE status = 'draft'")->fetchColumn(),
        ];
    }
}
