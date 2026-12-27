<?php
/** Queries behind the enquiry inbox. Storing an enquiry is src/enquiries.php. */

declare(strict_types=1);

if (!function_exists('inbox_tabs')) {
    /** Tab => label and the enquiries it holds. */
    function inbox_tabs(): array
    {
        return [
            'new'   => ['label' => 'New',        'where' => "e.handled = 0 AND e.flag = ''"],
            'check' => ['label' => 'To check',   'where' => "e.handled = 0 AND e.flag <> ''"],
            'done'  => ['label' => 'Dealt with', 'where' => 'e.handled = 1'],
            'all'   => ['label' => 'All',        'where' => '1 = 1'],
        ];
    }
}

if (!function_exists('inbox_flag_reason')) {
    /** What made an enquiry look automated, for the person judging it. */
    function inbox_flag_reason(string $flag): string
    {
        return match ($flag) {
            'honeypot' => 'Almost certainly a robot: it filled in a field people cannot see. No email was sent about it.',
            'fast'     => 'Sent within seconds of opening the page. Often a robot, sometimes a quick typist.',
            'session'  => 'Sent from a page left open for a long time, or with cookies switched off. Usually genuine.',
            default    => 'Looked automated.',
        };
    }
}

if (!function_exists('inbox_page')) {
    /** @return array{items: array, total: int, pages: int, page: int} */
    function inbox_page(string $tab, int $page = 1, int $perPage = 25): array
    {
        $where = inbox_tabs()[$tab]['where'];
        $total = (int) db()->query("SELECT COUNT(*) FROM enquiries e WHERE $where")->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));
        $page  = min(max(1, $page), $pages);

        $items = db()->query(
            "SELECT e.*, p.ref AS property_ref
             FROM enquiries e
             LEFT JOIN properties p ON p.id = e.property_id
             WHERE $where
             ORDER BY e.created_at DESC, e.id DESC
             LIMIT $perPage OFFSET " . ($page - 1) * $perPage
        )->fetchAll();

        return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
    }
}

if (!function_exists('inbox_counts')) {
    /** Tab => number of enquiries in it. */
    function inbox_counts(): array
    {
        $sums = [];
        foreach (inbox_tabs() as $key => $tab) {
            $sums[] = "COALESCE(SUM(CASE WHEN {$tab['where']} THEN 1 ELSE 0 END), 0) AS \"$key\"";
        }

        return array_map('intval', db()->query('SELECT ' . implode(', ', $sums) . ' FROM enquiries e')->fetch());
    }
}
