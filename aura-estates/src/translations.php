<?php
/**
 * Translations of editorial content held in the database.
 *
 * The UI strings live in lang/*.php because they are the developer's to write.
 * A property description is the agency's, so it is stored, edited in the admin
 * and versioned with the record it belongs to.
 *
 * Nothing here machine-translates. An untranslated field falls back to the
 * English the agency wrote, and the page says so — a listing silently shown in
 * the wrong language reads as a broken site, whereas an honest note reads as a
 * site that has not got to this one yet.
 */

declare(strict_types=1);

if (!function_exists('translatable_fields')) {
    /**
     * Which fields of which record types can be translated.
     *
     * Keep this in step with the admin forms: a field added here without a
     * matching input is a column nobody can fill.
     */
    function translatable_fields(): array
    {
        return [
            'property' => ['title', 'blurb', 'description'],
            'post'     => ['title', 'excerpt', 'body'],
            'location' => ['title', 'intro', 'body', 'meta_description'],
        ];
    }
}

if (!function_exists('translatable_field_meta')) {
    /**
     * How each translatable field should be presented in the admin.
     *
     * 'rows' of 1 means a single-line input; anything higher is a textarea.
     * 'hint' repeats what the English field is for, because whoever is typing
     * the Russian may not be the person who wrote the English.
     */
    function translatable_field_meta(): array
    {
        return [
            'property' => [
                'title'       => ['label' => 'Title', 'rows' => 1, 'hint' => 'Shown as the listing heading and in the page title.'],
                'blurb'       => ['label' => 'One-line summary', 'rows' => 3, 'hint' => 'Appears on every card and as the meta description.'],
                'description' => ['label' => 'Full description', 'rows' => 12, 'hint' => 'Blank line between paragraphs.'],
            ],
            'post' => [
                'title'   => ['label' => 'Title', 'rows' => 1, 'hint' => 'The headline.'],
                'excerpt' => ['label' => 'Excerpt', 'rows' => 3, 'hint' => 'The standfirst, and the meta description.'],
                'body'    => ['label' => 'Body', 'rows' => 16, 'hint' => 'Blank line between paragraphs.'],
            ],
            'location' => [
                'title'            => ['label' => 'Title', 'rows' => 1, 'hint' => 'The page H1, e.g. "Property for sale in Limassol".'],
                'intro'            => ['label' => 'Intro', 'rows' => 3, 'hint' => 'The standfirst under the H1.'],
                'body'             => ['label' => 'Body', 'rows' => 16, 'hint' => 'The editorial half of the page.'],
                'meta_description' => ['label' => 'Meta description', 'rows' => 2, 'hint' => 'Under 160 characters.'],
            ],
        ];
    }
}

if (!function_exists('translations_save_request')) {
    /**
     * Persist the translation panel's fields from a submitted form.
     *
     * Reads $_POST['translations'][locale][field]. Called by each admin form
     * right after the record itself is saved, so a new record has an id.
     */
    function translations_save_request(string $entity, int $entityId, array $post): void
    {
        $submitted = $post['translations'] ?? null;
        if (!is_array($submitted)) {
            return;
        }

        foreach (translatable_fields()[$entity] ?? [] as $field) {
            foreach (array_keys(locales()) as $locale) {
                if ($locale === default_locale()) {
                    continue;
                }
                if (!isset($submitted[$locale]) || !is_array($submitted[$locale])) {
                    continue;
                }
                if (!array_key_exists($field, $submitted[$locale])) {
                    continue;
                }
                translation_save($entity, $entityId, $field, $locale, (string) $submitted[$locale][$field]);
            }
        }
    }
}

if (!function_exists('translations_for_form')) {
    /**
     * Current values for the panel: what was submitted (so a failed validation
     * does not discard typing), else what is stored.
     */
    function translations_for_form(string $entity, int $entityId, array $post): array
    {
        $values = [];

        foreach (array_keys(locales()) as $locale) {
            if ($locale === default_locale()) {
                continue;
            }
            $stored = $entityId > 0 ? translations_for($entity, $entityId, $locale) : [];
            foreach (translatable_fields()[$entity] ?? [] as $field) {
                $values[$locale][$field] = isset($post['translations'][$locale][$field])
                    ? (string) $post['translations'][$locale][$field]
                    : (string) ($stored[$field] ?? '');
            }
        }

        return $values;
    }
}

if (!function_exists('translations_for')) {
    /**
     * Every stored translation for one record in one locale.
     *
     * @return array<string, string> field => value
     */
    function translations_for(string $entity, int $entityId, string $locale): array
    {
        static $cache = [];
        $key = $entity . ':' . $entityId . ':' . $locale;

        if (isset($cache[$key])) {
            return $cache[$key];
        }

        $stmt = db()->prepare(
            'SELECT field, value FROM translations
              WHERE entity = ? AND entity_id = ? AND locale = ?'
        );
        $stmt->execute([$entity, $entityId, $locale]);

        $found = [];
        foreach ($stmt->fetchAll() as $row) {
            if (trim((string) $row['value']) !== '') {
                $found[$row['field']] = $row['value'];
            }
        }

        return $cache[$key] = $found;
    }
}

if (!function_exists('translations_bulk')) {
    /**
     * The same, for a whole page of records in one query.
     *
     * A register page renders nine listings; asking per listing would be nine
     * round trips per page, so the list screens preload through here.
     *
     * @param  array<int, int> $ids
     * @return array<int, array<string, string>> entity_id => [field => value]
     */
    function translations_bulk(string $entity, array $ids, string $locale): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = db()->prepare(
            "SELECT entity_id, field, value FROM translations
              WHERE entity = ? AND locale = ? AND entity_id IN ($placeholders)"
        );
        $stmt->execute(array_merge([$entity, $locale], $ids));

        $found = [];
        foreach ($stmt->fetchAll() as $row) {
            if (trim((string) $row['value']) !== '') {
                $found[(int) $row['entity_id']][$row['field']] = $row['value'];
            }
        }

        return $found;
    }
}

if (!function_exists('apply_translation')) {
    /**
     * Overlay a record's translated fields for the current locale.
     *
     * Sets `_untranslated` to the fields that fell back, so a template can show
     * the English-copy notice without asking again.
     *
     * @param array<string, string>|null $ready  preloaded row, to skip the query
     */
    function apply_translation(string $entity, array $row, ?array $ready = null): array
    {
        $locale = current_locale();
        $row['_untranslated'] = [];

        if ($locale === default_locale() || empty($row['id'])) {
            return $row;
        }

        $fields  = translatable_fields()[$entity] ?? [];
        $stored  = $ready ?? translations_for($entity, (int) $row['id'], $locale);

        foreach ($fields as $field) {
            if (!array_key_exists($field, $row)) {
                continue;
            }
            if (isset($stored[$field])) {
                $row[$field] = $stored[$field];
            } elseif (trim((string) $row[$field]) !== '') {
                $row['_untranslated'][] = $field;
            }
        }

        return $row;
    }
}

if (!function_exists('apply_translations')) {
    /**
     * Overlay a list of records in one query.
     *
     * @param array<int, array> $rows
     */
    function apply_translations(string $entity, array $rows): array
    {
        $locale = current_locale();
        if ($locale === default_locale() || !$rows) {
            foreach ($rows as $i => $row) {
                $rows[$i]['_untranslated'] = [];
            }

            return $rows;
        }

        $ready = translations_bulk($entity, array_column($rows, 'id'), $locale);

        foreach ($rows as $i => $row) {
            $rows[$i] = apply_translation($entity, $row, $ready[(int) ($row['id'] ?? 0)] ?? []);
        }

        return $rows;
    }
}

if (!function_exists('untranslated_locales')) {
    /**
     * The languages in which a page is still only English text.
     *
     * The one place that decides it: article.php marks such a page noindex, and
     * hreflang and the sitemap leave it out, so the three can never disagree.
     * The page itself stays reachable, with its notice, for a visitor.
     *
     * Only articles qualify. A property or district page in Russian or Greek
     * has translated facts, labels and headings whatever its description is in.
     *
     * @param  string $path  English canonical path, '/blog/<slug>'
     * @return array<int, string> locale codes
     */
    function untranslated_locales(string $path): array
    {
        static $cache = [];

        $path = '/' . trim(strtok($path, '?#') ?: '', '/');
        if (isset($cache[$path])) {
            return $cache[$path];
        }
        if (!preg_match('#^/blog/([^/]+)$#', $path, $m)) {
            return $cache[$path] = [];
        }

        $stmt = db()->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published'");
        $stmt->execute([$m[1]]);
        $post = $stmt->fetch();
        $stmt->closeCursor();
        if (!$post) {
            return $cache[$path] = [];
        }

        $missing = [];
        foreach (translation_progress('post', (int) $post['id'], $post) as $code => $progress) {
            if ($progress['done'] < $progress['total']) {
                $missing[] = $code;
            }
        }

        return $cache[$path] = $missing;
    }
}

if (!function_exists('fallback_lang')) {
    /**
     * ' lang="en"' for an element whose text fell back to English, else ''.
     *
     * Without it a screen reader reads the English aloud with Russian or Greek
     * pronunciation. Echo it inside the opening tag:
     * <h1<?= fallback_lang($post, 'title') ?>>.
     */
    function fallback_lang(array $record, string $field): string
    {
        return in_array($field, $record['_untranslated'] ?? [], true)
            ? ' lang="' . default_locale() . '"'
            : '';
    }
}

if (!function_exists('translation_save')) {
    /**
     * Store (or clear) one field in one language.
     *
     * An empty value deletes the row rather than storing a blank, so "no
     * translation" is one state in the database rather than two.
     */
    function translation_save(string $entity, int $entityId, string $field, string $locale, string $value): void
    {
        $allowed = translatable_fields()[$entity] ?? [];
        if (!in_array($field, $allowed, true) || !isset(locales()[$locale]) || $locale === default_locale()) {
            return;
        }

        if (trim($value) === '') {
            $stmt = db()->prepare(
                'DELETE FROM translations WHERE entity = ? AND entity_id = ? AND field = ? AND locale = ?'
            );
            $stmt->execute([$entity, $entityId, $field, $locale]);

            return;
        }

        $stmt = db()->prepare(
            'INSERT INTO translations (entity, entity_id, field, locale, value, updated_at)
             VALUES (:entity, :entity_id, :field, :locale, :value, :updated_at)
             ON CONFLICT (entity, entity_id, field, locale)
             DO UPDATE SET value = excluded.value, updated_at = excluded.updated_at'
        );
        $stmt->execute([
            ':entity'     => $entity,
            ':entity_id'  => $entityId,
            ':field'      => $field,
            ':locale'     => $locale,
            ':value'      => $value,
            ':updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}

if (!function_exists('translation_delete_for')) {
    /** Drop every translation of a record — called when the record is deleted. */
    function translation_delete_for(string $entity, int $entityId): void
    {
        $stmt = db()->prepare('DELETE FROM translations WHERE entity = ? AND entity_id = ?');
        $stmt->execute([$entity, $entityId]);
    }
}

if (!function_exists('translation_progress')) {
    /**
     * How much of one record is translated, per language — for the admin list.
     *
     * @return array<string, array{done: int, total: int}>
     */
    function translation_progress(string $entity, int $entityId, array $row): array
    {
        $fields   = translatable_fields()[$entity] ?? [];
        $progress = [];

        // Only fields that actually have English content count towards the
        // total; an empty optional field is not outstanding work.
        $expected = array_values(array_filter(
            $fields,
            static fn (string $f): bool => trim((string) ($row[$f] ?? '')) !== ''
        ));

        foreach (locales() as $code => $locale) {
            if ($code === default_locale()) {
                continue;
            }
            $stored = translations_for($entity, $entityId, $code);
            $done   = count(array_intersect($expected, array_keys($stored)));
            $progress[$code] = ['done' => $done, 'total' => count($expected)];
        }

        return $progress;
    }
}
