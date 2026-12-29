<?php
/**
 * Shared view helpers used by all three Cyprus real-estate front-ends.
 * Pure presentation utilities — no state, no I/O.
 */

if (!function_exists('e')) {
    /** Escape a value for safe HTML output. */
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('euro')) {
    /** Format an integer amount of euros: 1450000 -> "€1,450,000". */
    function euro(int $amount): string
    {
        return '€' . number_format($amount, 0, '.', ',');
    }
}

if (!function_exists('euro_short')) {
    /** Compact euro label for dense cards and map pins: 1450000 -> "€1.45M". */
    function euro_short(int $amount): string
    {
        if ($amount >= 1_000_000) {
            // Trim only the decimal tail: 2.00 -> 2, 1.45 -> 1.45.
            $millions = number_format($amount / 1_000_000, 2, '.', '');

            return '€' . rtrim(rtrim($millions, '0'), '.') . 'M';
        }

        if ($amount >= 1_000) {
            return '€' . number_format($amount / 1_000, 0, '.', '') . 'K';
        }

        return euro($amount);
    }
}

if (!function_exists('pexels')) {
    /**
     * Build a sized Pexels URL from a bare photo URL.
     * Keeps every template free of query-string noise.
     */
    function pexels(string $url, int $width = 1200, int $height = 800): string
    {
        return $url . '?auto=compress&cs=tinysrgb&fit=crop&w=' . $width . '&h=' . $height;
    }
}

if (!function_exists('render')) {
    /**
     * Render a partial with an isolated variable scope.
     * Usage: render(__DIR__ . '/partials/card.php', ['property' => $property]);
     */
    function render(string $partial, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require $partial;
    }
}

if (!function_exists('wordmark')) {
    /**
     * The name set as a logo, for inside a link or paragraph. The capitals and
     * spacing are the client's own: one lower-case word, with "market" picked
     * out so that it still reads as three.
     */
    function wordmark(string $accent = 'text-sand-300', string $attributes = ''): string
    {
        return 'realestate<span class="italic ' . e($accent) . '"' . ($attributes !== '' ? ' ' . $attributes : '') . '>market</span>.cy';
    }
}
