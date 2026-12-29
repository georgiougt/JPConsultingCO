<?php
/**
 * /search — the search bar's form target.
 *
 * The bar carries one set of fields for both registers, so this endpoint reads
 * the intent and forwards to the right page with the rest of the query intact.
 * Being a plain redirect, it works with JavaScript disabled.
 */

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

// Whoever types a reference wants that listing, whichever register it is in
// and whatever else the form happened to have selected.
$property = property_find_by_reference(input_string($_GET, 'reference'));
if ($property) {
    header('Location: ' . property_url($property));
    exit;
}

$intent      = ($_GET['intent'] ?? 'sale') === 'rent' ? 'rent' : 'sale';
$destination = $intent === 'rent' ? '/for-rent' : '/for-sale';

$params = $_GET;
unset($params['intent'], $params['page']);
// Several answers to one question (area[]=…) stay a list; anything else odd goes.
$params = array_map(
    static fn ($value) => is_array($value) ? array_values(array_filter($value, 'is_string')) : $value,
    $params
);
$params = array_filter($params, static fn ($value): bool => $value !== '' && $value !== []);

$query = http_build_query($params);

redirect($destination . ($query !== '' ? '?' . $query : ''));
