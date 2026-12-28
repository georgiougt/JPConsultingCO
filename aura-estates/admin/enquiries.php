<?php
/** /admin/enquiries — everything the contact and property forms captured. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';
require __DIR__ . '/partials/inbox.php';

auth_require();

$tab     = input_string($_GET, 'filter');
$tab     = isset(inbox_tabs()[$tab]) ? $tab : 'new';
$problem = admin_post_problem(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $problem === '') {
    $id     = (int) input_string($_POST, 'id');
    $action = input_string($_POST, 'action');

    if ($id > 0 && $action === 'handled') {
        enquiry_set_handled($id, true);
        flash('Marked as dealt with.');
    } elseif ($id > 0 && $action === 'unhandled') {
        enquiry_set_handled($id, false);
        flash('Moved back to new enquiries.');
    } elseif ($id > 0 && $action === 'genuine') {
        db()->prepare("UPDATE enquiries SET flag = '' WHERE id = ?")->execute([$id]);
        flash('Moved to new enquiries.');
    } elseif ($id > 0 && $action === 'delete') {
        enquiry_delete($id);
        flash('Enquiry deleted.');
    }

    // The forms post to this address, so tab and page are still in the query.
    redirect('/admin/enquiries?' . http_build_query([
        'filter' => $tab,
        'page'   => max(1, (int) input_string($_GET, 'page')),
    ]));
}

$result = inbox_page($tab, (int) input_string($_GET, 'page'));
$counts = inbox_counts();

admin_page(
    [
        'title'   => 'Enquiries',
        'heading' => 'Enquiries',
        'lede'    => 'Everything submitted through the contact page and the property enquiry forms.',
    ],
    static function () use ($result, $counts, $tab, $problem): void {
        admin_problem_box($problem);
        ?>
        <ul class="mb-6 flex flex-wrap gap-2">
            <?php foreach (inbox_tabs() as $key => ['label' => $label]): ?>
                <li>
                    <a href="<?= e(url('/admin/enquiries')) ?>?filter=<?= e($key) ?>"
                       class="inline-block rounded-full px-4 py-2 text-sm font-medium transition-colors <?= $tab === $key ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:text-brand-700' ?>"
                       <?= $tab === $key ? 'aria-current="page"' : '' ?>>
                        <?= e($label) ?> (<?= (int) $counts[$key] ?>)
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (!$result['items']): ?>
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="font-display text-xl text-stone-900">Nothing here</p>
                <p class="mt-2 text-sm text-stone-600">
                    <?= $tab === 'new'
                        ? 'Every enquiry has been dealt with.' . ($counts['check'] > 0 ? ' Some are waiting under “To check”.' : '')
                        : 'No enquiries in this view yet.' ?>
                </p>
            </div>
        <?php else: ?>
            <ul class="space-y-4">
                <?php foreach ($result['items'] as $enquiry): ?>
                    <li class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-display text-xl font-medium text-stone-900"><?= e($enquiry['name']) ?></h2>
                                    <?php if (!$enquiry['handled'] && $enquiry['flag'] === ''): ?>
                                        <span class="rounded-full bg-brand-600 px-2.5 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-white">New</span>
                                    <?php elseif ($enquiry['flag'] !== ''): ?>
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-amber-800 ring-1 ring-amber-200">To check</span>
                                    <?php endif; ?>
                                    <?php if (!$enquiry['notified']): ?>
                                        <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-red-800 ring-1 ring-red-200">Email not sent</span>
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

                        <?php if ($enquiry['flag'] !== ''): ?>
                            <p class="mt-4 text-xs text-amber-800"><?= e(inbox_flag_reason($enquiry['flag'])) ?></p>
                        <?php endif; ?>
                        <?php if (!$enquiry['notified']): ?>
                            <p class="mt-4 text-xs text-red-800">The office was not emailed about this one: the server could not send it. It exists only here.</p>
                        <?php endif; ?>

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

                            <?php if ($enquiry['flag'] !== '' && !$enquiry['handled']): ?>
                                <form method="post" class="inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="genuine">
                                    <input type="hidden" name="id" value="<?= (int) $enquiry['id'] ?>">
                                    <button type="submit" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                                        It is genuine
                                    </button>
                                </form>
                            <?php endif; ?>

                            <form method="post" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="<?= $enquiry['handled'] ? 'unhandled' : 'handled' ?>">
                                <input type="hidden" name="id" value="<?= (int) $enquiry['id'] ?>">
                                <button type="submit" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold text-stone-700 transition-colors hover:border-brand-600 hover:text-brand-700">
                                    <?= $enquiry['handled'] ? 'Not dealt with yet' : 'Mark as dealt with' ?>
                                </button>
                            </form>

                            <form method="post" class="inline" onsubmit="return confirm('Delete this enquiry permanently?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $enquiry['id'] ?>">
                                <button type="submit" class="px-2 text-xs font-semibold text-red-700 hover:underline">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($result['pages'] > 1): ?>
                <nav class="mt-6 flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
                    <?php foreach (admin_page_numbers($result['page'], $result['pages']) as $i): ?>
                        <?php if ($i === null): ?>
                            <span class="px-1 text-stone-500">&hellip;</span>
                        <?php else: ?>
                            <a href="<?= e(query_url(['page' => $i], '/admin/enquiries')) ?>" <?= $i === $result['page'] ? 'aria-current="page"' : '' ?>
                               class="min-w-[2.25rem] rounded-lg px-3 py-2 text-center text-sm font-medium <?= $i === $result['page'] ? 'bg-stone-900 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:text-brand-700' ?>">
                                <?= $i ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
        <?php
    }
);
