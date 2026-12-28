<?php
/** /admin/posts — blog articles. */

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/partials/layout.php';

auth_require();

$problem = admin_post_problem(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $problem === '') {
    $id   = (int) input_string($_POST, 'id');
    $post = $id > 0 ? post_find($id) : null;

    if ($post && ($_POST['action'] ?? '') === 'delete') {
        post_delete($id);
        flash('Deleted “' . $post['title'] . '”.');
    }

    redirect('/admin/posts');
}

$posts = posts_all();

admin_page(
    [
        'title'   => 'Blog',
        'heading' => 'Blog',
        'lede'    => count($posts) . ' ' . (count($posts) === 1 ? 'article' : 'articles') . '.',
        'actions' => '<a href="' . e(url('/admin/post-form.php')) . '" class="rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700">Write an article</a>',
    ],
    static function () use ($posts, $problem): void {
        admin_problem_box($problem);
        ?>
        <?php if (!$posts): ?>
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="font-display text-xl text-stone-900">No articles yet</p>
                <p class="mt-2 text-sm text-stone-600">The blog page stays empty until the first article is published.</p>
                <a href="<?= e(url('/admin/post-form.php')) ?>"
                   class="mt-6 inline-flex rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Write the first one
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[46rem] text-left text-sm">
                        <thead class="border-b border-stone-200 bg-stone-50 text-[0.7rem] uppercase tracking-wider text-stone-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold">Article</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Category</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Published</th>
                                <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <?php foreach ($posts as $post): ?>
                                <?php $waiting = $post['status'] === 'published' && $post['published_at'] > now(); ?>
                                <tr class="hover:bg-stone-50">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <img src="<?= e(image_url($post['image'], 120, 90)) ?>" alt=""
                                                 class="h-11 w-14 shrink-0 rounded-md bg-sand-100 object-cover">
                                            <a href="<?= e(url('/admin/post-form.php')) ?>?id=<?= (int) $post['id'] ?>"
                                               class="font-semibold text-stone-900 hover:text-brand-700">
                                                <?= e($post['title']) ?>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 text-stone-600"><?= e($post['category']) ?></td>
                                    <td class="whitespace-nowrap px-5 py-3 text-stone-600">
                                        <?= e(date('j M Y', strtotime($post['published_at']))) ?>
                                    </td>
                                    <td class="px-5 py-3">
                                        <span class="inline-block rounded-full px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wider ring-1 <?= $waiting ? 'bg-amber-50 text-amber-800 ring-amber-200' : ($post['status'] === 'published' ? 'bg-emerald-50 text-emerald-800 ring-emerald-200' : 'bg-stone-100 text-stone-700 ring-stone-200') ?>">
                                            <?= $waiting ? 'Scheduled' : ($post['status'] === 'published' ? 'Published' : 'Draft') ?>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <?php if ($post['status'] === 'published' && !$waiting): ?>
                                            <a href="<?= e(post_url($post)) ?>" target="_blank" rel="noopener"
                                               class="px-2 text-xs font-semibold uppercase tracking-wider text-stone-500 hover:text-brand-700">View</a>
                                        <?php endif; ?>
                                        <a href="<?= e(url('/admin/post-form.php')) ?>?id=<?= (int) $post['id'] ?>"
                                           class="px-2 text-xs font-semibold uppercase tracking-wider text-brand-700 hover:underline">Edit</a>
                                        <form method="post" class="inline"
                                              onsubmit="return confirm('Delete this article permanently?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
                                            <button type="submit" class="px-2 text-xs font-semibold uppercase tracking-wider text-red-700 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
        <?php
    }
);
