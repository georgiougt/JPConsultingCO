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
        $row['lat']    = is_numeric($row['lat'] ?? null) ? (float) $row['lat'] : null;
        $row['lng']    = is_numeric($row['lng'] ?? null) ? (float) $row['lng'] : null;

        $vocab            = property_vocabulary();
        $row['area_label']     = property_area_label($row['district'], $row['area']);
        $row['district_label'] = $vocab['districts'][$row['district']]['label'] ?? ucfirst((string) $row['district']);
        // "Villa" says more than "House"; without a kind the type has to do.
        $row['type_label']     = $vocab['subtypes'][$row['type']][$row['subtype'] ?? '']
            ?? $vocab['types'][$row['type']] ?? ucfirst((string) $row['type']);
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

if (!function_exists('area_sort_key')) {
    /** Alphabetical order that does not put accented capitals (Άγιος) last. */
    function area_sort_key(string $name): string
    {
        return strtr(mb_strtolower($name, 'UTF-8'), [
            'ά' => 'α', 'έ' => 'ε', 'ή' => 'η', 'ί' => 'ι', 'ϊ' => 'ι', 'ΐ' => 'ι', 'ό' => 'ο',
            'ύ' => 'υ', 'ϋ' => 'υ', 'ΰ' => 'υ', 'ώ' => 'ω', 'ς' => 'σ', 'ё' => 'е',
        ]);
    }
}

if (!function_exists('property_vocabulary')) {
    /**
     * The search vocabulary, with every label in the current language.
     *
     * data/search.php stays the single source of the STRUCTURE — which
     * districts and types exist, the price ladder. Only the human-readable
     * labels are overlaid from the translation catalogue. A label with no
     * translation falls back to English rather than disappearing. The areas
     * carry their names in all three languages, in data/areas.php.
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
            // Areas have their own file, in this order of languages.
            $at    = ['en' => 0, 'el' => 1, 'ru' => 2][$locale] ?? 0;
            $names = array_map(static fn (array $area): string => $area[$at] ?? $area[0], $district['areas']);
            uasort($names, static fn (string $a, string $b): int => area_sort_key($a) <=> area_sort_key($b));
            $vocab['districts'][$key]['areas'] = $names;
        }
        foreach ($vocab['subtypes'] as $type => $kinds) {
            foreach (array_keys($kinds) as $key) {
                $vocab['subtypes'][$type][$key] = t('subtype.' . $key);
            }
        }
        foreach (array_keys($vocab['zonings']) as $key) {
            $vocab['zonings'][$key] = t('zoning.' . $key);
        }
        $vocab['bedrooms']['studio'] = t('search.studio');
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
    /** Sale prices are absolute; rents are monthly; 0 is "price on application". */
    function property_price_label(array $property): string
    {
        if ((int) $property['price'] <= 0) {
            return t('card.poa');
        }

        return $property['intent'] === 'rent'
            ? euro((int) $property['price']) . t('card.per_month')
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
        // ?district[]=x reaches us as an array: not a value, so not a filter.
        $str = static fn (string $key): ?string => input_string($query, $key) ?: null;
        $int = static fn (string $key): ?int => $str($key) !== null ? (int) $str($key) : null;

        // Filters that take several answers arrive as area[]=a&area[]=b; links
        // may carry a single plain value.
        $list = static function (string $key, array $known) use ($query): array {
            $given = $query[$key] ?? [];
            $given = array_filter(is_array($given) ? $given : [$given], 'is_string');

            return array_values(array_unique(array_filter(
                $given,
                static fn (string $value): bool => isset($known[$value])
            )));
        };

        $vocab   = property_vocabulary();
        $type    = $str('type');
        $subtype = $list('subtype', array_merge(...array_values($vocab['subtypes'])));
        // Links from when these were types of their own.
        $former = ['villa' => 'house', 'estate' => 'house', 'penthouse' => 'apartment', 'marina' => 'apartment'];
        if (isset($former[$type])) {
            $subtype = [$type];
            $type    = $former[$type];
        }
        // Kinds of another type, and zones of a house, would find nothing.
        if ($type !== null) {
            $subtype = array_values(array_filter(
                $subtype,
                static fn (string $kind): bool => isset($vocab['subtypes'][$type][$kind])
            ));
        }

        return [
            'intent'      => $str('intent'),
            'district'    => $list('district', $vocab['districts']),
            'area'        => $list('area', array_merge(...array_column($vocab['districts'], 'areas'))),
            'type'        => $type,
            'subtype'     => $subtype,
            'zoning'      => in_array($type, [null, 'plot'], true) ? $list('zoning', $vocab['zonings']) : [],
            'bedrooms'    => $str('bedrooms') === 'studio' ? 'studio' : $int('bedrooms'),
            'price_min'   => $int('price_min'),
            'price_max'   => $int('price_max'),
            'reference'   => $str('reference'),
            'year_min'    => $int('year_min'),
            'year_max'    => $int('year_max'),
            'covered_min' => $int('covered_min'),
            'covered_max' => $int('covered_max'),
            'plot_min'    => $int('plot_min'),
            'plot_max'    => $int('plot_max'),
            'condition'   => array_values(array_diff($list('condition', $vocab['conditions']), ['any'])),
            'sort'        => $str('sort') ?? 'newest',
            'page'        => max(1, $int('page') ?? 1),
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

        foreach (['intent', 'type'] as $key) {
            if (!empty($f[$key])) {
                $where[]         = "$key = :$key";
                $params[":$key"] = $f[$key];
            }
        }

        // "$column is one of these", with a placeholder for each.
        $oneOf = static function (string $column, array $values) use (&$params): string {
            $names = [];
            foreach (array_values($values) as $i => $value) {
                $names[]                  = ":{$column}_$i";
                $params[":{$column}_$i"] = $value;
            }

            return "$column IN (" . implode(', ', $names) . ')';
        };
        foreach (['subtype', 'zoning', 'condition'] as $key) {
            if (!empty($f[$key])) {
                $where[] = $oneOf($key, (array) $f[$key]);
            }
        }

        // Areas narrow their own district only: Limassol Marina with all of
        // Paphos means exactly that, not the marina alone.
        $areas = (array) ($f['area'] ?? []);
        $whole = array_filter(
            (array) ($f['district'] ?? []),
            static fn (string $district): bool => !array_intersect(
                $areas,
                array_keys(property_vocabulary()['districts'][$district]['areas'] ?? [])
            )
        );
        $places = array_filter([
            $areas ? $oneOf('area', $areas) : '',
            $whole ? $oneOf('district', $whole) : '',
        ]);
        if ($places) {
            $where[] = '(' . implode(' OR ', $places) . ')';
        }

        if (($f['bedrooms'] ?? null) === 'studio') {
            $where[] = "beds = 0 AND type = 'apartment'";
        } elseif (!empty($f['bedrooms'])) {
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
                // 0 stands for "not given", which is not the same as small.
                $where[]                   = "$column BETWEEN 1 AND :{$key}_max";
                $params[":{$key}_max"]     = (int) $f[$key . '_max'];
            }
        }

        if (!empty($f['reference'])) {
            $where[] = 'id IN (' . implode(', ', property_ids_matching((string) $f['reference'])) . ')';
        }

        if (!empty($f['status'])) {
            $where[]           = 'status = :status';
            $params[':status'] = $f['status'];
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }
}

if (!function_exists('property_ids_matching')) {
    /**
     * Listings whose reference or title, in any language, contains $text.
     *
     * Compared in PHP because SQLite's LIKE knows upper and lower case only
     * for English letters, and because "rem 1042" has to find REM-1042.
     *
     * @return array<int, int>
     */
    function property_ids_matching(string $text): array
    {
        $needle = search_key($text);
        if ($needle === '') {
            return [];
        }

        $rows = db()->query(
            "SELECT id, ref, title FROM properties
             UNION ALL
             SELECT entity_id, '', value FROM translations WHERE entity = 'property' AND field = 'title'"
        )->fetchAll();

        $ids = [];
        foreach ($rows as $row) {
            if (str_contains(search_key($row['ref']), $needle) || str_contains(search_key($row['title']), $needle)) {
                $ids[(int) $row['id']] = (int) $row['id'];
            }
        }

        return array_values($ids);
    }
}

if (!function_exists('property_find_by_reference')) {
    /**
     * The public listing a typed reference means: "REM-1042", "rem1042" or just
     * "1042" when only one listing has that number. Null for anything else.
     */
    function property_find_by_reference(string $text): ?array
    {
        $typed = search_key($text);
        if ($typed === '') {
            return null;
        }

        $exact  = [];
        $number = [];
        foreach (db()->query("SELECT * FROM properties WHERE status <> 'draft'")->fetchAll() as $row) {
            $ref = search_key($row['ref']);
            if ($ref === $typed) {
                $exact[] = $row;
            } elseif (ctype_digit($typed) && ltrim(preg_replace('/\D+/', '', $ref) ?? '', '0') === ltrim($typed, '0')) {
                $number[] = $row;
            }
        }
        $found = $exact ?: $number;

        return count($found) === 1 ? property_hydrate($found[0]) : null;
    }
}

if (!function_exists('property_on_market_sql')) {
    /**
     * What counts as "for sale" or "to rent" wherever a number is shown. An
     * accepted offer can still fall through; sold and let listings stay on the
     * site as a record, but no total includes them.
     */
    function property_on_market_sql(): string
    {
        return "status IN ('published', 'under-offer')";
    }
}

if (!function_exists('property_order')) {
    /** Listings without a price sort after those with one, either way round. */
    function property_order(?string $sort, bool $soldLast = true): string
    {
        return 'ORDER BY ' . ($soldLast ? "(status IN ('sold', 'let')), " : '') . match ($sort) {
            'price-asc'  => '(price = 0), price ASC, id DESC',
            'price-desc' => 'price DESC, id DESC',
            'beds-desc'  => 'beds DESC, price DESC, id DESC',
            'oldest'     => 'created_at ASC, id ASC',
            default      => 'featured DESC, created_at DESC, id DESC',
        };
    }
}

if (!function_exists('properties_search')) {
    /**
     * Filtered, sorted, paginated listings.
     *
     * On the public site sold and let listings are among the items, last, but
     * not in 'total': the heading says how many are for sale.
     * Returns ['items' => [...], 'total' => int, 'pages' => int, 'page' => int].
     */
    function properties_search(array $filters, int $perPage = 9, bool $publicOnly = true): array
    {
        [$where, $params] = property_where($filters, $publicOnly);

        $countStmt = db()->prepare(
            'SELECT COUNT(*) AS shown, COALESCE(SUM(' . property_on_market_sql() . "), 0) AS listed FROM properties $where"
        );
        $countStmt->execute($params);
        $count = $countStmt->fetch();
        $total = (int) ($publicOnly ? $count['listed'] : $count['shown']);

        $pages  = max(1, (int) ceil((int) $count['shown'] / $perPage));
        $page   = min(max(1, (int) ($filters['page'] ?? 1)), $pages);
        $offset = ($page - 1) * $perPage;

        $order = property_order($filters['sort'] ?? null, $publicOnly);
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
        $stmt = db()->prepare('SELECT * FROM properties WHERE slug = ? OR ref = ? ORDER BY (slug = ?) DESC LIMIT 1');
        $stmt->execute([$slug, strtoupper($slug), $slug]);
        $row = $stmt->fetch();
        if ($row) {
            return property_hydrate($row);
        }

        // Renamed since: the page notices the difference and redirects.
        $id = slug_former_owner('property', $slug);

        return $id !== null ? property_find($id) : null;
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
            'badges', 'blurb', 'description', 'image', 'featured', 'subtype', 'zoning', 'lat', 'lng', 'map_mode',
            'video', 'video_poster',
        ];

        $row = [];
        foreach ($columns as $column) {
            $row[$column] = $data[$column] ?? null;
        }
        foreach (['subtype', 'zoning', 'video', 'video_poster'] as $column) {
            $row[$column] ??= '';
        }
        $row['map_mode'] ??= 'off';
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

        $old = db()->prepare('SELECT slug FROM properties WHERE id = ?');
        $old->execute([$id]);
        slug_changed('property', $id, (string) $old->fetchColumn(), (string) $row['slug']);
        $old->closeCursor();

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
    /** Remove a listing with its photographs, translations and old addresses. */
    function property_delete(int $id): void
    {
        $property = property_find($id);
        if (!$property) {
            return;
        }
        $photos = array_merge(property_images($property), [$property['video'], $property['video_poster']]);

        // property_images rows go with the listing (ON DELETE CASCADE).
        db()->prepare('DELETE FROM properties WHERE id = ?')->execute([$id]);
        db()->prepare("DELETE FROM slug_history WHERE entity = 'property' AND entity_id = ?")->execute([$id]);
        translation_delete_for('property', $id);

        upload_discard($photos);
    }
}

if (!function_exists('property_images')) {
    /**
     * Every photograph of a listing, cover first, as stored image references
     * for image_url(). The cover is also kept in properties.image, which is
     * all that cards need; a listing from before the gallery has only that.
     *
     * @return array<int, string>
     */
    function property_images(array $property): array
    {
        $stmt = db()->prepare('SELECT path FROM property_images WHERE property_id = ? ORDER BY sort_order, id');
        $stmt->execute([(int) ($property['id'] ?? 0)]);
        $paths = array_merge([(string) ($property['image'] ?? '')], $stmt->fetchAll(PDO::FETCH_COLUMN));

        return array_values(array_unique(array_filter($paths, static fn (string $p): bool => trim($p) !== '')));
    }
}

if (!function_exists('property_images_save')) {
    /** Replace a listing's gallery; the first of $paths becomes the cover. */
    function property_images_save(int $id, array $paths): void
    {
        db()->prepare('DELETE FROM property_images WHERE property_id = ?')->execute([$id]);
        $insert = db()->prepare('INSERT INTO property_images (property_id, path, sort_order) VALUES (?, ?, ?)');
        foreach (array_values($paths) as $order => $path) {
            $insert->execute([$id, $path, $order]);
        }

        db()->prepare('UPDATE properties SET image = ? WHERE id = ?')->execute([$paths[0] ?? '', $id]);
    }
}

if (!function_exists('property_map')) {
    /**
     * What the map of a listing may show, or null for no map.
     *
     * 'area' never gives the spot away: the point is moved to the nearest one of a
     * fixed grid of about 500 m, and the circle around it is wide enough to
     * hold the property. The page never contains the real coordinates.
     *
     * @return array{lat: float, lng: float, exact: bool, radius: int}|null
     */
    function property_map(array $property): ?array
    {
        $exact = $property['map_mode'] === 'exact';
        if ($property['lat'] === null || $property['lng'] === null || (!$exact && $property['map_mode'] !== 'area')) {
            return null;
        }
        $grid = static fn (float $degrees): float => round(round($degrees / 0.005) * 0.005, 3);

        return [
            'lat'    => $exact ? $property['lat'] : $grid($property['lat']),
            'lng'    => $exact ? $property['lng'] : $grid($property['lng']),
            'exact'  => $exact,
            'radius' => 500,
        ];
    }
}

if (!function_exists('coordinates_parse')) {
    /**
     * "34.7071, 33.0226" as Google Maps copies it, or a Google Maps link.
     * Null for anything that is not a place in Cyprus.
     *
     * @return array{0: float, 1: float}|null
     */
    function coordinates_parse(string $text): ?array
    {
        $number = '(-?\d{1,3}\.\d+)';
        // In a link, !3d…!4d… is the place itself and @… only the view of it.
        if (!preg_match("/!3d$number!4d$number/", $text, $m)
            && !preg_match("/@$number,$number/", $text, $m)
            && !preg_match("/[?&](?:q|query|ll)=$number(?:,|%2C)\s*$number/i", $text, $m)
            && !preg_match("/^\s*\(?$number\s*[,;\s]\s*$number\)?\s*$/", $text, $m)) {
            return null;
        }
        [$lat, $lng] = [round((float) $m[1], 6), round((float) $m[2], 6)];

        return $lat > 34.4 && $lat < 35.8 && $lng > 32.1 && $lng < 34.7 ? [$lat, $lng] : null;
    }
}

if (!function_exists('property_next_ref')) {
    /** Next free reference, such as REM-1043; the prefix is in src/config.php. */
    function property_next_ref(): string
    {
        $prefix = site('ref_prefix') . '-';
        $stmt   = db()->prepare(
            'SELECT COALESCE(MAX(CAST(SUBSTR(ref, :from) AS INTEGER)), 1000) FROM properties WHERE SUBSTR(ref, 1, :length) = :prefix'
        );
        $stmt->execute([':from' => strlen($prefix) + 1, ':length' => strlen($prefix), ':prefix' => $prefix]);

        return $prefix . str_pad((string) ((int) $stmt->fetchColumn() + 1), 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('property_unique_slug')) {
    /** $ref names the page when the title has no letters to make a slug of. */
    function property_unique_slug(string $title, ?int $ignoreId = null, string $ref = 'item'): string
    {
        return unique_slug('properties', 'property', $title, $ignoreId, $ref);
    }
}

if (!function_exists('property_counts')) {
    /** Tallies for the dashboard and the home page. */
    function property_counts(): array
    {
        $listed = property_on_market_sql();

        return [
            'total'     => (int) db()->query('SELECT COUNT(*) FROM properties')->fetchColumn(),
            'sale'      => (int) db()->query("SELECT COUNT(*) FROM properties WHERE intent = 'sale' AND $listed")->fetchColumn(),
            'rent'      => (int) db()->query("SELECT COUNT(*) FROM properties WHERE intent = 'rent' AND $listed")->fetchColumn(),
            'draft'     => (int) db()->query("SELECT COUNT(*) FROM properties WHERE status = 'draft'")->fetchColumn(),
        ];
    }
}
