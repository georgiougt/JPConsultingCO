<?php
/** /admin/properties — the register, with everything needed to manage it. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

// Deletions arrive as a POST from the row's own form.
$problem = admin_post_problem(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $problem === '') {
    $id       = (int) input_string($_POST, 'id');
    $property = $id > 0 ? property_find($id) : null;

    if ($property && ($_POST['action'] ?? '') === 'delete') {
        property_delete($id);
        flash('Deleted ' . $property['ref'] . ' — ' . $property['title'] . '.');
    } elseif ($property && ($_POST['action'] ?? '') === 'toggle-featured') {
        // Only the star: writing the whole record back would undo an edit being saved meanwhile.
        db()->prepare('UPDATE properties SET featured = ?, updated_at = ? WHERE id = ?')
            ->execute([$property['featured'] ? 0 : 1, now(), $id]);
        flash($property['featured']
            ? $property['ref'] . ' removed from the featured collection.'
            : $property['ref'] . ' added to the featured collection.');
    }

    $query = http_build_query(array_filter([
        'intent' => input_string($_POST, 'r_intent'),
        'status' => input_string($_POST, 'r_status'),
        'q'      => input_string($_POST, 'r_q'),
    ]));
    redirect('/admin/properties' . ($query !== '' ? '?' . $query : ''));
}

$filters = property_filters_from_request([
    'intent'    => $_GET['intent'] ?? '',
    'reference' => $_GET['q'] ?? '',
    'sort'      => $_GET['sort'] ?? 'newest',
    'page'      => $_GET['page'] ?? 1,
]);
$filters['status'] = isset(property_status_labels()[input_string($_GET, 'status')])
    ? input_string($_GET, 'status')
    : null;

$result       = properties_search($filters, 20, false);
$statusLabels = property_status_labels();

admin_page(
    [
        'title'   => 'Properties',
        'heading' => 'Properties',
        'lede'    => $result['total'] . ' ' . ($result['total'] === 1 ? 'property' : 'properties') . ' on the register.',
        'actions' => '<a href="' . e(url('/admin/property-form.php')) . '" class="rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">Add a property</a>',
    ],
    static function () use ($result, $filters, $statusLabels, $problem): void {
        $intent = input_string($_GET, 'intent');
        $status = input_string($_GET, 'status');
        $q      = input_string($_GET, 'q');
        admin_problem_box($problem);
        ?>
        <!-- Filter bar -->
        <form method="get" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl bg-white p-5 ring-1 ring-stone-200">
            <label class="min-w-[9rem] flex-1">
                <span class="adm-label">Search</span>
                <input type="search" name="q" value="<?= e((string) $q) ?>" placeholder="Reference or title"
                       class="adm-input">
            </label>
            <label class="min-w-[8rem]">
                <span class="adm-label">Register</span>
                <select name="intent" class="adm-input cursor-pointer">
                    <option value="">Both</option>
                    <option value="sale" <?= $intent === 'sale' ? 'selected' : '' ?>>For sale</option>
                    <option value="rent" <?= $intent === 'rent' ? 'selected' : '' ?>>To rent</option>
                </select>
            </label>
            <label class="min-w-[8rem]">
                <span class="adm-label">Status</span>
                <select name="status" class="adm-input cursor-pointer">
                    <option value="">Any status</option>
                    <?php foreach ($statusLabels as $value => $text): ?>
                        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-stone-800">
                Filter
            </button>
            <?php if ($q !== '' || $intent !== '' || $status !== ''): ?>
                <a href="<?= e(url('/admin/properties')) ?>" class="px-2 py-2.5 text-sm font-medium text-stone-500 hover:text-brand-700">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (!$result['items']): ?>
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="font-display text-xl text-stone-900">Nothing matches that filter</p>
                <p class="mt-2 text-sm text-stone-600">Clear the filter, or add the first property.</p>
            </div>
        <?php else: ?>
            <div class="overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[54rem] text-left text-sm">
                        <thead class="border-b border-stone-200 bg-stone-50 text-[0.7rem] uppercase tracking-wider text-stone-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Property</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Register</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Price</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php foreach ($result['items'] as $property): ?>
                                <tr class="align-middle hover:bg-stone-50">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <img src="<?= e(image_url($property['image'], 120, 90)) ?>" alt=""
                                                 class="h-11 w-14 shrink-0 rounded-md bg-sand-100 object-cover">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5">
                                                    <a href="<?= e(url('/admin/property-form.php')) ?>?id=<?= (int) $property['id'] ?>"
                                                       class="truncate font-semibold text-stone-900 hover:text-brand-700">
                                                        <?= e($property['title']) ?>
                                                    </a>
                                                    <!-- Star toggles the home-page featured collection in one click. -->
                                                    <form method="post" class="shrink-0 leading-none">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="action" value="toggle-featured">
                                                        <input type="hidden" name="id" value="<?= (int) $property['id'] ?>">
                                                        <input type="hidden" name="r_intent" value="<?= e($intent) ?>">
                                                        <input type="hidden" name="r_status" value="<?= e($status) ?>">
                                                        <input type="hidden" name="r_q" value="<?= e($q) ?>">
                                                        <button type="submit"
                                                                class="text-base transition-colors <?= $property['featured'] ? 'text-brand-600 hover:text-stone-400' : 'text-stone-300 hover:text-brand-600' ?>"
                                                                title="<?= $property['featured'] ? 'Remove from the featured collection' : 'Add to the featured collection' ?>">
                                                            <span class="sr-only"><?= $property['featured'] ? 'Remove from featured' : 'Add to featured' ?></span>
                                                            <?= $property['featured'] ? '&#9733;' : '&#9734;' ?>
                                                        </button>
                                                    </form>
                                                </div>
                                                <p class="truncate text-xs text-stone-500">
                                                    <?= e($property['ref']) ?> &middot; <?= e($property['location']) ?>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-stone-600">
                                        <?= $property['intent'] === 'rent' ? 'To rent' : 'For sale' ?>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 font-medium text-stone-900">
                                        <?= e(property_price_label($property)) ?>
                                    </td>
                                    <td class="px-5 py-3">
                                        <?php
                                        $tone = match ($property['status']) {
                                            'published'   => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
                                            'draft'       => 'bg-stone-100 text-stone-700 ring-stone-200',
                                            'under-offer' => 'bg-amber-50 text-amber-800 ring-amber-200',
                                            default       => 'bg-stone-900 text-white ring-stone-900',
                                        };
                                        ?>
                                        <span class="inline-block rounded-full px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wider ring-1 <?= $tone ?>">
                                            <?= e($statusLabels[$property['status']] ?? $property['status']) ?>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <?php if ($property['status'] !== 'draft'): ?>
                                            <a href="<?= e(property_url($property)) ?>" target="_blank" rel="noopener"
                                               class="px-2 text-xs font-semibold uppercase tracking-wider text-stone-500 hover:text-brand-700">View</a>
                                        <?php endif; ?>
                                        <a href="<?= e(url('/admin/property-form.php')) ?>?id=<?= (int) $property['id'] ?>"
                                           class="px-2 text-xs font-semibold uppercase tracking-wider text-brand-700 hover:underline">Edit</a>

                                        <form method="post" class="inline"
                                              onsubmit="return confirm('Delete <?= e(addslashes($property['ref'])) ?> permanently? This cannot be undone.');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $property['id'] ?>">
                                            <input type="hidden" name="r_intent" value="<?= e($intent) ?>">
                                            <input type="hidden" name="r_status" value="<?= e($status) ?>">
                                            <input type="hidden" name="r_q" value="<?= e($q) ?>">
                                            <button type="submit" class="px-2 text-xs font-semibold uppercase tracking-wider text-red-700 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if ($result['pages'] > 1): ?>
                <nav class="mt-6 flex justify-center gap-2" aria-label="Pagination">
                    <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <a href="<?= e(query_url(['page' => $i], '/admin/properties')) ?>"
                           class="min-w-[2.25rem] rounded-lg px-3 py-2 text-center text-sm font-medium <?= $i === $result['page'] ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:text-brand-700' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
        <?php
    }
);
