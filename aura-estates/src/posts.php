<?php
/** Blog repository — market updates and insight articles. */

declare(strict_types=1);

if (!function_exists('posts_published')) {
    function posts_published(int $limit = 0, ?string $category = null): array
    {
        $sql    = "SELECT * FROM posts WHERE status = 'published'";
        $params = [];

        if ($category !== null && $category !== '' && $category !== 'all') {
            $sql              .= ' AND category = :category';
            $params[':category'] = $category;
        }

        $sql .= ' ORDER BY published_at DESC';
        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit;
        }

        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return apply_translations('post', $stmt->fetchAll());
    }
}

if (!function_exists('posts_all')) {
    function posts_all(): array
    {
        return db()->query('SELECT * FROM posts ORDER BY published_at DESC')->fetchAll();
    }
}

if (!function_exists('post_find')) {
    function post_find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM posts WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }
}

if (!function_exists('post_find_by_slug')) {
    function post_find_by_slug(string $slug): ?array
    {
        $stmt = db()->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published'");
        $stmt->execute([$slug]);

        $row = $stmt->fetch();

        return $row ? apply_translation('post', $row) : null;
    }
}

if (!function_exists('post_categories')) {
    function post_categories(): array
    {
        return db()
            ->query("SELECT DISTINCT category FROM posts WHERE status = 'published' ORDER BY category")
            ->fetchAll(PDO::FETCH_COLUMN);
    }
}

if (!function_exists('post_save')) {
    function post_save(array $data, ?int $id = null): int
    {
        $columns = ['slug', 'title', 'category', 'excerpt', 'body', 'image', 'author', 'status', 'published_at'];

        $row = [];
        foreach ($columns as $column) {
            $row[$column] = $data[$column] ?? '';
        }

        if ($id === null) {
            $row['created_at'] = now();
            $row['updated_at'] = now();

            $names = array_keys($row);
            $stmt  = db()->prepare(
                'INSERT INTO posts (' . implode(', ', $names) . ')
                 VALUES (' . implode(', ', array_map(static fn ($n) => ':' . $n, $names)) . ')'
            );
            $stmt->execute(array_combine(array_map(static fn ($n) => ':' . $n, $names), array_values($row)));

            return (int) db()->lastInsertId();
        }

        $row['updated_at'] = now();
        $assignments = implode(', ', array_map(static fn ($n) => "$n = :$n", array_keys($row)));

        $stmt = db()->prepare("UPDATE posts SET $assignments WHERE id = :id");
        $stmt->execute(array_merge(
            array_combine(array_map(static fn ($n) => ':' . $n, array_keys($row)), array_values($row)),
            [':id' => $id]
        ));

        return $id;
    }
}

if (!function_exists('post_delete')) {
    function post_delete(int $id): void
    {
        $stmt = db()->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([$id]);
    }
}

if (!function_exists('post_unique_slug')) {
    function post_unique_slug(string $title, ?int $ignoreId = null): string
    {
        $base = slugify($title);
        $slug = $base;
        $n    = 2;

        while (true) {
            $stmt = db()->prepare('SELECT id FROM posts WHERE slug = ? AND id IS NOT ?');
            $stmt->execute([$slug, $ignoreId]);
            if (!$stmt->fetchColumn()) {
                return $slug;
            }
            $slug = $base . '-' . $n++;
        }
    }
}

if (!function_exists('post_body_html')) {
    /**
     * Render the stored article body.
     * Plain text in, escaped HTML out — blank lines become paragraphs and a
     * line starting with '## ' becomes a subheading. No raw HTML is honoured,
     * so an editor cannot inject markup through the admin panel.
     */
    function post_body_html(string $body): string
    {
        $html   = '';
        $blocks = preg_split("/\n\s*\n/", trim($body)) ?: [];

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            if (str_starts_with($block, '## ')) {
                $html .= '<h2 class="mt-12 font-display text-2xl font-medium text-stone-900 sm:text-3xl">'
                    . e(substr($block, 3)) . '</h2>';
                continue;
            }

            if (str_starts_with($block, '> ')) {
                $html .= '<blockquote class="my-10 border-l-2 border-brand-600 pl-6 font-display text-xl italic leading-relaxed text-stone-800">'
                    . e(substr($block, 2)) . '</blockquote>';
                continue;
            }

            $html .= '<p class="mt-6 text-base leading-relaxed text-stone-700">'
                . nl2br(e($block)) . '</p>';
        }

        return $html;
    }
}

if (!function_exists('reading_time')) {
    function reading_time(string $body): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($body)) / 200));
    }
}
