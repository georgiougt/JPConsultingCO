<?php
/** /admin/ — dashboard. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';
require __DIR__ . '/partials/inbox.php';

auth_require();

$counts    = property_counts();
$pending   = enquiries_unhandled_count();
$recent    = inbox_page('all', 1, 5)['items'];
$toCheck   = inbox_counts()['check'];
$newest    = properties_search(['sort' => 'newest', 'page' => 1], 5, false);
$postCount = (int) db()->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();

$tiles = [
    ['label' => 'Properties for sale', 'value' => $counts['sale'],  'href' => '/admin/properties?intent=sale'],
    ['label' => 'Properties to rent',  'value' => $counts['rent'],  'href' => '/admin/properties?intent=rent'],
    ['label' => 'Drafts',              'value' => $counts['draft'], 'href' => '/admin/properties?status=draft'],
    ['label' => 'New enquiries',       'value' => $pending,         'href' => '/admin/enquiries'],
];

admin_page(
    [
        'title'   => 'Dashboard',
        'heading' => 'Dashboard',
        'lede'    => 'The register at a glance.',
        'actions' => '<a href="' . e(url('/admin/property-form.php')) . '" class="rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">Add a property</a>',
    ],
    static function () use ($tiles, $recent, $newest, $postCount, $counts, $toCheck): void {
        ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($tiles as $tile): ?>
                <a href="<?= e(url($tile['href'])) ?>"
                   class="rounded-2xl bg-white p-6 ring-1 ring-stone-200 transition-shadow hover:shadow-md">
                    <p class="font-display text-4xl font-semibold text-stone-900"><?= (int) $tile['value'] ?></p>
                    <p class="mt-2 text-xs uppercase tracking-wider text-stone-500"><?= e($tile['label']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($toCheck > 0): ?>
            <p class="mt-4 text-sm text-stone-600">
                <a href="<?= e(url('/admin/enquiries')) ?>?filter=check" class="font-semibold text-brand-700 hover:underline"><?= (int) $toCheck ?>
                    <?= $toCheck === 1 ? 'enquiry looks' : 'enquiries look' ?> automated</a>. Worth a glance now and then: some are genuine.
            </p>
        <?php endif; ?>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">

            <!-- Recent enquiries -->
            <section class="min-w-0 rounded-2xl bg-white ring-1 ring-stone-200">
                <div class="flex items-center justify-between border-b border-stone-200 px-6 py-4">
                    <h2 class="font-display text-lg font-medium text-stone-900">Latest enquiries</h2>
                    <a href="<?= e(url('/admin/enquiries')) ?>" class="text-xs font-semibold uppercase tracking-wider text-brand-700 hover:underline">View all</a>
                </div>
                <?php if (!$recent): ?>
                    <p class="px-6 py-10 text-center text-sm text-stone-500">No enquiries yet.</p>
                <?php else: ?>
                    <ul class="divide-y divide-stone-100">
                        <?php foreach ($recent as $enquiry): ?>
                            <li class="flex items-start justify-between gap-4 px-6 py-4">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-stone-900"><?= e($enquiry['name']) ?></p>
                                    <p class="truncate text-xs text-stone-500">
                                        <?= e($enquiry['subject'] ?: 'General enquiry') ?>
                                    </p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-xs text-stone-500"><?= e(date('j M', strtotime($enquiry['created_at']))) ?></p>
                                    <?php if ($enquiry['flag'] !== ''): ?>
                                        <span class="mt-1 inline-block rounded-full bg-amber-50 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-amber-800 ring-1 ring-amber-200">To check</span>
                                    <?php elseif (!$enquiry['handled']): ?>
                                        <span class="mt-1 inline-block rounded-full bg-brand-600 px-2 py-0.5 text-[0.6rem] font-semibold uppercase tracking-wider text-white">New</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <!-- Recently added properties -->
            <section class="min-w-0 rounded-2xl bg-white ring-1 ring-stone-200">
                <div class="flex items-center justify-between border-b border-stone-200 px-6 py-4">
                    <h2 class="font-display text-lg font-medium text-stone-900">Recently added</h2>
                    <a href="<?= e(url('/admin/properties')) ?>" class="text-xs font-semibold uppercase tracking-wider text-brand-700 hover:underline">All properties</a>
                </div>
                <ul class="divide-y divide-stone-100">
                    <?php foreach ($newest['items'] as $property): ?>
                        <li class="flex items-center gap-4 px-6 py-3">
                            <img src="<?= e(image_url($property['image'], 120, 90)) ?>" alt=""
                                 class="h-11 w-14 shrink-0 rounded-md object-cover">
                            <div class="min-w-0 flex-1">
                                <a href="<?= e(url('/admin/property-form.php')) ?>?id=<?= (int) $property['id'] ?>"
                                   class="block truncate text-sm font-semibold text-stone-900 hover:text-brand-700">
                                    <?= e($property['title']) ?>
                                </a>
                                <p class="truncate text-xs text-stone-500"><?= e($property['ref']) ?> &middot; <?= e($property['location']) ?></p>
                            </div>
                            <span class="shrink-0 text-sm font-medium text-stone-700"><?= e(property_price_label($property)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>

        <section class="mt-6 rounded-2xl bg-white p-6 ring-1 ring-stone-200">
            <h2 class="font-display text-lg font-medium text-stone-900">Quick links</h2>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="<?= e(url('/admin/property-form.php')) ?>" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700">Add a property</a>
                <a href="<?= e(url('/admin/post-form.php')) ?>" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700">Write an article</a>
                <a href="<?= e(url('/admin/posts')) ?>" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700"><?= (int) $postCount ?> published articles</a>
                <a href="<?= e(url('/for-sale')) ?>" target="_blank" rel="noopener" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-800 transition-colors hover:border-brand-600 hover:text-brand-700">See the public register (<?= (int) $counts['total'] ?>)</a>
            </div>
        </section>
        <?php
    }
);
