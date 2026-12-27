<?php
/** /admin/locations — the district landing pages. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

// A new installation, or a district added to data/search.php, has none yet.
locations_ensure();
$locations = locations_all();

admin_page(
    [
        'title'   => 'Area guides',
        'heading' => 'Area guides',
        'lede'    => 'One landing page per district. These are the pages that rank for “property for sale in …”, so the copy on them is what does the work.',
    ],
    static function () use ($locations): void {
        ?>
        <div class="mb-6 rounded-xl border border-stone-200 bg-white px-5 py-4 text-sm leading-relaxed text-stone-600">
            <strong class="font-semibold text-stone-900">A page only earns its ranking on content that could
            only have been written about that district.</strong>
            The same text with the place name swapped in is treated as spam by search engines and will do more
            harm than having no page at all. The figures on each page are calculated from the register
            automatically — you only write the words.
        </div>

        <div class="overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 text-[0.7rem] uppercase tracking-wider text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">District page</th>
                            <th scope="col" class="px-5 py-3 font-semibold">For sale</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Words</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <?php foreach ($locations as $location): ?>
                            <?php
                            $stats = location_stats((string) $location['district']);
                            $words = word_count((string) $location['body']);
                            $thin  = $stats['total'] < 3 || $words < 250;
                            ?>
                            <tr class="hover:bg-stone-50">
                                <td class="px-5 py-3">
                                    <a href="<?= e(url('/admin/location-form.php')) ?>?id=<?= (int) $location['id'] ?>"
                                       class="font-semibold text-stone-900 hover:text-brand-700">
                                        <?= e($location['title']) ?>
                                    </a>
                                    <p class="text-xs text-stone-500">/property-for-sale/<?= e($location['slug']) ?></p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-stone-600"><?= (int) $stats['total'] ?></td>
                                <td class="whitespace-nowrap px-5 py-3 text-stone-600"><?= (int) $words ?></td>
                                <td class="px-5 py-3">
                                    <span class="inline-block rounded-full px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wider ring-1 <?= $location['status'] === 'published' ? 'bg-emerald-50 text-emerald-800 ring-emerald-200' : 'bg-stone-100 text-stone-700 ring-stone-200' ?>">
                                        <?= $location['status'] === 'published' ? 'Published' : 'Draft' ?>
                                    </span>
                                    <?php if ($thin && $location['status'] === 'published'): ?>
                                        <span class="mt-1 block text-[0.65rem] font-medium text-amber-700">Thin — few listings or little copy</span>
                                    <?php endif; ?>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <?php if ($location['status'] === 'published'): ?>
                                        <a href="<?= e(location_url($location)) ?>" target="_blank" rel="noopener"
                                           class="px-2 text-xs font-semibold uppercase tracking-wider text-stone-500 hover:text-brand-700">View</a>
                                    <?php endif; ?>
                                    <a href="<?= e(url('/admin/location-form.php')) ?>?id=<?= (int) $location['id'] ?>"
                                       class="px-2 text-xs font-semibold uppercase tracking-wider text-brand-700 hover:underline">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }
);
