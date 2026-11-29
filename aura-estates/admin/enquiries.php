<?php
/** /admin/enquiries — everything the contact and property forms captured. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $id     = (int) ($_POST['id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');

    if ($id > 0 && $action === 'handled') {
        enquiry_set_handled($id, true);
        flash('Marked as dealt with.');
    } elseif ($id > 0 && $action === 'unhandled') {
        enquiry_set_handled($id, false);
        flash('Moved back to new enquiries.');
    } elseif ($id > 0 && $action === 'delete') {
        enquiry_delete($id);
        flash('Enquiry deleted.');
    }

    redirect('/admin/enquiries' . (($_POST['r_filter'] ?? '') !== '' ? '?filter=' . rawurlencode((string) $_POST['r_filter']) : ''));
}

$filter    = (string) ($_GET['filter'] ?? 'new');
$handled   = match ($filter) {
    'done' => 1,
    'all'  => null,
    default => 0,
};
$enquiries = enquiries_all($handled);

admin_page(
    [
        'title'   => 'Enquiries',
        'heading' => 'Enquiries',
        'lede'    => 'Everything submitted through the contact page and the property enquiry forms.',
    ],
    static function () use ($enquiries, $filter): void {
        $tabs = ['new' => 'New', 'done' => 'Dealt with', 'all' => 'All'];
        ?>
        <ul class="mb-6 flex flex-wrap gap-2">
            <?php foreach ($tabs as $key => $label): ?>
                <li>
                    <a href="<?= e(url('/admin/enquiries')) ?>?filter=<?= e($key) ?>"
                       class="inline-block rounded-full px-4 py-2 text-sm font-medium transition-colors <?= $filter === $key ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:text-brand-700' ?>">
                        <?= e($label) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (!$enquiries): ?>
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="font-display text-xl text-stone-900">Nothing here</p>
                <p class="mt-2 text-sm text-stone-600">
                    <?= $filter === 'new' ? 'Every enquiry has been dealt with.' : 'No enquiries in this view yet.' ?>
                </p>
            </div>
        <?php else: ?>
            <ul class="space-y-4">
                <?php foreach ($enquiries as $enquiry): ?>
                    <li class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-display text-xl font-medium text-stone-900"><?= e($enquiry['name']) ?></h2>
                                    <?php if (!$enquiry['handled']): ?>
                                        <span class="rounded-full bg-brand-600 px-2.5 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-white">New</span>
                                    <?php endif; ?>
                                    <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-stone-600">
                                        <?= $enquiry['source'] === 'property' ? 'Property enquiry' : 'Contact form' ?>
                                    </span>
                                </div>

                                <p class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-stone-600">
                                    <a href="mailto:<?= e($enquiry['email']) ?>" class="font-medium text-brand-700 hover:underline"><?= e($enquiry['email']) ?></a>
                                    <?php if ($enquiry['phone'] !== ''): ?>
                                        <a href="tel:<?= e(str_replace(' ', '', $enquiry['phone'])) ?>" class="hover:text-brand-700"><?= e($enquiry['phone']) ?></a>
                                    <?php endif; ?>
                                </p>
                            </div>

                            <p class="shrink-0 text-xs text-stone-500">
                                <?= e(date('j M Y, H:i', strtotime($enquiry['created_at']))) ?>
                            </p>
                        </div>

                        <?php if ($enquiry['subject'] !== ''): ?>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-stone-500">
                                <?= e($enquiry['subject']) ?>
                                <?php if (!empty($enquiry['property_ref'])): ?>
                                    &middot; <a href="<?= e(url('/admin/properties')) ?>?q=<?= e($enquiry['property_ref']) ?>" class="text-brand-700 hover:underline"><?= e($enquiry['property_ref']) ?></a>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>

                        <p class="mt-3 whitespace-pre-line rounded-xl bg-stone-50 p-4 text-sm leading-relaxed text-stone-700"><?= e($enquiry['message']) ?></p>

                        <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-stone-100 pt-4">
                            <a href="mailto:<?= e($enquiry['email']) ?>?subject=<?= e(rawurlencode('Re: ' . ($enquiry['subject'] ?: 'your enquiry'))) ?>"
                               class="rounded-full bg-brand-600 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-700">
                                Reply by email
                            </a>

                            <form method="post" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="<?= $enquiry['handled'] ? 'unhandled' : 'handled' ?>">
                                <input type="hidden" name="id" value="<?= (int) $enquiry['id'] ?>">
                                <input type="hidden" name="r_filter" value="<?= e($filter) ?>">
                                <button type="submit" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                                    <?= $enquiry['handled'] ? 'Mark as new' : 'Mark as dealt with' ?>
                                </button>
                            </form>

                            <form method="post" class="inline" onsubmit="return confirm('Delete this enquiry permanently?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $enquiry['id'] ?>">
                                <input type="hidden" name="r_filter" value="<?= e($filter) ?>">
                                <button type="submit" class="px-2 text-xs font-semibold text-red-700 hover:underline">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php
    }
);
